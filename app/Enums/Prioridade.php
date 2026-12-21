<?php

namespace App\Enums;

/**
 * Enum Prioridade (PHP 8.3 Backed Enum).
 * Equivalente direto ao "public enum Prioridade" do projeto Spring Boot.
 *
 * Define o nível de urgência de um chamado e centraliza também as cores
 * visuais (badges) para manter o padrão consistente nas telas Blade.
 */

enum Prioridade: string
{
    case BAIXA = 'BAIXA';
    case MEDIA = 'MEDIA';
    case ALTA = 'ALTA';
    case URGENTE = 'URGENTE';

    /**
     * Retorna o texto formatado (com acentuação correta) para exibição na tela.
     * No banco salvamos 'MEDIA' (sem acento), mas o usuário lê 'Média'.
     */
    public function descricao(): string
    {
        return match ($this){
            self::BAIXA => 'Baixa',
            self::MEDIA => 'Media',
            self::ALTA => 'Alta',
            self::URGENTE => 'Urgente',
        };
    }   

    public function sigla(): string
    {
        return match ($this) {
            self::ALTA => 'A',
            self::MEDIA => 'M',
            self::BAIXA => 'B',
        };
    }
        /**
     * Retorna todos os valores em string ['BAIXA', 'MEDIA', 'ALTA', 'URGENTE'].
     * Usado nas Migrations do MySQL e na validação do formulário de abertura de chamado.
     */
        public static function valores(): array
        {
            return array_column(self::cases(), 'value');
        }
    

}

?>