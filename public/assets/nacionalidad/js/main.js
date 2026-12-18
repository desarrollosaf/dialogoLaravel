// Animación de entrada de los elementos con [data-reveal="up|left|right|zoom|center"].
// «center» va en un contenedor y abre su primer hijo desde el centro con clip-path
// (el recorte va en el hijo porque IntersectionObserver no ve un elemento recortado del todo).
(() => {
  const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (still || !('IntersectionObserver' in window)) return;

  const from = {
    up: 'translateY(26px)',
    left: 'translateX(-36px)',
    right: 'translateX(36px)',
    zoom: 'scale(.93)',
  };
  const isCenter = (el) => el.dataset.reveal === 'center';
  const clipOf = (el) => el.firstElementChild || el;
  const show = (el) => {
    el.style.opacity = '1';
    if (isCenter(el)) clipOf(el).style.clipPath = 'inset(0% 0% 0% 0%)';
    else el.style.transform = 'none';
  };

  // Solo se ocultan los que están debajo de la primera pantalla.
  const els = [...document.querySelectorAll('[data-reveal]')].filter(
    (el) => el.getBoundingClientRect().top > window.innerHeight
  );
  els.forEach((el) => {
    el.style.opacity = '0';
    if (isCenter(el)) {
      el.style.transition = 'opacity .4s ease';
      clipOf(el).style.clipPath = 'inset(50% 50% 50% 50%)';
      clipOf(el).style.transition = 'clip-path 1.3s cubic-bezier(.65,0,.35,1)';
    } else {
      el.style.transform = from[el.dataset.reveal] || from.up;
      el.style.transition = 'opacity .8s ease, transform .9s cubic-bezier(.16,.84,.28,1)';
    }
  });

  // «center» espera a que se vea un 35 % para que la apertura ocurra a la vista.
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      if (isCenter(e.target) && e.intersectionRatio < 0.35 &&
          e.intersectionRect.height < window.innerHeight * 0.35) return;
      show(e.target);
      io.unobserve(e.target);
    });
  }, { threshold: [0.06, 0.35] });
  els.forEach((el) => io.observe(el));

  // Respaldo: a los 5 s se muestra lo que ya esté en pantalla y siga oculto.
  setTimeout(() => els.forEach((el) => {
    if (el.getBoundingClientRect().top < window.innerHeight) show(el);
  }), 5000);
})();

// Revelado desde el centro ligado al scroll para [data-open] (imagen del hero).
(() => {
  const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const els = [...document.querySelectorAll('[data-open]')];
  if (still || !els.length || !CSS.supports('clip-path', 'inset(1% 1%)')) return;

  // Recorte inicial (en %): vertical y horizontal desde cada borde.
  const Y = 40, X = 44;
  // Opacidad inicial del centro y del borde exterior (0 a 1).
  const C0 = 0.7, E0 = 0;
  const ease = (t) => t * (2 - t);
  let queued = false;

  const update = () => {
    queued = false;
    const vh = window.innerHeight;
    els.forEach((el) => {
      const r = el.getBoundingClientRect();
      // 0 cuando el borde superior entra por abajo; 1 cuando la imagen ya se ve completa.
      const span = Math.max(1, Math.min(r.height, vh * 0.85));
      const t = Math.min(1, Math.max(0, (vh - r.top) / span));
      const p = ease(t);
      const k = 1 - p;
      el.style.clipPath = k ? `inset(${(k * Y).toFixed(2)}% ${(k * X).toFixed(2)}%)` : 'none';
      // Opacidad radial: el centro pasa de C0 a 1 y el borde exterior de E0 a 1.
      const c = (C0 + (1 - C0) * p).toFixed(3);
      const o = (E0 + (1 - E0) * p).toFixed(3);
      const mask = k ? `radial-gradient(ellipse at center, rgba(0,0,0,${c}) 0%, rgba(0,0,0,${o}) 100%)` : 'none';
      el.style.webkitMaskImage = mask;
      el.style.maskImage = mask;
    });
  };
  const queue = () => {
    if (queued) return;
    queued = true;
    requestAnimationFrame(update);
  };

  els.forEach((el) => (el.style.willChange = 'clip-path, mask-image'));
  update();
  window.addEventListener('scroll', queue, { passive: true });
  window.addEventListener('resize', queue);
  window.addEventListener('load', queue);
})();

// Parallax para img[data-parallax] dentro de .px.
// - Vertical (data-parallax): la imagen mide 150 % del alto del marco y recorre ese
//   tercio extra mientras el marco sale de la pantalla. Hasta que el marco llega al
//   centro, queda alineada abajo (multitud completa).
// - Lateral (data-parallax="x"): la imagen mide 125 % del ancho del marco y se
//   desplaza de izquierda a derecha durante todo el paso del marco por la pantalla.
(() => {
  const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const imgs = [...document.querySelectorAll('.px > img[data-parallax]')];
  if (still || !imgs.length) return;

  const TRAVEL = 100 / 3; // % de la altura de la imagen (= 50 % del marco).
  const START = 0.5; // Punto del recorrido (0 a 1) donde empieza a moverse: 0.5 = marco centrado.
  const TRAVEL_X = 10; // ± % del ancho de la imagen (= ±12.5 % del marco).
  const ease = (u) => u * u * (3 - 2 * u); // Arranque y llegada suaves.
  let queued = false;

  const update = () => {
    queued = false;
    const vh = window.innerHeight;
    imgs.forEach((img) => {
      const r = img.parentElement.getBoundingClientRect();
      if (r.bottom < -100 || r.top > vh + 100) return;
      // 0 cuando el marco entra por abajo; 1 cuando sale por arriba.
      const t = Math.min(1, Math.max(0, (vh - r.top) / (vh + r.height)));
      if (img.dataset.parallax === 'x') {
        const x = (t * 2 - 1) * TRAVEL_X;
        img.style.transform = `translate3d(${x.toFixed(3)}%, 0, 0)`;
        return;
      }
      const u = Math.min(1, Math.max(0, (t - START) / (1 - START)));
      img.style.transform = `translate3d(0, ${(ease(u) * TRAVEL).toFixed(3)}%, 0)`;
    });
  };
  const queue = () => {
    if (queued) return;
    queued = true;
    requestAnimationFrame(update);
  };

  imgs.forEach((img) => (img.style.willChange = 'transform'));
  update();
  window.addEventListener('scroll', queue, { passive: true });
  window.addEventListener('resize', queue);
  window.addEventListener('load', queue);
})();
