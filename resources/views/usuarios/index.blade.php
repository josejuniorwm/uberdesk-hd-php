@extends('layouts.app')

@section('titulo', 'Usuários — UberDesk')

@section('conteudo')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="brand-kicker">Administração</div>
            <h1 class="brand-title">Usuários</h1>
        </div>

        <a href="{{ route('usuarios.create') }}" class="btn btn-uberdesk">
            + Novo Usuário
        </a>
    </div>

    @if (session('sucesso'))
        <div class="alert mb-4 py-2 px-3 small"
             style="background-color: rgba(25, 135, 84, 0.15); border: 1px solid rgba(25, 135, 84, 0.4); color: #75b798; border-radius: 8px;">
            {{ session('sucesso') }}
        </div>
    @endif

    <div class="card-uberdesk">
        <div class="table-responsive">
            <table class="table table-uberdesk table-striped table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Perfil</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td class="fw-bold" style="color: var(--ud-orange);">#{{ $usuario->id }}</td>
                            <td class="fw-semibold">{{ $usuario->nome }}</td>
                            <td style="color: var(--ud-text-muted);">{{ $usuario->email }}</td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ $usuario->perfil->value }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-sm btn-edit-ud">
                                    Editar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5" style="color: var(--ud-text-muted);">
                                Nenhum usuário cadastrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($usuarios->hasPages())
        <div class="mt-4">
            {{ $usuarios->links() }}
        </div>
    @endif
@endsection