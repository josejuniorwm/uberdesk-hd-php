@extends('layouts.app')

@section('titulo', "Chamado #{$chamado->id} — UberDesk")

@section('conteudo')
    @php
        $classeStatus = match ($chamado->status) {
            \App\Enums\Status::ABERTO => 'status-aberto',
            \App\Enums\Status::EM_ANDAMENTO => 'status-andamento',
            \App\Enums\Status::FECHADO => 'status-fechado',
        };

        $classePrioridade = match ($chamado->prioridade) {
            \App\Enums\Prioridade::ALTA => 'bg-danger text-white',
            \App\Enums\Prioridade::MEDIA => 'bg-warning text-dark',
            \App\Enums\Prioridade::BAIXA => 'prioridade-baixa',
        };
    @endphp

    {{-- Cabeçalho --}}
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="brand-kicker">Chamado #{{ $chamado->id }}</div>
            <h1 class="brand-title" style="font-size: 1.9rem;">{{ $chamado->titulo }}</h1>
        </div>

        <a href="{{ route('chamados.index') }}" class="btn btn-sm btn-edit-ud">
            ← Voltar para a lista
        </a>
    </div>

    {{-- Alertas de Flash Session --}}
    @if (session('sucesso'))
        <div class="alert mb-4 py-2 px-3 small"
            style="background-color: rgba(25, 135, 84, 0.15); border: 1px solid rgba(25, 135, 84, 0.4); color: #75b798; border-radius: 8px;">
            {{ session('sucesso') }}
        </div>
    @endif

    @if (session('erro'))
        <div class="alert mb-4 py-2 px-3 small"
            style="background-color: rgba(230, 57, 70, 0.15); border: 1px solid rgba(230, 57, 70, 0.4); color: #FF6B78; border-radius: 8px;">
            {{ session('erro') }}
        </div>
    @endif

    {{-- Card de Detalhes do Chamado --}}
    <div class="card-uberdesk p-4 mb-4">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge {{ $classeStatus }}">{{ $chamado->status->descricao() }}</span>
            <span class="badge {{ $classePrioridade }}">Prioridade: {{ $chamado->prioridade->descricao() }}</span>
        </div>

        <div class="row g-3 small mb-4 pb-3 border-bottom"
            style="border-color: var(--ud-border) !important; color: var(--ud-text-muted);">
            <div class="col-12 col-md-4">
                <strong style="color: var(--ud-text);">Cliente:</strong> {{ $chamado->cliente->nome ?? '—' }}
            </div>
            <div class="col-12 col-md-4">
                <strong style="color: var(--ud-text);">Técnico:</strong> {{ $chamado->tecnico->nome ?? 'Não atribuído' }}
                @if (auth()->user()->perfil !== \App\Enums\Perfil::CLIENTE)
                    <form method="POST" action="{{ route('chamados.atribuir', $chamado) }}"
                        class="d-flex gap-2 align-items-center mt-2">
                        @csrf
                        @method('PATCH')

                        <select name="tecnico_id" class="form-select form-select-sm">
                            <option value="">Não atribuído</option>
                            @foreach ($tecnicos as $tecnico)
                                <option value="{{ $tecnico->id }}" @selected($chamado->tecnico_id === $tecnico->id)>
                                    {{ $tecnico->nome }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-sm btn-uberdesk">
                            Salvar
                        </button>
                    </form>
                @endif
            </div>
            <div class="col-12 col-md-4">
                <strong style="color: var(--ud-text);">Aberto em:</strong> {{ $chamado->created_at->format('d/m/Y H:i') }}
            </div>
        </div>

        <h2 class="h6 text-uppercase fw-bold mb-2" style="color: var(--ud-text-muted); letter-spacing: 0.06rem;">
            Descrição
        </h2>
        <p class="mb-0" style="white-space: pre-line; line-height: 1.6;">{{ $chamado->descricao }}</p>
    </div>

    {{-- Histórico de Interações --}}
    <div class="card-uberdesk p-4 mb-4">
        <h2 class="h6 text-uppercase fw-bold mb-3" style="color: var(--ud-text-muted); letter-spacing: 0.06rem;">
            Histórico de Interações ({{ $chamado->interacoes->count() }})
        </h2>

        @forelse ($chamado->interacoes as $interacao)
            <div class="p-3 mb-3 rounded-3" style="background-color: var(--ud-bg); border: 1px solid var(--ud-border);">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <strong style="color: var(--ud-text);">{{ $interacao->autor->nome ?? 'Usuário' }}</strong>
                        @if ($interacao->autor)
                            <span class="badge rounded-pill"
                                style="background-color: rgba(240, 124, 46, 0.15); color: #FF9F5A; font-size: 0.72rem;">
                                {{ $interacao->autor->perfil->descricao() }}
                            </span>
                        @endif
                    </div>
                    <span class="small" style="color: var(--ud-text-muted);">
                        {{ $interacao->created_at->format('d/m/Y H:i') }}
                    </span>
                </div>
                <p class="mb-0" style="white-space: pre-line;">{{ $interacao->mensagem }}</p>
            </div>
        @empty
            <p class="small mb-0" style="color: var(--ud-text-muted);">
                Nenhuma interação registrada ainda.
            </p>
        @endforelse
    </div>

    {{-- Formulário de Nova Resposta --}}
    @if ($chamado->status !== \App\Enums\Status::FECHADO)
        <div class="card-uberdesk p-4">
            <h2 class="h6 text-uppercase fw-bold mb-3" style="color: var(--ud-text-muted); letter-spacing: 0.06rem;">
                Adicionar Resposta
            </h2>

            @if ($errors->any())
                <div class="alert mb-3 py-2 px-3 small"
                    style="background-color: rgba(230, 57, 70, 0.15); border: 1px solid rgba(230, 57, 70, 0.4); color: #FF6B78; border-radius: 8px;">
                    @foreach ($errors->all() as $erro)
                        <div class="mb-0">{{ $erro }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('chamados.responder', $chamado) }}">
                @csrf

                <div class="mb-3">
                    <textarea name="mensagem" rows="4" class="form-control"
                        placeholder="Digite sua resposta ou atualização do atendimento..." required>{{ old('mensagem') }}</textarea>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        {{-- Apenas Técnico e Admin podem encerrar o chamado --}}
                        @if (Auth::user()->perfil !== \App\Enums\Perfil::CLIENTE)
                            <label class="encerrar-box">
                                <input type="checkbox" name="encerrar" value="1">
                                <span>Encerrar chamado ao enviar</span>
                            </label>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-uberdesk">
                        Enviar Resposta
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="card-uberdesk p-3 text-center small" style="color: var(--ud-text-muted);">
            Este chamado foi encerrado e está disponível apenas para consulta.
        </div>
    @endif
@endsection
