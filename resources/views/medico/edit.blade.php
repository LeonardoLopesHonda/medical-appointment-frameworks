<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Editar Médico – Clínica Bem Estar</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background-color: #f4f6f9;
            }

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
            <a href="{{ route('home.medico') }}"
            class="btn btn-outline-secondary btn-return d-inline-flex align-items-center gap-2 mb-4">
                <span class="fs-5">←</span> Voltar
            </a>
            <div class="form-container">
                <h2 class="mb-4">✏️ Editar Médico</h2>
                <form action="{{ route('update.medico', ['medico' => $medico]) }}" method="POST">
                    @csrf
                    @method("PATCH")
                    <div class="form-grid">
                        <div class="full-width">
                            <label for="nome" class="form-label fw-bold">Nome Completo</label>
                            <input name="nome" id="nome" type="text" required
                                value="{{ $medico->nome }}"
                                class="form-control">
                        </div>
                        <div>
                            <label for="crm" class="form-label fw-bold">CRM</label>
                            <input name="crm" id="crm" type="text" required
                                value="{{ $medico->crm }}"
                                class="form-control">
                        </div>
                        <div>
                            <label for="especialidade" class="form-label fw-bold">Especialidade</label>
                            <input name="especialidade" id="especialidade" type="text" required
                                value="{{ $medico->especialidade }}"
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
