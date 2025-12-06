<div>
    <form action="{{ route('update.consulta', ["consulta" => $consulta]) }}" method="POST">
        @csrf
        @method("PATCH")
        <div>
            <label for="paciente">Paciente</label>
            <select name="paciente" id="paciente" disabled>
                <option value="{{ $paciente->id }}">{{ $paciente->nome }}</option>
            </select>
        </div>
        <div>
            <label for="medico">Medico</label>
            <select name="medico" id="medico" disabled>
                <option value="{{ $medico->id }}">{{ $medico->nome }}</option>
            </select>
        </div>
        <div>
            <label for="data_consulta">Data da Consulta</label>
            <input name="data_consulta" id="data_consulta" type="date" value="{{ $consulta->data_consulta }}" disabled>
        </div>
        <div>
            <l1abel for="horaio">Horario</label>
            <input name="horaio" id="horaio" type="time" value="{{ $consulta->horario }}" disabled>
        </div>
        <div>
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="agendada">Agendada</option>
                <option value="finalizada">Finalizada</option>
                <option value="cancelada">Cancelada</option>
            </select>
        </div>
        <div>
            <input value="Modificar" type="submit">
        </div>
    </form>
</div>
