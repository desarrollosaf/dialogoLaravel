<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Correos;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $anioSeleccionado = $request->get('anio', 2026); // valor por default
        $trimestreSeleccionado = $request->get('trimestre', 1);

        $articulos = [
            2024 => [
                4 => [
                    [ "titulo" => "¿Sabías que el Congreso mexiquense protege tu patrimonio?", "img" => "patrimonio/img/billete-1-ok-1.png", "ruta" => "/patrimonio" ],
                    [ "titulo" => "LXII Legislatura, Legislatura histórica de la Paridad y la inclusión", "img" => "paridad/img/billete-1-ok-1.png", "ruta" => "/paridad_inclusion" ],
                ],
            ],
            2025 => [
                1 => [
                    [ "titulo" => "Claves de la Reforma Judicial de Edomex", "img" => "reforma/img/billete-1-ok-1.png", "ruta" => "/reforma_judicial" ],
                    [ "titulo" => "Lo que debes de saber del Paquete Fiscal 2025", "img" => "https://c.animaapp.com/udhLWezT/img/billete-1-ok-1.png", "ruta" => "/paquete_fiscal" ],
                    [ "titulo" => "Las mujeres al frente del presupuesto 2025 en Estado de México", "img" => "mujeresp/img/billete-1-ok-1.png", "ruta" => "/mujeres_presupuesto" ],
                ],
                2 => [
                    [ "titulo" => "Combate LXII Legislatura mexiquense tala clandestina", "img" => "tala/img/billete-1-ok-1.png", "ruta" => "/tala_clandestina" ],
                    [ "titulo" => "Protege el Congreso Edomex una Maternidad libre", "img" => "maternidad/img/billete-1-ok-1.png", "ruta" => "/maternidad_libre" ],
                    [ "titulo" => "Impulsa LXII Legislatura derecho al ciudadano digno", "img" => "ciudadanodigno/img/billete-1-ok-1.png", "ruta" => "/derecho_al_ciudadano_digno" ],
                ],
                3 => [
                    [ "titulo" => "Dicen adiós a bolsas de plástico en Edomex", "img" => "plastico/img/imagen-entrada-1.png", "ruta" => "/plastico_edomex" ],
                    [ "titulo" => "El rock ya tiene su día en el calendario mexiquense", "img" => "https://cdn.prod.website-files.com/68d32cae5b7816fce0255ced/68d6d169fb9d7ca4ace1caff_billete-1-ok-1.png", "ruta" => "/rock_mexiquense" ],
                    [ "titulo" => "Blog del parlamento", "img" => "blogparlamento/images/parlamentos-1154-2025.jpeg", "ruta" => "/blog_del_parlamento" ],
                ],
            ],
            2026 => [
                1 => [
                    [ "titulo" => "Congreso del Estado de México, tu Congreso de resultados", "img" => "congreso/images/congresoPortada.jpeg", "ruta" => "/congreso" ],
                ],
                3 => [
                    [ "titulo" => "Leyes con enfoque humano, sello de la LXII Legislatura", "img" => "leyesHumano/Cover.png", "ruta" => "/leyes_con_enfoque_humano" ],
                    [ "titulo" => "Palacio Legislativo del Estado de México patrimonio parlamentario, histórico e institucional mexiquense", "img" => "palacioLegis/assets/palacio_poder_legislativo.svg", "ruta" => "/palacio_legislativo_del_estado_de_mexico" ],
                    [ "titulo" => "Violencia ácida contra mujeres: heridas que marcan vidas, justicia que no debe esperar", "img" => "violencia/img/hero-ataque.webp", "ruta" => "/violencia_acida" ],

                ]
            ]
        ];
        return view("pages.home", compact('anioSeleccionado', 'trimestreSeleccionado', 'articulos'));
    }
    public function rock_mexiquense()
    {
        return view("pages.rock");
    }
    public function reforma_judicial()
    {
        return view("pages.reformaJudicial");
    }
    public function paquete_fiscal()
    {
        return view("pages.paquetefiscal");
    }
    public function mujeres_presupuesto()
    {
        return view("pages.mujerespresupuesto");
    }
    public function tala_clandestina()
    {
        return view("pages.talaclandestina");
    }
    public function maternidad_libre()
    {
        return view("pages.maternidadlibre");
    }
    public function derecho_al_ciudadano_digno()
    {
        return view("pages.derechociudadano");
    }
    public function plastico_edomex()
    {
        return view("pages.plasticoedomex");
    }
    public function patrimonio()
    {
        return view("pages.patrimonio");
    }
    public function paridad_inclusion()
    {
        return view("pages.paridad");
    }
    public function blog_parlamento()
    {
        return view("pages.blogparlamento");
    }
    public function el_alfenique()
    {
        return view("pages.alfenique");
    }

    public function pinatas()
    {
        return view("pages.pinatas");
    }

    public function congreso(){
        return view('pages.congreso');
    }

    public function organo(){
        return view('pages.organo');
    }

    public function leyesrostro(){
        return view('pages.leyesrostro');
    }

    public function leyextorsion(){
        return view('pages.leyextorsion');
    }

    public function bienestarAnimal(){
        return view('pages.bienestarAnimal');
    }

    public function fiscalizacion(){
        return view('pages.fiscalizacion');
    }

    public function gobierno(){
        return view('pages.gobierno');
    }

    public function salud(){
        return view('pages.salud');
    }

    public function celulares(){
        return view('pages.celulares');
    }

    public function leyesHumano(){
        return view('pages.leyeshumano');
    }

    public function palacioLegis(){
        return view('pages.palacioLegis');
    }

    public function violenciaAcida(){
        return view('pages.violencia');
    }

    public function nacionalidad(){
        return view('pages.nacionalidad');
    }




    public function getArticulos($anio, $trimestre)
    {
//        dd($anio, $trimestre);
        $anioSeleccionado = $anio;
        $articulos = [
            2024 => [
                4 => [
                    [ "titulo" => "¿Sabías que el Congreso mexiquense protege tu patrimonio?", "img" => "patrimonio/img/billete-1-ok-1.png", "ruta" => "/patrimonio" ],
                    [ "titulo" => "LXII Legislatura, Legislatura histórica de la Paridad y la inclusión", "img" => "paridad/img/billete-1-ok-1.png", "ruta" => "/paridad_inclusion" ],
                ],
            ],
            2025 => [
                1 => [
                    [ "titulo" => "Claves de la Reforma Judicial de Edomex", "img" => "reforma/img/billete-1-ok-1.png", "ruta" => "/reforma_judicial" ],
                    [ "titulo" => "Lo que debes de saber del Paquete Fiscal 2025", "img" => "https://c.animaapp.com/udhLWezT/img/billete-1-ok-1.png", "ruta" => "/paquete_fiscal" ],
                    [ "titulo" => "Las mujeres al frente del presupuesto 2025 en Estado de México", "img" => "mujeresp/img/billete-1-ok-1.png", "ruta" => "/mujeres_presupuesto" ],
                ],
                2 => [
                    [ "titulo" => "Combate LXII Legislatura mexiquense tala clandestina", "img" => "tala/img/billete-1-ok-1.png", "ruta" => "/tala_clandestina" ],
                    [ "titulo" => "Protege el Congreso Edomex una Maternidad libre", "img" => "maternidad/img/billete-1-ok-1.png", "ruta" => "/maternidad_libre" ],
                    [ "titulo" => "Impulsa LXII Legislatura derecho al ciudadano digno", "img" => "ciudadanodigno/img/billete-1-ok-1.png", "ruta" => "/derecho_al_ciudadano_digno" ],
                ],
                3 => [
                    [ "titulo" => "Dicen adiós a bolsas de plástico en Edomex", "img" => "plastico/img/imagen-entrada-1.png", "ruta" => "/plastico_edomex" ],
                    [ "titulo" => "El rock ya tiene su día en el calendario mexiquense", "img" => "https://cdn.prod.website-files.com/68d32cae5b7816fce0255ced/68d6d169fb9d7ca4ace1caff_billete-1-ok-1.png", "ruta" => "/rock_mexiquense" ],
                    [ "titulo" => "Blog del parlamento", "img" => "blogparlamento/images/parlamentos-1154-2025.jpeg", "ruta" => "/blog_del_parlamento" ],
                ],
                4 => [
                    [ "titulo" => "El Congreso Mexiquense reconoce lo que el corazón ya sabía: el Alfeñique es ahora Patrimonio Cultural Inmaterial", "img" => "alfenique/images/alfeniqueportada.png", "ruta" => "/el_alfenique_patrimonio_cultural" ],
                    [ "titulo" => "Declaran a piñatas de Acolman como Patrimonio Cultural Inmaterial del Estado de México", "img" => "pinatas/images/Ilustracion-Pinatas.jpeg", "ruta" => "/declaran-a-pinatas-de-acolman-como-patrimonio-cultural-inmaterial-del-estado-de-mexico" ],
                ],
            ],
            2026 => [
                1 => [
                    [ "titulo" => "Congreso del Estado de México, tu Congreso de resultados", "img" => "congreso/images/congresoPortada.jpeg", "ruta" => "/tu-congreso-de-resultados" ],
                    [ "titulo" => "Leyes con Rostro de Mujer", "img" => "leyesr/images/Cover.jpg", "ruta" => "/dialogo-resumen-informativo-8m" ],
                    [ "titulo" => "¿Sabías que el Edomex tiene una Ley para combatir la extorsión?", "img" => "leyextorsion/images/principal.jpg", "ruta" => "/ley-para-combatir-la-extorsion" ],
                ],
                2 => [
                    [ "titulo" => "Más respeto y bienestar para los animales en el Estado de México", "img" => "bienestarAnimal/images/Collage.png", "ruta" => "/bienestar-animal" ],
                    [ "titulo" => "LA FISCALIZACIÓN ¿QUÉ ES Y CÓMO FUNCIONA?", "img" => "fiscalizacion/images/Recurso-1.png", "ruta" => "/la-fiscalizacion" ],
                ],
                3 => [
                    [ "titulo" => "Protege y preserva la LXII Legislatura del Estado de México patrimonio cultural mexiquense", "img" => "gobierno/images/portada.png", "ruta" => "/gobierno-del-estado-protege-y-preserva" ],
                    [ "titulo" => "Congreso mexiquense trabaja por tu salud y bienestar", "img" => "salud/images/Doctores.png", "ruta" => "/congreso-mexiquense-trabaja-por-tu-salud" ],
                    [ "titulo" => "Regula Congreso mexiquense uso de celulares en escuelas", "img" => "celulares/images/img-1.png", "ruta" => "/celulares" ],
                ],
                4 => [
                    [ "titulo" => "Leyes con enfoque humano, sello de la LXII Legislatura", "img" => "leyesHumano/Cover.png", "ruta" => "/leyes_con_enfoque_humano" ],
                    [ "titulo" => "Palacio Legislativo del Estado de México patrimonio parlamentario, histórico e institucional mexiquense", "img" => "palacioLegis/assets/palacio_home.png", "ruta" => "/palacio_legislativo_del_estado_de_mexico" ],
                    [ "titulo" => "Violencia ácida contra mujeres: heridas que marcan vidas, justicia que no debe esperar", "img" => "violencia/img/hero-ataque.webp", "ruta" => "/violencia_acida" ],
                ]
            ],
        ];

        return response()->json($articulos[$anio][$trimestre] ?? []);
    }


    public function guardarCorreo(Request $request)
    {
//        dd($request->correo);
        $request->validate([
            'correo' => 'required|email|max:255',
        ]);

        try {
            $correoExiste = Correos::where('email', $request->correo)->first();

            if ($correoExiste) {
                return response()->json([
                    'estatus' => 400,
                    'error' => 'Existe un registro con el correo',
                    'correo' => $request->correo
                ]);
            }

            $data = Correos::create([
                'email' => $request->correo,
            ]);

            return response()->json([
                'msg' => 'Correo guardado',
                'estatus' => 200
            ]);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return response()->json([
                'error' => 'Ocurrió un error al guardar el correo'
            ], 500);
        }
    }
}
