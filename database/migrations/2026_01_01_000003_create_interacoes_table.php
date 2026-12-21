<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration responsável por criar a tabela "interacoes" no MySQL.
 * Equivalente à estrutura da entidade Interacao.java no Spring Boot.
 *
 * Armazena a linha do tempo de mensagens trocadas em cada chamado
 * (respostas via interface web e respostas recebidas via IMAP).
 */

return new class extends Migration
{
    /**
     * Método up(): cria a tabela interacoes e suas chaves estrangeiras.
     */
    public function up(): void
    {
        Schema::create('interacoes', function (Blueprint $table) {
            // Chave primária auto-incremento.
            $table->id();

            // Chamado ao qual esta interação pertence (@ManyToOne -> chamados.id)
            // ->cascadeOnDelete(): se um chamado for excluído do banco,
            // suas interações são apagadas juntas para não deixar registros órfãos.            $table->foreignId('chamado_id')->constrained('chamados');
            $table->foreignId('chamado_id')->constrained('chamados')->cascadeOnDelete();

            // Usuário que escreveu a mensagem — pode ser o cliente ou o técnico (@ManyToOne -> usuarios.id)            $table->text('mensagem');
            $table->foreignId('autor_id')->constrained('usuarios');

            // Conteúdo da resposta (text suporta mensagens longas vindas de e-mail)            $table->timestamps();
            $table->text('mensagem');

            // Cria "created_at" (data/hora exata da mensagem) e "updated_at"
            $table->timestamps();



        });
    }
        /**
     * Método down(): desfaz a criação da tabela em caso de rollback.
     */
    public function down(): void
    {   
        Schema::dropIfExists('interacoes');
    }


};