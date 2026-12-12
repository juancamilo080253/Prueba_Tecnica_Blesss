<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Notificación rápida en esquina (no interrumpe)
    protected function toast(string $title, string $text = '', string $icon = 'info'): void
    {
        session()->flash('swal', [
            'position'          => 'top-end',
            'icon'              => $icon,
            'title'             => $title,
            'text'              => $text,
            'showConfirmButton' => false,
            'timer'             => 2000,
        ]);
    }

    // Modal centrado (bloquea pantalla hasta confirmar)
    protected function modal(string $title, string $text = '', string $icon = 'info', string $confirmText = 'Aceptar'): void
    {
        session()->flash('swal', [
            'position'          => 'center',
            'icon'              => $icon,
            'title'             => $title,
            'text'              => $text,
            'showConfirmButton' => true,
            'confirmButtonText' => $confirmText,
        ]);
    }
}
