<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Consultas – Clínica Bem Estar</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet">
        <style>
            .btn-add-consulta {
                position: fixed;
                bottom: 25px;
                right: 25px;
                padding: 14px 22px;
                font-size: 18px;
                border-radius: 50px;
            }

            /* Card hover */
            .consulta-card {
                transition: transform .25s ease, box-shadow .25s ease;
            }

            .consulta-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 6px 14px rgba(0,0,0,0.15);
            }
        </style>
    </head>
    <body class="bg-light">
        <div class="container py-5">
            <a href="{{ route('home.reports') }}"
            class="btn btn-outline-secondary btn-return d-inline-flex align-items-center gap-2 mb-4">
                <span class="fs-5">←</span> Voltar
            </a>
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif     
            <h2 class="text-center mb-4">📋 Consultas Agendadas</h2>
            <div class="row g-4">
                @forelse ($consultas as $consulta)
                    <div class="col-12 col-md-6">
                        <div class="card consulta-card shadow-sm border-0">
                            <div class="card-body">
                                <h5 class="card-title mb-2">
                                    Consulta #{{ $consulta->id }}
                                </h5>

                                <p class="mb-1">
                                    <strong>Paciente:</strong> {{ $consulta->paciente }}
                                </p>

                                <p class="mb-1">
                                    <strong>Médico:</strong> {{ $consulta->medico }}
                                </p>

                                <p class="mb-1">
                                    <strong>Data:</strong> {{ $consulta->data_consulta }}
                                </p>

                                <p class="mb-2">
                                    <strong>Horário:</strong> {{ $consulta->horario }}
                                </p>

                                <span class="badge 
                                    @if($consulta->status === 'agendada') bg-primary 
                                    @elseif($consulta->status === 'finalizada') bg-success 
                                    @else bg-danger 
                                    @endif
                                ">
                                    {{ ucfirst($consulta->status) }}
                                </span>

                                <div class="mt-3">
                                    <a href="{{ route('edit.consulta', [
                                        'consulta' => $consulta,
                                        'medico' => $consulta->medico,
                                        'paciente' => $consulta->paciente
                                    ]) }}"
                                    class="btn btn-outline-primary btn-sm">
                                        ✏️ Editar
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            Nenhuma consulta cadastrada ainda.
                        </div>
                    </div>
                @endforelse
            </div>
            <a href="{{ route('create.consulta') }}" class="btn btn-primary btn-add-consulta shadow">
                + Nova Consulta
            </a>
        </div>
    </body>
</html>
