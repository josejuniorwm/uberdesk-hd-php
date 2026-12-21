@extends('layouts.app')

@section('titulo', 'Novo Chamado — UberDesk')

@section('conteudo')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="brand-kicker">Atendimento</div>
            <h1 class="brand-title">Novo Chamado</h1>
        </div>

        <a href="{{ route('chamados.index') }}" class="btn btn-sm btn-edit-ud">
            ← Voltar para a lista
        </a>
    </div>

    <div class="card-uberdesk p-4 p-md-5" style="max-width: 760px;">
        @if ($errors->any())
            <div class="alert mb-4 py-2 px-3 small"
                 style="background-color: rgba(230, 57, 70, 0.15); border: 1px solid rgba(230, 57, 70, 0.4); color: #FF6B78; border-radius: 8px;">
                @foreach ($errors->all() as $erro)
                    <div class="mb-0">{{ $erro }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('chamados.store') }}">
            @csrf

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    class="form-control"
                    value="{{ old('titulo') }}"
                    placeholder="Ex: Impressora do financeiro não conecta na rede"
                    maxlength="150"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label for="prioridade" class="form-label">Prioridade</label>
                <select id="prioridade" name="prioridade" class="form-select" required>
                    <option value="">Selecione...</option>
                    @foreach ($prioridades as $prioridade)
                        <option value="{{ $prioridade->value }}" @selected(old('prioridade') === $prioridade->value)>
                            {{ $prioridade->descricao() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="descricao" class="form-label">Descrição do Problema</label>
                <textarea
                    id="descricao"
                    name="descricao"
                    rows="5"
                    class="form-control"
                    placeholder="Descreva os detalhes, mensagens de erro ou passos para reproduzir..."
                    required
                >{{ old('descricao') }}</textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('chamados.index') }}" class="btn btn-delete-ud">Cancelar</a>
                <button type="submit" class="btn btn-uberdesk">Abrir Chamado</button>
            </div>
        </form>
    </div>
@endsection