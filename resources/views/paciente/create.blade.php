<div>
    <form action="{{ route('store.paciente') }}" method="POST">
        @csrf
        @method("POST")
        <div>
            <label for="nome">Nome</label>
            <input name="nome" id="nome" type="text">
        </div>
        <div>
            <label for="cpf">CPF</label>
            <input name="cpf" id="cpf" type="text">
        </div>
        <div>
            <label for="data_nascimento">Data de Nascimento</label>
            <input name="data_nascimento" id="data_nascimento" type="date">
        </div>
        <div>
            <input value="Cadastrar" type="submit">
        </div>
    </form>
</div>
