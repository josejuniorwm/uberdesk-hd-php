@extends('layouts.app')

@section('titulo', 'Dashboard — UberDesk')

@section('conteudo')
    <div class="mb-4">
        <div class="brand-kicker">Painel de Controle</div>
        <h1 class="brand-title">Dashboard</h1>
        <p class="mt-1" style="color: var(--ud-text-muted);">
            Olá, {{ Auth::user()->nome }}. Confira o resumo atual dos chamados.
        </p>
    </div>

    <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card-uberdesk p-4 h-100">
                <span class="small text-uppercase fw-semibold" style="color: var(--ud-text-muted);">Total de Chamados</span>
                <div class="fs-1 fw-bold mt-2">{{ $totalChamados }}</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card-uberdesk p-4 h-100">
                <span class="badge status-aberto mb-2">Abertos</span>
                <div class="fs-1 fw-bold">{{ $abertos }}</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card-uberdesk p-4 h-100">
                <span class="badge status-andamento mb-2">Em Andamento</span>
                <div class="fs-1 fw-bold">{{ $emAndamento }}</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card-uberdesk p-4 h-100">
                <span class="badge status-fechado mb-2">Fechados</span>
                <div class="fs-1 fw-bold">{{ $fechados }}</div>
            </div>
        </div>
    </div>
@endsection