<div>
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <a href="{{ route('create.medico') }}">Add</a>
    @foreach ($medicos as $medico)
        <div>
            <p>Id: {{ $medico->id }}</p>
            <p>Nome: {{ $medico->nome }}</p>
            <p>Especialidade: {{ $medico->especialidade }}</p>
            <p>CRM: {{ $medico->crm }}</p>
            <a href="{{ route('edit.medico', ['medico' => $medico]) }}">Edit</a>
            <a href="{{ route('delete.medico', ['medico' => $medico]) }}">Delete</a>
        </div>
    @endforeach
</div>
