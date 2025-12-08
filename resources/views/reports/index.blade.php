<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Clínica Bem Estar - Relatórios</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            .card {
                transition: all 350ms ease;
            }

            .card:hover {
                cursor: pointer;
                transform: scale(1.05);
                filter: brightness(.85);
            }
        </style>
    </head>

    <body class="bg-light">
        <div class="container py-5">
            <div class="mx-auto bg-white p-4 rounded-4 shadow mb-5" style="max-width: 900px;">
                <h1 class="text-center mb-2">🏥 Clínica Bem Estar</h1>
                <p class="text-center text-muted mb-4">Selecione uma opção para continuar</p>
                <div class="row g-3 justify-content-center">
                    <div class="col-12 col-md-4">
                        <a href="{{ route('home.consulta') }}" class="text-decoration-none w-100">
                            <div class="card border-primary border-3 shadow-sm h-100 text-center p-3">
                                <div class="fs-1 mb-2">📅</div>
                                <h5 class="fw-bold mb-1">Agendar Consulta</h5>
                                <p class="text-muted small">Buscar horários e marcar</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a href="{{ route('home.medico') }}" class="text-decoration-none w-100">
                            <div class="card border-success border-3 shadow-sm h-100 text-center p-3">
                                <div class="fs-1 mb-2">👨‍⚕️</div>
                                <h5 class="fw-bold mb-1">Novo Médico</h5>
                                <p class="text-muted small">Cadastrar especialista</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-md-4">
                        <a href="{{ route('home.paciente') }}" class="text-decoration-none w-100">
                            <div class="card border-success border-3 shadow-sm h-100 text-center p-3">
                                <div class="fs-1 mb-2">🤒</div>
                                <h5 class="fw-bold mb-1">Novo Paciente</h5>
                                <p class="text-muted small">Registrar dados de paciente</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mx-auto bg-white p-4 rounded-4 shadow" style="max-width: 1000px;">
                <h3 class="mb-3">📊 Relatório de Consultas</h3>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Paciente</th>
                            <th>Médico</th>
                            <th>Data</th>
                            <th>Horário</th>
                            <th>Status</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($consultas as $medicoId => $consultasDoMedico)
                            <tr class="table-secondary">
                                <td colspan="6" class="fw-bold">
                                    {{ $consultasDoMedico->first()->nome_medico }}
                                </td>
                            </tr>
                            @foreach ($consultasDoMedico as $consulta)
                                <tr>
                                    <td>{{ $consulta->id }}</td>
                                    <td>{{ $consulta->nome_paciente }}</td>
                                    <td>{{ $consulta->nome_medico }}</td>
                                    <td>{{ $consulta->data_consulta }}</td>
                                    <td>{{ $consulta->horario }}</td>
                                    <td>{{ $consulta->status }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
