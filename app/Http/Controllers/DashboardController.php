<?php

namespace App\Http\Controllers;

use App\Enums\Perfil;
use App\Enums\Status;
use App\Models\Chamado;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        /** @var \App\Models\Usuario $usuario */
        $usuario = Auth::user();

        $baseQuery = Chamado::query();

        // Cliente vê apenas os contadores dos próprios chamados
        if ($usuario->perfil === Perfil::CLIENTE) {
            $baseQuery->where('cliente_id', $usuario->id);
        }

        $totalChamados = (clone $baseQuery)->count();
        $abertos = (clone $baseQuery)->where('status', Status::ABERTO)->count();
        $emAndamento = (clone $baseQuery)->where('status', Status::EM_ANDAMENTO)->count();
        $fechados = (clone $baseQuery)->where('status', Status::FECHADO)->count();

        return view('dashboard', compact('totalChamados', 'abertos', 'emAndamento', 'fechados'));
    }
}