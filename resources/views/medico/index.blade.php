<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Médicos – Clínica Bem Estar</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet">

        <style>
            .btn-add-medico {
                position: fixed;
                bottom: 25px;
                right: 25px;
                padding: 14px 22px;
                font-size: 18px;
                border-radius: 50px;
            }

            .medico-card {
                transition: transform .25s ease, box-shadow .25s ease;
            }

            .medico-card:hover {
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
            <h2 class="text-center mb-4">👨‍⚕️ Lista de Médicos</h2>
            <div class="row g-4">

                @forelse ($medicos as $medico)
                    <div class="col-12 col-md-6">
                        <div class="card medico-card shadow-sm border-0">
                            <div class="card-body">

                                <h5 class="card-title mb-2">
                                    Médico #{{ $medico->id }} — {{ $medico->nome }}
                                </h5>

                                <p class="mb-1">
                                    <strong>Especialidade:</strong> {{ $medico->especialidade }}
                                </p>

                                <p class="mb-3">
                                    <strong>CRM:</strong> {{ $medico->crm }}
                                </p>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('edit.medico', ['medico' => $medico]) }}"
                                    class="btn btn-outline-primary btn-sm">
                                        ✏️ Editar
                                    </a>

                                    <a href="{{ route('delete.medico', ['medico' => $medico]) }}"
                                    class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Deseja excluir este médico?');">
                                        🗑️ Excluir
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            Nenhum médico cadastrado ainda.
                        </div>
                    </div>
                @endforelse
            </div>
            <a href="{{ route('create.medico') }}" class="btn btn-primary btn-add-medico shadow">
                + Novo Médico
            </a>
        </div>
    </body>
</html>
