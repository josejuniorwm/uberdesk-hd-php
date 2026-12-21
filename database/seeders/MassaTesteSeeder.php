<?php

namespace Database\Seeders;

use App\Enums\Perfil;
use App\Enums\Prioridade;
use App\Enums\Status;
use App\Models\Chamado;
use App\Models\Interacao;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MassaTesteSeeder extends Seeder
{
    public function run(): void
    {
        $senhaPadrao = Hash::make('123456');

        // 1. Usuários (1 Admin, 3 Técnicos, 3 Clientes)
        $admin = Usuario::firstOrCreate(
            ['email' => 'admin@uberdesk.com'],
            ['nome' => 'Carlos Admin', 'senha' => $senhaPadrao, 'perfil' => Perfil::ADMIN]
        );

        $tec1 = Usuario::firstOrCreate(
            ['email' => 'ana.tecnica@uberdesk.com'],
            ['nome' => 'Ana Paula (Suporte N2)', 'senha' => $senhaPadrao, 'perfil' => Perfil::TECNICO]
        );

        $tec2 = Usuario::firstOrCreate(
            ['email' => 'bruno.tecnico@uberdesk.com'],
            ['nome' => 'Bruno Silva (Infra)', 'senha' => $senhaPadrao, 'perfil' => Perfil::TECNICO]
        );

        $tec3 = Usuario::firstOrCreate(
            ['email' => 'mariana.tecnica@uberdesk.com'],
            ['nome' => 'Mariana Costa (Sistemas)', 'senha' => $senhaPadrao, 'perfil' => Perfil::TECNICO]
        );

        $cli1 = Usuario::firstOrCreate(
            ['email' => 'joao.cliente@empresa.com'],
            ['nome' => 'João Mendes (Financeiro)', 'senha' => $senhaPadrao, 'perfil' => Perfil::CLIENTE]
        );

        $cli2 = Usuario::firstOrCreate(
            ['email' => 'fernanda.cliente@empresa.com'],
            ['nome' => 'Fernanda Lima (RH)', 'senha' => $senhaPadrao, 'perfil' => Perfil::CLIENTE]
        );

        $cli3 = Usuario::firstOrCreate(
            ['email' => 'ricardo.cliente@empresa.com'],
            ['nome' => 'Ricardo Alves (Comercial)', 'senha' => $senhaPadrao, 'perfil' => Perfil::CLIENTE]
        );

        // 2. Chamados + Interações
        $chamadosDados = [
            [
                'titulo'     => 'Impressora do Financeiro não imprime boletos',
                'descricao'  => 'A impressora HP da sala 3 está piscando luz vermelha e a fila travou.',
                'prioridade' => Prioridade::ALTA,
                'status'     => Status::EM_ANDAMENTO,
                'cliente_id' => $cli1->id,
                'tecnico_id' => $tec2->id,
                'interacoes' => [
                    ['autor_id' => $tec2->id, 'mensagem' => 'Recebido, João! Vou reiniciar o spooler de impressão remotamente.'],
                    ['autor_id' => $cli1->id, 'mensagem' => 'Beleza, Bruno. A luz parou de piscar, mas ainda não saiu o papel.'],
                    ['autor_id' => $tec2->id, 'mensagem' => 'Estou descendo aí para verificar se há papel atolado na bandeja.'],
                ],
            ],
            [
                'titulo'     => 'Solicitação de acesso ao sistema de folha',
                'descricao'  => 'Nova estagiária do RH precisa de login no ERP até sexta-feira.',
                'prioridade' => Prioridade::MEDIA,
                'status'     => Status::ABERTO,
                'cliente_id' => $cli2->id,
                'tecnico_id' => null,
                'interacoes' => [],
            ],
            [
                'titulo'     => 'VPN caindo a cada 10 minutos no home office',
                'descricao'  => 'Estou em viagem visitando clientes e a VPN desconecta toda hora.',
                'prioridade' => Prioridade::ALTA,
                'status'     => Status::EM_ANDAMENTO,
                'cliente_id' => $cli3->id,
                'tecnico_id' => $tec1->id,
                'interacoes' => [
                    ['autor_id' => $tec1->id, 'mensagem' => 'Oi Ricardo, atualizei seu perfil no firewall. Pode testar reconectar?'],
                    ['autor_id' => $cli3->id, 'mensagem' => 'Conectei agora, vou ficar monitorando pelos próximos 20 minutos.'],
                ],
            ],
            [
                'titulo'     => 'Troca de mouse com clique duplo',
                'descricao'  => 'O botão esquerdo do meu mouse está falhando e dando clique duplo sozinho.',
                'prioridade' => Prioridade::BAIXA,
                'status'     => Status::FECHADO,
                'cliente_id' => $cli1->id,
                'tecnico_id' => $tec2->id,
                'interacoes' => [
                    ['autor_id' => $tec2->id, 'mensagem' => 'Mouse substituído por um novo Logitech na estação 14.'],
                    ['autor_id' => $cli1->id, 'mensagem' => 'Testado e funcionando perfeitamente, obrigado!'],
                ],
            ],
            [
                'titulo'     => 'Erro 500 ao gerar relatório mensal de vendas',
                'descricao'  => 'Ao filtrar o mês de novembro no painel comercial, a tela fica branca.',
                'prioridade' => Prioridade::ALTA,
                'status'     => Status::FECHADO,
                'cliente_id' => $cli3->id,
                'tecnico_id' => $tec3->id,
                'interacoes' => [
                    ['autor_id' => $tec3->id, 'mensagem' => 'Identifiquei um timeout na consulta do banco. Aplicando correção.'],
                    ['autor_id' => $tec3->id, 'mensagem' => 'Correção publicada em produção. Relatório gerando em 2 segundos. Encerrando chamado.'],
                ],
            ],
            [
                'titulo'     => 'Instalação do Microsoft Teams na sala de reuniões',
                'descricao'  => 'Precisamos do Teams logado no notebook da sala 2 para a entrevista de amanhã.',
                'prioridade' => Prioridade::MEDIA,
                'status'     => Status::ABERTO,
                'cliente_id' => $cli2->id,
                'tecnico_id' => null,
                'interacoes' => [],
            ],
        ];

        foreach ($chamadosDados as $item) {
            $interacoes = $item['interacoes'];
            unset($item['interacoes']);

            $chamado = Chamado::create($item);

            foreach ($interacoes as $msg) {
                Interacao::create([
                    'chamado_id' => $chamado->id,
                    'autor_id'   => $msg['autor_id'],
                    'mensagem'   => $msg['mensagem'],
                ]);
            }
        }
    }
}