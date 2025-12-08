<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Agendar Consulta</title>

        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body {
                background-color: #eef;
                font-family: 'Segoe UI', sans-serif;
            }

            .section {
                margin-bottom: 25px;
                padding: 20px;
                background: #f8f9fa;
                border-radius: 10px;
                border-left: 5px solid #0d6efd;
            }

            .section h3 {
                margin-top: 0;
                font-size: 18px;
                font-weight: bold;
                color: #0d6efd;
            }

            .doctor-card, .paciente-card {
                display: flex;
                align-items: center;
                background: white;
                border: 1px solid #ddd;
                padding: 12px;
                margin-bottom: 10px;
                border-radius: 8px;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .doctor-card:hover, .paciente-card:hover {
                border-color: #198754;
                background: #f0fff4;
            }

            .doctor-info, .paciente-info {
                flex: 1;
            }

            .btn-save {
                width: 100%;
                padding: 12px;
                font-size: 16px;
            }
        </style>
    </head>
    <body>
        <div class="container py-5">
            <div class="mx-auto bg-white p-4 rounded-4 shadow" style="max-width: 750px;">
                <h2 class="mb-3">📅 Agendar Consulta</h2>
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                <a href="{{ route('home.reports') }}"
                class="btn btn-outline-secondary btn-return d-inline-flex align-items-center gap-2 mb-4">
                    <span class="fs-5">←</span> Voltar
                </a>
                <form action="{{ route('store.consulta') }}" method="POST">
                    @csrf
                    <div class="section" style="border-left-color:#6c757d;">
                        <h3>1. Paciente</h3>
                        <label class="form-label fw-bold mt-2">Selecione o Paciente:</label>
                        @foreach ($pacientes as $paciente)
                        <label class="paciente-card">
                            <input type="radio" class="form-check-input me-3" name="paciente" value="{{ $paciente->id }}">
                            <div class="paciente-info">
                                <span class="fw-bold">{{ $paciente->nome }}</span>
                                <br>
                                <span class="text-muted small">ID: {{ $paciente->id }}</span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    <div class="section" style="border-left-color:#0d6efd;">
                        <h3>2. Médico</h3>
                        <label class="form-label fw-bold mt-2">Selecione o Médico:</label>
                        @foreach ($medicos as $medico)
                        <label class="doctor-card">
                            <input type="radio" class="form-check-input me-3" name="medico" value="{{ $medico->id }}">
                            <div class="doctor-info">
                                <span class="doctor-name fw-bold">{{ $medico->nome }}</span>
                                <span class="doctor-spec small text-muted d-block">
                                    CRM: {{ $medico->crm ?? 'N/A' }}
                                </span>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    <div class="section" style="border-left-color:#198754;">
                        <h3>3. Data e Horário</h3>
                        <label class="form-label fw-bold">Data da Consulta:</label>
                        <input type="date" name="data_consulta" class="form-control mb-3" required>
                        <label class="form-label fw-bold">Horário:</label>
                        <input type="time" name="horario" class="form-control mb-3" required>
                        <input type="hidden" name="status" value="agendada">
                    </div>
                    <button type="submit" class="btn btn-success btn-save">
                        ✅ Confirmar Agendamento
                    </button>
                </form>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
