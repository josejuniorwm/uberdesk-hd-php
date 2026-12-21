<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — UberDesk</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS personalizado do UberDesk --}}
    <link href="{{ asset('css/uberdesk.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    {{-- Faixa superior com o degradê da marca --}}
    <div class="top-accent"></div>

    <main class="flex-grow-1 d-flex align-items-center justify-content-center p-3">
        <div class="card-uberdesk p-4 p-md-5 w-100" style="max-width: 420px;">
            <div class="text-center mb-4">
                <div class="brand-kicker">Helpdesk</div>
                <h1 class="brand-title">UberDesk</h1>
                <p class="small mt-2 mb-0" style="color: var(--ud-text-muted);">
                    Acesse o sistema de chamados
                </p>
            </div>

            {{-- Exibe mensagens de erro de validação ou credenciais inválidas --}}
            @if ($errors->any())
                <div class="alert mb-3 py-2 px-3 small"
                     style="background-color: rgba(230, 57, 70, 0.15); border: 1px solid rgba(230, 57, 70, 0.4); color: #FF6B78; border-radius: 8px;">
                    @foreach ($errors->all() as $erro)
                        <div class="mb-0">{{ $erro }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="seu@email.com"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        class="form-control"
                        placeholder="••••••••"
                        required
                    >
                </div>

                <div class="form-check mb-4">
                    <input
                        type="checkbox"
                        id="lembrar"
                        name="lembrar"
                        class="form-check-input"
                        style="background-color: var(--ud-bg); border-color: var(--ud-border);"
                    >
                    <label for="lembrar" class="form-check-label small" style="color: var(--ud-text-muted); cursor: pointer;">
                        Manter conectado
                    </label>
                </div>

                <button type="submit" class="btn btn-uberdesk w-100">
                    Entrar
                </button>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>