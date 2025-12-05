<div>
    <form action="{{ route('update.paciente', ['paciente' => $paciente]) }}" method="POST">
        @csrf
        @method("PATCH")
        <div>
            <label for="nome">Nome</label>
            <input name="nome" id="nome" type="text" value="{{ $paciente->nome }}">
        </div>
        <div>
            <label for="cpf">CPF</label>
            <input name="cpf" id="cpf" type="text" value="{{ $paciente->cpf }}">
        </div>
        <div>
            <label for="data_nascimento">Data de Nascimento</label>
            <input name="data_nascimento" id="data_nascimento" type="date" value="{{ $paciente->data_nascimento }}">
        </div>
        <div>
            <input value="Editar" type="submit">
        </div>
    </form>
</div>
