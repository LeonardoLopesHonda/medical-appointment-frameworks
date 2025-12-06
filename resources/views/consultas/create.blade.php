<div>
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <form action="{{ route('store.consulta') }}" method="POST">
        @csrf
        @method("POST")
        <div>
            <label for="paciente">Paciente</label>
            <select name="paciente" id="paciente">
                <option value="">Selecione um Paciente</option>
                @foreach ($pacientes as $paciente)
                    <option value="{{ $paciente->id }}">{{ $paciente->nome }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="medico">Medico</label>
            <select name="medico" id="medico">
                <option value="">Selecione um Medico</option>
                @foreach ($medicos as $medico)
                    <option value="{{ $medico->id }}">{{ $medico->nome }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="data_consulta">Data da Consulta</label>
            <input name="data_consulta" id="data_consulta" type="date">
        </div>
        <div>
            <label for="horario">Horario</label>
            <input name="horario" id="horario" type="time">
        </div>
        <div>
            <label for="status">Status</label>
            <select name="status" id="status" disabled>
                <option value="agendada" selected>Agendada</option>
                <option value="finalizada">Finalizada</option>
                <option value="cancelada">Cancelada</option>
            </select>
        </div>
        <div>
            <input value="Agendar" type="submit">
        </div>
    </form>
</div>
