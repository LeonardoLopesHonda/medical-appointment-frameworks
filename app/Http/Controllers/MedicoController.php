<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller {
    public function index(){
        $medicos = Medico::all();

        return view("medico.index",compact("medicos"));
    }

    public function create(){
        return view("medico.create");
    }

    public function store(Request $request){
        Medico::create([
            'nome' => $request->nome, 
            'especialidade' => $request->especialidade, 
            'crm' => $request->crm,
        ]);

        return redirect()->route('home.medico')->with("success","");
    }

    public function show(Medico $medico){
        //
    }

    public function edit(Medico $medico){
        return view("medico.edit", compact("medico"));
    }

    public function update(Request $request, Medico $medico){
        $medico->update([
            "nome" => $request->nome,
            "especialidade" => $request->especialidade,
            "crm"=> $request->crm
        ]);

        return redirect()->route("home.medico")->with("success","");
    }

    public function destroy(Medico $medico){
        $hasConsultas = Consulta::where("medico", $medico->id)
            ->get();

        if($hasConsultas->count() > 0){
            return redirect()->route("home.medico")->with("error","Médico possui consultas ativas");
        }

        Medico::findOrFail($medico->id)->delete();

        return redirect()->route("home.medico")->with("success","");
    }
}
