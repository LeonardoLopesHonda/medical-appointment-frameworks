<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Cadastrar Médico – Clínica Bem Estar</title>

        <!-- Bootstrap -->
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
                background: #28a745;
                color: white;
                font-size: 18px;
                padding: 12px;
                border-radius: 8px;
                width: 100%;
            }

            .btn-submit:hover {
                background: #218838;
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
                <h2 class="mb-4">👨‍⚕️ Cadastrar Novo Médico</h2>
                <form action="{{ route('store.medico') }}" method="POST">
                    @csrf
                    <div class="form-grid">
                        <div class="full-width">
                            <label for="nome" class="form-label fw-bold">Nome Completo</label>
                            <input name="nome" id="nome" type="text" required
                                class="form-control" placeholder="Ex: Dr. Roberto Kalil">
                        </div>
                        <div>
                            <label for="crm" class="form-label fw-bold">CRM</label>
                            <input name="crm" id="crm" type="text" required
                                class="form-control" placeholder="Ex: 123456/SP">
                        </div>
                        <div>
                            <label for="especialidade" class="form-label fw-bold">Especialidade</label>
                            <input name="especialidade" id="especialidade" type="text" required
                                class="form-control" placeholder="Ex: Cardiologia">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-submit mt-4">
                        Salvar Cadastro
                    </button>
                </form>
            </div>
        </div>
    </body>
</html>
