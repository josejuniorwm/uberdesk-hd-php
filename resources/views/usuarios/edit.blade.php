@extends('layouts.app')

@section('titulo', 'Editar Usuário — UberDesk')

@section('conteudo')
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <div class="brand-kicker">Administração</div>
            <h1 class="brand-title">Editar Usuário #{{ $usuario->id }}</h1>
        </div>

        <a href="{{ route('usuarios.index') }}" class="btn btn-edit-ud">
            Voltar
        </a>
    </div>

    <div class="card-uberdesk p-4">
        <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    class="form-control @error('nome') is-invalid @enderror"
                    value="{{ old('nome', $usuario->nome) }}"
                    required
                >
                @error('nome')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $usuario->email) }}"
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label for="senha" class="form-label">Nova Senha <span class="small" style="color: var(--ud-text-muted);">(opcional)</span></label>
                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        class="form-control @error('senha') is-invalid @enderror"
                        placeholder="Deixe em branco para manter a atual"
                    >
                    @error('senha')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="perfil" class="form-label">Perfil</label>
                    <select
                        id="perfil"
                        name="perfil"
                        class="form-select @error('perfil') is-invalid @enderror"
                        required
                    >
                        @foreach ($perfis as $perfil)
                            <option value="{{ $perfil->value }}" @selected(old('perfil', $usuario->perfil->value) === $perfil->value)>
                                {{ $perfil->value }}
                            </option>
                        @endforeach
                    </select>
                    @error('perfil')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('usuarios.index') }}" class="btn btn-delete-ud">Cancelar</a>
                <button type="submit" class="btn btn-uberdesk">Atualizar Usuário</button>
            </div>
        </form>
    </div>
@endsection