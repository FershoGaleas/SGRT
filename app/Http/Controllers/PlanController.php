<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Imports\PlanImport;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Plan;
use App\Models\User;

class PlanController extends Controller
{
    public function importarExcel(Request $request){
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls'
        ]);
        Excel::import(new PlanImport, $request->file('excel_file'));
        return redirect()->route('plan.index')->with('success', 'Excel file imported successfully.');
    }

    public function index(Request $request){
        $query = Plan::query();
        //filtro por PO
        if($request->filled('po')){
            $query->where('po','like','%'.$request->po . '%');
        }
        if($request->filled('style')){
            $query->where('style','like','%'.$request->style.'%');
        }
        if($request->filled('adjusted_wk')){
            $query->where('adjusted_wk','like','%'.$request->adjusted_wk.'%');
        }

        $plan = $query->paginate(20)->withQueryString();
        return inertia('Administrador/plan',
            [
                'plan' => $plan,
                'filters' => $request->only(['po','style','adjusted_wk']),
                'userRol' => auth()->user()->role,
            ]);
    }


}
