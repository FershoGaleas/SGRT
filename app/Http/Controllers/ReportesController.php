<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Plan;
use App\Models\Reportes;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportesController extends Controller
{
    //reportes de diseño---------------------------------------------------------------------------
    public function store(Request $request){


        $data = $request->all();

        // Convertir todos los campos a mayúsculas (solo los que necesites)
        $data['po'] = strtoupper($data['po']);
        $data['estilo'] = strtoupper($data['estilo']);
        $data['deporte'] = strtoupper($data['deporte']);
        $data['comentarios'] = strtoupper($data['comentarios']);
        $data['revisador'] = strtoupper($data['revisador']);
        $data['user_id'] = Auth::id();
        $data['completado'] = false;
        if(!empty($data['tiempo_inicial'])){
            $data['bi_horario'] = $this->calculo_biHorario($data['tiempo_inicial']);
        }
        $reporte = Reportes::create($data);
            if(Auth::user()->departamento === "Plotter"){
                $extensionData = $request->only([
                    'crd',
                    'color',
                    'adjusted_promised_plotter',
                    'combo',
                    'perfil',
                    'numero_lote_papel',
                    'velocidad',
                    'metro_inicial',
                    'metro_final',
                    'maquina'

                ]);
                $reporte->extension()->create($extensionData);
            }
        return redirect()->route('reportes.index');

    }
    public function completar(Request $request, $id){
        $reporte = Reportes::findOrFail($id);
        $reporte->duracion_minutos = $request->duracion_minutos;
        $reporte->tiempo_final = $request->tiempo_final;
        $reporte->completado =  true;
        $reporte->save();

        return response()->json($reporte);
    }
    public function index(){

        $reportes = Reportes::with('categoria','extension')
            ->where('user_id',Auth::id())
            ->paginate(20);

        $totalMinutos = Reportes::where('user_id',Auth::id())
            ->whereDate('created_at',now())
            ->sum('duracion_minutos');

        $totalPiezas = Reportes::where('user_id',Auth::id())
            ->whereDate('created_at',now())
            ->sum('cantidad_piezas');

        $perfiles = Perfil::all();

        $view = Auth::user()->departamento === "Diseño"
            ? 'Reportes/Reportes_diseno'
            : 'Reportes/Reportes_plotter';

        return inertia($view, [
            'reportes'     => $reportes,
            'totalMinutos' => $totalMinutos,
            'totalPiezas'  => $totalPiezas,
            'perfiles' => $perfiles
        ]);



    }

    public function buscarPlan(Request $request){
        $plan = Plan::where('po',$request->po)
            ->where('style',$request->estilo)
            ->first();

        if(!$plan){
            return response()->json(['mensaje' => 'No se encuentra el plan'],404);
        }
        return response()->json($plan);
    }

    //termina reporte de diseño-------------------------------------------------------------------
    public function calculo_biHorario($hora)
    {
        $hora = Carbon::parse($hora);

        if ($hora->between(Carbon::createFromTime(0,0), Carbon::createFromTime(1,30))) {
            return "B2";
        } elseif ($hora->between(Carbon::createFromTime(1,31), Carbon::createFromTime(3,30))) {
            return "B3";
        }else if($hora->between(Carbon::createFromTime(3,31), Carbon::createFromTime(4,30))){
            return "B4";
        }else if($hora->between(Carbon::createFromTime(4,31), Carbon::createFromTime(5,30))){
            return "B5";
        }elseif ($hora->between(Carbon::createFromTime(5,31), Carbon::createFromTime(6,30))) {
            return "B6";
        } elseif ($hora->between(Carbon::createFromTime(6,31), Carbon::createFromTime(9,30))) {
            return "B1";
        } elseif ($hora->between(Carbon::createFromTime(9,31), Carbon::createFromTime(11,30))) {
            return "B2";
        } elseif ($hora->between(Carbon::createFromTime(11,31), Carbon::createFromTime(13,30))) {
            return "B3";
        } elseif ($hora->between(Carbon::createFromTime(13,31), Carbon::createFromTime(15,30))) {
            return "B4";
        } elseif ($hora->between(Carbon::createFromTime(15,31), Carbon::createFromTime(17,30))) {
            return "B5";
        } elseif ($hora->between(Carbon::createFromTime(17,31), Carbon::createFromTime(18,30))) {
            return "B6";
        } elseif ($hora->between(Carbon::createFromTime(18,31), Carbon::createFromTime(21,30))) {
            return "B1";
        } elseif ($hora->between(Carbon::createFromTime(21,31), Carbon::createFromTime(23,59))) {
            return "B2";
        }

        return "FUERA DE RANGO";
    }
}
