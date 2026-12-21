<?php

namespace Database\Seeders;

use App\Enums\Perfil;
use App\Enums\Prioridade;
use App\Enums\Status;
use App\Models\Chamado;
use App\Models\Interacao;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

/**
 * Seeder principal do banco de dados.
 * Equivalente a um CommandLineRunner ou data.sql no Spring Boot.
 *
 * Popula o MySQL com usuários iniciais (Admin, Técnico e Cliente)
 * e um chamado de exemplo para testes de login e listagem.
 */

class DatabaseSeeder extends Seeder
{
    /**
     * Executa o preenchimento inicial do banco.
     */
    public function run(): void
    {
        // 1. Cria o Administrador (se o e-mail ainda não existir)
        $admin = Usuario::firstOrCreate(
            ['email' => 'admin@uberdesk.com'],
            [
                'nome' => 'Administrador UberDesk',
                'senha' => '123456', // O cast 'hashed' no Model Usuario aplica BCrypt automaticamente
                'perfil' => Perfil::ADMIN,
            ]
        );

        // 2. Cria o Técnico de Suporte
        $tecnico = Usuario::firstOrCreate(
            ['email' => 'tecnico@uberdesk.com'],
            [
                'nome' => 'Carlos Técnico',
                'senha' => '123456',
                'perfil' => Perfil::TECNICO,
            ]
        );

        // 3. Cria o Cliente
        $cliente = Usuario::firstOrCreate(
            ['email' => 'cliente@uberdesk.com'],
            [
                'nome' => 'Maria Cliente',
                'senha' => '123456',
                'perfil' => Perfil::CLIENTE,
            ]
        );

        // 4. Cria um Chamado de teste vinculado ao Cliente e ao Técnico
        $chamado = Chamado::firstOrCreate(
            ['titulo' => 'Erro ao acessar a VPN corporativa'],
            [
                'descricao' => 'Ao tentar conectar na VPN hoje cedo, recebi erro de autenticação.',
                'status' => Status::EM_ANDAMENTO,
                'prioridade' => Prioridade::ALTA,
                'cliente_id' => $cliente->id,
                'tecnico_id' => $tecnico->id,
            ]
        );

        // 5. Cria uma Interação inicial nesse chamado (apenas se ainda não houver nenhuma)
        if ($chamado->interacoes()->count() === 0) {
            Interacao::create([
                'chamado_id' => $chamado->id,
                'autor_id' => $tecnico->id,
                'mensagem' => 'Olá Maria! Já estou verificando as permissões do seu usuário na VPN.',
            ]);
        }
    }
}