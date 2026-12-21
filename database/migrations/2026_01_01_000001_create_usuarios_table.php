<?php
use App\Enums\Perfil;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration responsável por criar a tabela "usuarios" no MySQL.
 *
 * No Spring Boot, o Hibernate cria/atualiza tabelas automaticamente lendo as anotações
 * @Entity e @Column da classe Usuario.java (ddl-auto=update).
 * No Laravel, controlamos a estrutura do banco por arquivos versionados chamados Migrations.
 */

return new class extends Migration
{
    /**
     * Método up(): executa a criação da tabela quando rodamos "php artisan migrate".
     */

    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table){
            // Chave primária auto-incremento (equivalente a @Id @GeneratedValue no JPA)
            $table->id();
            // Nome completo do usuário (VARCHAR 255, obrigatório)
            $table->string('nome');
            // E-mail único para login e abertura automática de chamados via IMAP.
            // O ->unique() cria um índice único no MySQL (equivalente a @Column(unique = true))
            $table->string('email')->unique();
            // Senha criptografada com BCrypt (equivalente ao BCryptPasswordEncoder do Spring).
            // Mesmo quando um cliente é criado automaticamente por e-mail, salvamos um hash aleatório aqui.
            $table->string('senha');
            // Perfil de acesso: aceita apenas os valores do nosso Enum Perfil ('ADMIN', 'TECNICO', 'CLIENTE').
            // Por padrão, qualquer novo usuário sem perfil especificado nasce como 'CLIENTE'.
            $table->enum('perfil', Perfil::valores())->default(Perfil::CLIENTE->value);
            // Token opcional usado pelo Laravel para a funcionalidade "Lembrar de mim" no login
            $table->rememberToken();
            // Cria automaticamente as colunas "created_at" e "updated_at" (auditoria de criação/edição)
            $table->timestamps();


        });
        
    }
    /**
     * Método down(): desfaz a operação (apaga a tabela) caso precisemos dar rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }

};
