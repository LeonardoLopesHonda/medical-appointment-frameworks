<div>
    <form action="{{ route('update.medico', ['medico' => $medico]) }}" method="POST">
        @csrf
        @method("PATCH")
        <div>
            <label for="nome">Nome</label>
            <input name="nome" id="nome" type="text" value="{{ $medico->nome }}">
        </div>
        <div>
            <label for="especialidade">Especialidade</label>
            <input name="especialidade" id="especialidade" type="text" value="{{ $medico->especialidade }}">
        </div>
        <div>
            <label for="crm">CRM</label>
            <input name="crm" id="crm" type="text" value="{{ $medico->crm }}">
        </div>
        <div>
            <input value="Editar" type="submit">
        </div>
    </form>
</div>
