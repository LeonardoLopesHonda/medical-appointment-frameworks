<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller {
    public function index(){
        $pacientes = Paciente::all();

        return view("paciente.index",compact("pacientes"));
    }

    public function create(){
        return view("paciente.create");
    }

    public function store(Request $request){
        Paciente::create([
            'nome' => $request->nome, 
            'cpf' => $request->cpf, 
            'data_nascimento' => $request->data_nascimento,
        ]);

        return redirect()->route('home.paciente')->with("success","");
    }

    public function show(Paciente $paciente){
        //
    }

    public function edit(Paciente $paciente){
        return view("paciente.edit", compact("paciente"));
    }

    public function update(Request $request, Paciente $paciente){
        $paciente->update([
            "nome" => $request->nome,
            "cpf" => $request->cpf,
            "data_nascimento"=> $request->data_nascimento
        ]);

        return redirect()->route("home.paciente")->with("success","");
    }

    public function destroy(Paciente $paciente){
        Paciente::findOrFail($paciente->id)->delete();

        return redirect()->route("home.paciente")->with("success","");
    }
}
