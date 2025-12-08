<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Editar Paciente – Clínica Bem Estar</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body { background-color: #f4f6f9; }

            .form-container {
                max-width: 850px;
                margin: auto;
                background: white;
                padding: 35px;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            }

            .form-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 22px;
            }

            .full-width {
                grid-column: span 2;
            }

            .btn-submit {
                background: #0d6efd;
                color: white;
                font-size: 18px;
                padding: 12px;
                border-radius: 8px;
                width: 100%;
            }

            .btn-submit:hover {
                background: #0b5ed7;
            }
        </style>
    </head>
    <body>
        <div class="container py-5">
            <a href="{{ route('home.paciente') }}"
            class="btn btn-outline-secondary btn-return d-inline-flex align-items-center gap-2 mb-4">
                <span class="fs-5">←</span> Voltar
            </a>
            <div class="form-container">
                <h2 class="mb-4">✏️ Editar Paciente</h2>
                <form action="{{ route('update.paciente', ['paciente' => $paciente]) }}" method="POST">
                    @csrf
                    @method("PATCH")
                    <div class="form-grid">
                        <div class="full-width">
                            <label for="nome" class="form-label fw-bold">Nome Completo</label>
                            <input type="text" id="nome" name="nome" required
                                value="{{ $paciente->nome }}"
                                class="form-control">
                        </div>
                        <div>
                            <label for="cpf" class="form-label fw-bold">CPF</label>
                            <input type="text" id="cpf" name="cpf" required
                                value="{{ $paciente->cpf }}"
                                class="form-control">
                        </div>
                        <div>
                            <label for="data_nascimento" class="form-label fw-bold">Data de Nascimento</label>
                            <input type="date" id="data_nascimento" name="data_nascimento" required
                                value="{{ $paciente->data_nascimento }}"
                                class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-submit mt-4">
                        Salvar Alterações
                    </button>
                </form>
            </div>
        </div>
    </body>
</html>
