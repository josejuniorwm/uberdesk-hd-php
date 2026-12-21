<?php

namespace Database\Seeders;

use App\Enums\Perfil;
use App\Enums\Prioridade;
use App\Enums\Status;
use App\Models\Chamado;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class ChamadoSeeder extends Seeder
{
    public function run(): void
    {
        $cliente = Usuario::where('perfil', Perfil::CLIENTE)->first() ?? Usuario::first();
        $tecnico = Usuario::where('perfil', Perfil::TECNICO)->first();

        $chamados = [
            ['titulo' => 'Impressora do financeiro não imprime', 'prioridade' => Prioridade::ALTA, 'status' => Status::ABERTO],
            ['titulo' => 'Reset de senha do e-mail corporativo', 'prioridade' => Prioridade::MEDIA, 'status' => Status::ABERTO],
            ['titulo' => 'Erro ao acessar sistema de notas fiscais', 'prioridade' => Prioridade::ALTA, 'status' => Status::EM_ANDAMENTO],
            ['titulo' => 'Solicitação de mouse sem fio', 'prioridade' => Prioridade::BAIXA, 'status' => Status::FECHADO],
            ['titulo' => 'VPN caindo a cada 10 minutos', 'prioridade' => Prioridade::ALTA, 'status' => Status::EM_ANDAMENTO],
            ['titulo' => 'Impressora travando papel na bandeja 2', 'prioridade' => Prioridade::MEDIA, 'status' => Status::ABERTO],
            ['titulo' => 'Liberar acesso à pasta compartilhada do RH', 'prioridade' => Prioridade::MEDIA, 'status' => Status::FECHADO],
            ['titulo' => 'Monitor piscando na estação 14', 'prioridade' => Prioridade::BAIXA, 'status' => Status::ABERTO],
            ['titulo' => 'Configurar assinatura de e-mail novo', 'prioridade' => Prioridade::BAIXA, 'status' => Status::FECHADO],
            ['titulo' => 'Lentidão extrema no ERP após atualização', 'prioridade' => Prioridade::ALTA, 'status' => Status::EM_ANDAMENTO],
            ['titulo' => 'Troca de senha do usuário bloqueado no AD', 'prioridade' => Prioridade::ALTA, 'status' => Status::ABERTO],
            ['titulo' => 'Instalar pacote Office no notebook novo', 'prioridade' => Prioridade::MEDIA, 'status' => Status::EM_ANDAMENTO],
            ['titulo' => 'Wi-Fi da sala de reuniões sem internet', 'prioridade' => Prioridade::ALTA, 'status' => Status::ABERTO],
            ['titulo' => 'Dúvida sobre backup automático na nuvem', 'prioridade' => Prioridade::BAIXA, 'status' => Status::FECHADO],
            ['titulo' => 'Impressora térmica não reconhece etiqueta', 'prioridade' => Prioridade::MEDIA, 'status' => Status::EM_ANDAMENTO],
        ];

        foreach ($chamados as $item) {
            Chamado::create([
                'titulo'     => $item['titulo'],
                'descricao'  => 'Chamado gerado automaticamente para testes de filtro e paginação no UberDesk.',
                'prioridade' => $item['prioridade'],
                'status'     => $item['status'],
                'cliente_id' => $cliente->id,
                'tecnico_id' => $item['status'] === Status::ABERTO ? null : $tecnico?->id,
            ]);
        }
    }
}