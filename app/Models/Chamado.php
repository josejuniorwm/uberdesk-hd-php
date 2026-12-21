<?php

namespace App\Models;

use App\Enums\Prioridade;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Chamado (Eloquent ORM).
 * Equivalente direto à entidade Chamado.java do projeto Spring Boot.
 */

class Chamado extends Model
{
    use HasFactory;

    // Define explicitamente o nome da tabela no MySQL (@Table(name = "chamados"))
    protected $table = 'chamados';

    /**
     * Campos permitidos para preenchimento em massa via Chamado::create([...]).
     */

    protected $fillable = [
        'titulo',
        'descricao',
        'status',
        'prioridade',
        'usuario_id',
        'tecnico_id'
    ];

    /**
     * Conversões automáticas de tipos entre o MySQL e o PHP.
     */
    protected function casts(): array
    {
        return [
            // Converte as strings do banco direto para nossos Enums PHP 8.3
            'status' => Status::class,
            'prioridade' => Prioridade::class,
            // Converte o timestamp do MySQL para objeto Carbon (equivalente ao LocalDateTime do Java)
            'data_fechamento'  => 'datetime',
        ];
    }
        // =========================================================================
    // RELACIONAMENTOS (Equivalente a @ManyToOne e @OneToMany no Spring Data JPA)
    // =========================================================================

    /**
     * Cliente que abriu o chamado (@ManyToOne -> cliente_id).
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Técnico responsável pelo atendimento (@ManyToOne -> tecnico_id).
     * Pode retornar null enquanto o chamado não for atribuído.
     */
    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'tecnico_id');
    }

    /**
     * Histórico de interações (mensagens) deste chamado (@OneToMany).
     * Já retorna ordenado da mensagem mais antiga para a mais recente.
     */
    public function interacoes(): HasMany
    {   
        return $this->hasMany(Interacao::class, 'chamado_id')->orderBy('created_at', 'asc');
    }

    // =========================================================================
    // MÉTODOS AUXILIARES
    // =========================================================================

    /**
     * Verifica se o chamado já está encerrado.
     */

    public function isFechado(): bool
    {
        return $this->status === Status::FECHADO;
    }

    /**
     * Retorna o assunto padronizado para envio de e-mails SMTP:
     * Ex: "[Chamado #42] Erro ao acessar VPN"
     */
    public function assuntoEmail(): string
    {
        return "[Chamado #{$this->id}] {$this->titulo}";
    }
    }