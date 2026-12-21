<?php

// Define o namespace (equivalente ao "package com.uberdesk.helpdesk;" no Java).
// O Laravel usa o padrão PSR-4: "App\" aponta automaticamente para a pasta "app/".

namespace App\Enums;

/**
 * Enum Perfil (PHP 8.1+ Backed Enum).
 * Equivalente direto ao "public enum Perfil" do Spring Boot.
 *
 * O ": string" após o nome significa que cada opção tem um valor textual fixo
 * que será salvo exatamente assim na coluna do MySQL (como @Enumerated(EnumType.STRING) no JPA).
 */
enum Perfil: string
{
    case ADMIN = 'ADMIN';
    case TECNICO = 'TECNICO';
    case CLIENTE = 'CLIENTE';

 /**
     * Retorna um rótulo amigável para exibir nas telas Blade (ex: navbar e listagens),
     * sem alterar o valor técnico salvo no banco de dados.
     */
    
    public function descricao(): string
    {
        // "match" é o switch moderno do PHP 8 (mais seguro e sem precisar de break)
        return match($this) {
            self::ADMIN => 'Administrador',
            self::TECNICO => 'Técnico',
            self::CLIENTE => 'Cliente',
        };
    }
    /**
     * Retorna a lista de todos os valores em string ['ADMIN', 'TECNICO', 'CLIENTE'].
     * Muito útil para validações de formulário e criação de colunas no banco (Migrations).
     */

    public static function valores(): array
    {
        return array_column(self::cases(),'value');
    }
    }
?>
