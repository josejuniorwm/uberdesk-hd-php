<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Interacao (Eloquent ORM).
 * Equivalente direto à entidade Interacao.java do projeto Spring Boot.
 *
 * Representa cada mensagem enviada no histórico de um chamado,
 * seja pela interface web ou recebida via integração de e-mail (IMAP).
 */

class Interacao extends Model
{
    use HasFactory;

    // Define explicitamente o nome da tabela no MySQL (@Table(name = "interacoes"))
    protected $table = 'interacoes';

    /**
     * Campos permitidos para preenchimento em massa via Interacao::create([...]).
     */
    protected $fillable = [
        'chamado_id',
        'autor_id',
        'mensagem'
    ];

    // =========================================================================
    // RELACIONAMENTOS (Equivalente ao @ManyToOne do Spring Data JPA)
    // =========================================================================

    /**
     * Chamado ao qual esta interação pertence (@ManyToOne -> chamado_id).
     */

    public function chamado(): BelongsTo
    {
        return $this->belongsTo(Chamado::class, 'chamado_id');

    }

    /**
     * Usuário que escreveu a mensagem — cliente, técnico ou admin (@ManyToOne -> autor_id).
     */
    public function autor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'autor_id');
    }

  
    // =========================================================================
    // MÉTODOS AUXILIARES
    // =========================================================================

    /**
     * Facilita identificar nas telas Blade (e no sistema de notificações)
     * se a mensagem foi enviada pelo cliente ou pela equipe de suporte.
     */
    public function isDoCliente(): bool
    {
        return $this->autor !== null && $this->autor->isCliente();
    }
}