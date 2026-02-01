<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getData(){
        $diseno = Plan::leftJoin('reportes', function($join) {
            $join->on('plan.po', '=', 'reportes.po')
                ->on('plan.style', '=', 'reportes.estilo');
        })
            ->leftJoin('users','reportes.user_id','=','users.id')
            ->select(
                'plan.adjusted_promised_plotter',
                DB::raw('COUNT(DISTINCT CONCAT(plan.po, "-", plan.style)) as total'),
                DB::raw('COUNT(DISTINCT CASE WHEN users.departamento = "Diseño" THEN CONCAT(plan.po, "-", plan.style) END) as disenados'),
                DB::raw('COUNT(DISTINCT CASE WHEN users.departamento IS NULL OR users.departamento != "Diseño" THEN CONCAT(plan.po, "-", plan.style) END) as pendientes'),
                DB::raw('SUM(plan.cantidad_piezas) as total_piezas')
                )
            ->groupBy('plan.adjusted_promised_plotter')
            ->get();

        $plotter = Plan::leftJoin('reportes', function($join) {
            $join->on('plan.po', '=', 'reportes.po')
                ->on('plan.style', '=', 'reportes.estilo');
        })
            ->leftJoin('users','reportes.user_id','=','users.id')
            ->select(
                'plan.adjusted_promised_plotter',
                DB::raw('COUNT(DISTINCT CONCAT(plan.po, "-", plan.style)) as total'),
                DB::raw('COUNT(DISTINCT CASE WHEN users.departamento = "Plotter" THEN CONCAT(plan.po, "-", plan.style) END) as disenados'),
                DB::raw('COUNT(DISTINCT CASE WHEN users.departamento IS NULL OR users.departamento != "Plotter" THEN CONCAT(plan.po, "-", plan.style) END) as pendientes'),
                DB::raw('SUM(plan.cantidad_piezas) as total_piezas')
            )
            ->groupBy('plan.adjusted_promised_plotter')
            ->get();

        return response()->json([
            'Diseno' => $diseno,
            'Plotter' => $plotter
        ]);
    }

}
