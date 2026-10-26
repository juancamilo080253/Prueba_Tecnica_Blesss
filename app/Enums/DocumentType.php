<?php

namespace App\Enums;

enum DocumentType : string
{
    case CC = 'CC';
    case CE = 'CE';
    case NIT = 'NIT';
    case PASSPORT = 'PAS';

    // Función auxiliar opcional para mostrar nombres limpios/bonitos en la vista
    public function label(): string
    {
        return match($this) {
            self::CC => 'CC - Cédula de Ciudadanía',
            self::CE => 'CE - Cédula de Extranjería',
            self::NIT => 'NIT - Número de Identificación Tributaria',
            self::PASSPORT => 'PAS - Pasaporte',
        };
    }


}
    
