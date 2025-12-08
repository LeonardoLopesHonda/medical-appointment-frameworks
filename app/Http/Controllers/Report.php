<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use Illuminate\Http\Request;

class Report extends Controller{
    public function generateReport() {
        $consultas = Consulta::join('medicos', 'consultas.medico', '=', 'medicos.id')
            ->join('pacientes', 'consultas.paciente', '=', 'pacientes.id')
            ->select('consultas.*', 'medicos.nome as nome_medico', 'pacientes.nome as nome_paciente')
            ->orderBy('nome_medico', 'asc')
            ->get()
            ->groupBy('nome_medico');

        // dd($consultas);

        return view("reports.index", compact("consultas"));
    }
}
