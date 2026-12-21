@extends('layouts.app')

@section('titulo', 'Chamados — UberDesk')

@section('conteudo')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="brand-kicker">Atendimento</div>
            <h1 class="brand-title">Chamados</h1>
        </div>

        {{-- Botão preparado para o próximo passo (tela de abertura de chamado) --}}
        <a href="#" class="btn btn-uberdesk">
            + Novo Chamado
        </a>
    </div>

    {{-- Mensagem de sucesso (Flash Session) para quando criarmos/editarmos chamados --}}
    @if (session('sucesso'))
        <div class="alert mb-4 py-2 px-3 small"
             style="background-color: rgba(25, 135, 84, 0.15); border: 1px solid rgba(25, 135, 84, 0.4); color: #75b798; border-radius: 8px;">
            {{ session('sucesso') }}
        </div>
    @endif
    {{-- Barra de busca e filtro por status --}}
    <div class="card-uberdesk p-3 mb-4">
        <form method="GET" action="{{ route('chamados.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <label for="busca" class="form-label small mb-1">Buscar por título</label>
                <input
                    type="text"
                    id="busca"
                    name="busca"
                    class="form-control"
                    value="{{ request('busca') }}"
                    placeholder="Ex: impressora, acesso, senha..."
                >
            </div>

            <div class="col-12 col-md-3">
                <label for="status" class="form-label small mb-1">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Todos</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                            {{ $status->descricao() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="prioridade" class="form-label small fw-semibold">Prioridade</label>
                <select name="prioridade" id="prioridade" class="form-select">
                    <option value="">Todas</option>
                    @foreach (\App\Enums\Prioridade::cases() as $prioridadeOption)
                        <option value="{{ $prioridadeOption->value }}" @selected(request('prioridade') === $prioridadeOption->value)>
                            {{ $prioridadeOption->descricao() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-uberdesk flex-grow-1">
                    Filtrar
                </button>

                @if (request()->filled('busca') || request()->filled('status'))
                    <a href="{{ route('chamados.index') }}" class="btn btn-delete-ud">
                        Limpar
                    </a>
                @endif
            </div>
        </form>
    </div>    
    <div class="card-uberdesk">
        <div class="table-responsive">
            <table class="table table-uberdesk table-striped table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Título</th>
                        <th>Cliente</th>
                        <th>Técnico</th>
                        <th class="text-center">Prioridade</th>
                        <th class="text-center">Status</th>
                        <th>Aberto em</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($chamados as $chamado)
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

                        <tr>
                            <td class="fw-bold" style="color: var(--ud-orange);">#{{ $chamado->id }}</td>
                            <td class="fw-semibold">{{ $chamado->titulo }}</td>
                            <td>{{ $chamado->cliente->nome ?? '—' }}</td>
                            <td style="color: var(--ud-text-muted);">
                                {{ $chamado->tecnico->nome ?? 'Não atribuído' }}
                            </td>
                          {{-- Prioridade --}}
                            <td class="text-center">
                                <span class="d-inline-flex align-items-center justify-content-center ud-circle-badge rounded-circle ud-prio-{{ strtolower($chamado->prioridade->value) }}"
                                    title="Prioridade: {{ $chamado->prioridade->descricao() }}">
                                    {{ $chamado->prioridade->sigla() }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="text-center">
                                <span class="d-inline-flex align-items-center justify-content-center ud-circle-badge rounded-circle ud-status-{{ strtolower($chamado->status->value) }}"
                                    title="Status: {{ $chamado->status->descricao() }}">
                                    {{ $chamado->status->sigla() }}
                                </span>
                            </td>
                            <td class="small" style="color: var(--ud-text-muted);">
                                {{ $chamado->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('chamados.show', $chamado) }}" class="btn btn-sm btn-edit-ud">Detalhes</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5" style="color: var(--ud-text-muted);">
                                @if (request()->filled('busca') || request()->filled('status'))
                                    Nenhum chamado encontrado com os critérios informados.
                                @else
                                    Nenhum chamado encontrado.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Links de paginação do Laravel --}}
    @if ($chamados->hasPages())
        <div class="mt-4">
            {{ $chamados->links() }}
        </div>
    @endif
@endsection