<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Medico;
use App\Models\Paciente;
use Illuminate\Http\Request;

class ConsultaController extends Controller {
    public function index(){
        $consultas = Consulta::all();

        return view("consultas.index",compact("consultas"));
    }

    public function create() {
        $medicos = Medico::all();
        $pacientes = Paciente::all();

        return view("consultas.create", compact("medicos", "pacientes"));
    }

    public function store(Request $request){
        date_default_timezone_set('America/Manaus');
        $currentDateTime = now();
        $currentDate = $currentDateTime->format("Y-m-d");
        $currentTime = $currentDateTime->format("H:i");
        $medico = Medico::findOrFail($request->medico);
        $consultas = Consulta::
            where("medico", $medico->id)
            ->where("data_consulta", $request->data_consulta)
            ->where("horario", $request->horario)
            ->get();
            
        if($request->data_consulta < $currentDate && ($request->data_consulta < $currentDate || $request->horario < $currentTime)){
            return redirect()->back()->with("error","O horário agendado é no passado, não podi");
        }

        if($consultas->count() > 0){
            return redirect()->back()->with("error","Já existe um agendamento nesse horário");
        }

        Consulta::create([
            'paciente' => $request->paciente,
            'medico' => $request->medico,
            'data_consulta' => $request->data_consulta,
            'horario' => $request->horario,
            'status' => 'agendada'
        ]);

        return redirect()->route('home.consulta')->with("success","");
    }


    public function edit(Consulta $consulta)   {
        $paciente = Paciente::findOrFail($consulta->paciente);
        $medico = Medico::findOrFail($consulta->medico);

        return view("consultas.edit", compact("consulta", "paciente", "medico"));
    }

    public function update(Request $request, Consulta $consulta){
        $consulta->update([
            'paciente' => $consulta->paciente,
            'medico' => $consulta->medico,
            'data_consulta' => $consulta->data_consulta,
            'horario' => $consulta->horario,
            'status' => $request->status
        ]);

        return redirect()->route("home.consulta")->with("success","");
    }

    public function destroy(Consulta $consulta){
        Consulta::findOrFail($consulta->id)->delete();

        return redirect()->route("home.consulta")->with("success","");
    }
}
