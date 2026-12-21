<?php

namespace App\Enums;

/**
 * Enum Status (PHP 8.1+ Backed Enum).
 * Equivalente direto ao "public enum Status" do Spring Boot.
 */
enum Status: string
{
    case ABERTO = 'ABERTO';
    case EM_ANDAMENTO = 'EM_ANDAMENTO';
    case FECHADO = 'FECHADO';

    /**
     * Retorna um rótulo amigável para exibir nas telas Blade.
     */
    public function descricao(): string
    {
        return match ($this) {
            self::ABERTO => 'Aberto',
            self::EM_ANDAMENTO => 'Em Andamento',
            self::FECHADO => 'Fechado',
        };
    }

    /**
     * Retorna a classe de cor/badge para estilização no frontend.
     */
    public function corBadge(): string
    {
        return match ($this) {
            self::ABERTO => 'badge-aberto',
            self::EM_ANDAMENTO => 'badge-andamento',
            self::FECHADO => 'badge-fechado',
        };
    }

    public function sigla(): string
    {
        return match ($this) {
            self::ABERTO => 'A',
            self::EM_ANDAMENTO => 'E',
            self::FECHADO => 'F',
        };
    }

    /**
     * Retorna a lista de todos os valores em string ['ABERTO', 'EM_ANDAMENTO', 'FECHADO'].
     */
    public static function valores(): array
    {
        return array_column(self::cases(), 'value');
    }
}