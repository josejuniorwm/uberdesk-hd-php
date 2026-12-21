<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'UberDesk')</title>

    {{-- Bootstrap 5 (base para grid, tabelas e formulários do seu CSS) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS personalizado do UberDesk (equivale ao th:href="@{/css/uberdesk.css}") --}}
    <link rel="stylesheet" href="{{ asset('css/uberdesk.css') }}?v={{ time() }}">
</head>
<body>
    {{-- Faixa superior com o degradê da marca --}}
    <div class="top-accent"></div>

    <header class="border-bottom" style="background-color: var(--ud-surface); border-color: var(--ud-border) !important;">
        <div class="container py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-4">
                <a href="{{ route('dashboard') }}" class="text-decoration-none">
                    <span class="brand-title" style="font-size: 1.5rem;">UberDesk</span>
                </a>
                <nav class="d-flex gap-3">
                    <a href="{{ route('dashboard') }}" class="text-decoration-none fw-semibold" style="color: var(--ud-text);">
                        Dashboard
                    </a>
                    <a href="{{ route('chamados.index') }}" class="text-decoration-none fw-semibold" style="color: var(--ud-text);">
                        Chamados
                    </a>
                    @if (auth()->check() && auth()->user()->perfil === \App\Enums\Perfil::ADMIN)
                        <a href="{{ route('usuarios.index') }}"
                        class="nav-link {{ request()->routeIs('usuarios.*') ? 'active fw-semibold' : '' }}">
                            Usuários
                        </a>
@endif
                </nav>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="small" style="color: var(--ud-text-muted);">
                    {{ Auth::user()->nome }}
                </span>
                <span class="badge rounded-pill" style="background-color: rgba(240, 124, 46, 0.15); color: #FF9F5A; border: 1px solid rgba(240, 124, 46, 0.35);">
                    {{ Auth::user()->perfil->descricao() }}
                </span>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-delete-ud">Sair</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container-fluid px-4 py-4">
        @yield('conteudo')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>