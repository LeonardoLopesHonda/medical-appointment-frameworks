<div>
    <a href="{{ route('create.consulta') }}">Add</a>
    @foreach ($consultas as $consulta)
        <div>
            <p>Id: {{ $consulta->id }}</p>
            <p>Paciente: {{ $consulta->paciente }}</p>
            <p>Médico: {{ $consulta->medico }}</p>
            <p>Data da Consulta: {{ $consulta->data_consulta }}</p>
            <p>Horário: {{ $consulta->horario }}</p>
            <p>Status: {{ $consulta->status }}</p>
            <a href="{{ route('edit.consulta', ['consulta' => $consulta, 'medico' => $consulta->medico, 'paciente' => $consulta->paciente]) }}">Edit</a>
            <a href="{{ route('delete.consulta', ['consulta' => $consulta, 'medico' => $consulta->medico, 'paciente' => $consulta->paciente]) }}">Delete</a>
        </div>
    @endforeach
</div>
