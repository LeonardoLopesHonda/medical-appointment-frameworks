<div>
    <a href="{{ route('create.paciente') }}">Add</a>
    @foreach ($pacientes as $paciente)
        <div>
            <p>Id: {{ $paciente->id }}</p>
            <p>Nome: {{ $paciente->nome }}</p>
            <p>CPF: {{ $paciente->cpf }}</p>
            <p>Data nascimento: {{ $paciente->data_nascimento }}</p>
            <a href="{{ route('edit.paciente', ['paciente' => $paciente]) }}">Edit</a>
            <a href="{{ route('delete.paciente', ['paciente' => $paciente]) }}">Delete</a>
        </div>
    @endforeach
</div>
