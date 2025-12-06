<div>
    <form action="{{ route('store.medico') }}" method="POST">
        @csrf
        @method("POST")
        <div>
            <label for="nome">Nome</label>
            <input name="nome" id="nome" type="text">
        </div>
        <div>
            <label for="especialidade">Especialidade</label>
            <input name="especialidade" id="especialidade" type="text">
        </div>
        <div>
            <label for="crm">CRM</label>
            <input name="crm" id="crm" type="text">
        </div>
        <div>
            <input value="Cadastrar" type="submit">
        </div>
    </form>
</div>
