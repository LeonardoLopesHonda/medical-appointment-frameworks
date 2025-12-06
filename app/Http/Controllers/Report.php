<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use Illuminate\Http\Request;

class Report extends Controller{
    public function generateReport() {
        $consultas = Consulta::orderBy("medico", "asc")->get();

        dd($consultas);

        return view("reports.index", compact("consultas"));
    }
}
