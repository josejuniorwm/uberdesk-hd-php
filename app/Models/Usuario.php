<?php

namespace App\Models;

use App\Enums\Perfil;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model Usuario (Eloquent ORM).
 * Equivalente à entidade Usuario.java + implementação de UserDetails do Spring Security.
 *
 * Ao estender "Authenticatable", o Laravel já sabe que esta classe representa
 * o usuário que faz login no sistema (sessão, cookies e controle de acesso).
 */

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    // Define explicitamente o nome da tabela no MySQL (equivalente a @Table(name = "usuarios"))
    protected $table = 'usuarios'; // Nome da tabela no banco de dados
    
    /**
     * Campos permitidos para preenchimento em massa (ex: Usuario::create([...])).
     * Protege contra "Mass Assignment" (evita que alguém injete campos indevidos via formulário).
     */
    protected $fillable = [
        'nome',
        'email',
        'senha',
        'perfil',
    ];  
    
    /**
     * Campos ocultados automaticamente quando o Model é convertido para JSON/Array.
     * Garante que o hash da senha nunca vaze em respostas de API ou polling.
     */
    protected $hidden = [
        'senha',
        'remember_token',
    ];
   
    /**
     * Conversões automáticas de tipos (Casts) entre o MySQL e o PHP.
     */
    protected function casts(): array
    {
        return [
            // Converte automaticamente a string do banco ('ADMIN', 'TECNICO', 'CLIENTE')
            // para o nosso Enum App\Enums\Perfil (equivalente a @Enumerated(EnumType.STRING))
            'senha' => 'hashed',
            'perfil' => Perfil::class,
        ];
    }

    /**
     * Avisa o sistema de autenticação do Laravel que nossa coluna de senha
     * no MySQL se chama "senha" (e não "password", que é o padrão em inglês).
     */
    public function getAuthPasswordName(): string
    {
        return 'senha';
    }

    // =========================================================================
    // RELACIONAMENTOS (Equivalente ao @OneToMany do Spring Data JPA)
    // =========================================================================

    /**
     * Chamados abertos por este usuário atuando como Cliente.
     */
    public function chamadosAbertos(): HasMany
    {
        return $this->hasMany(Chamado::class, 'cliente_id');    
    }

    /**
     * Chamados atribuídos a este usuário atuando como Técnico.
     */
    public function chamadosAtribuidos(): HasMany
    {
        return $this->hasMany(Chamado::class, 'tecnico_id');
    }

    /**
     * Interações (mensagens/respostas) escritas por este usuário.
     */
    public function interacoes(): HasMany
    {
        return $this->hasMany(Interacao::class, 'autor_id');
    }

    // =========================================================================
    // MÉTODOS AUXILIARES DE PERFIL (Facilitam checagens nos Controllers e Blade)
    // =========================================================================

    public function isAdmin(): bool
    {
        return $this->perfil === Perfil::ADMIN;
    }

    public function isTecnico(): bool
    {
        return $this->perfil === Perfil::TECNICO;
    }   

    public function isCliente(): bool
    {
        return $this->perfil === Perfil::CLIENTE;
    }
}   