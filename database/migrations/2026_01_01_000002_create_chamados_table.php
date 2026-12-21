<?php 

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;  


/**
 * Migration responsável por criar a tabela "chamados" no MySQL.
 * Equivalente à estrutura gerada pelo Hibernate para a entidade Chamado.java.
 */

return new class extends Migration
{
    /**
     * Método up(): cria a tabela chamados e seus relacionamentos (chaves estrangeiras).
     */
    public function up(): void
    {
        Schema::create('chamados', function (Blueprint $table) {
            // Chave primária auto-incremento.
            // Esse ID será usado no protocolo de e-mail: [Chamado #ID]
            $table->id();

            // Assunto/título do chamado (VARCHAR 255)
            $table->string('titulo');
            
            // Descrição detalhada do problema.
            // Usamos "text" em vez de "string" porque e-mails recebidos via IMAP podem ser longos.
            $table->text('descricao');

            $table->enum('status', Status::valores())->default(Status::ABERTO->value);
            // Prioridade do chamado: aceita apenas os valores do Enum Prioridade.
            // Quando o chamado entra por e-mail (sem o cliente escolher), nasce como 'MEDIA'.
            $table->enum('prioridade', Prioridade::valores())->default(Prioridade::MEDIA->value);

            // Relacionamento com o Cliente (equivalente a @ManyToOne @JoinColumn(name = "cliente_id"))
            // Obrigatório: todo chamado pertence a um cliente (mesmo os criados automaticamente por e-mail).
            // ->constrained('usuarios') cria a chave estrangeira apontando para usuarios.id.
            $table->foreignId('cliente_id')->constrained('usuarios');

            // Relacionamento com o Técnico responsável (equivalente a @ManyToOne no JPA)
            // ->nullable(): permite começar vazio (NULL), pois um chamado aberto via IMAP
            // ou pelo cliente ainda não tem um técnico atribuído.
            $table->foreignId('tecnico_id')->nullable()->constrained('usuarios');

            // Data e hora em que o chamado foi encerrado pelo técnico (começa vazia)
            $table->timestamp('data_fechamento')->nullable();

            // Cria "created_at" (data de abertura) e "updated_at" (última atualização)
            $table->timestamps();

            
        });
    }
    /**
     * Método down(): desfaz a criação da tabela em caso de rollback.
     */

    public function down(): void
    {
        Schema::dropIfExists('chamados');
    }

};