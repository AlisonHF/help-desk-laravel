<?php

namespace App\Enums;

enum UserPositions: string
{
    case Admin = 'admin';
    case Tecnico = 'tecnico';
    case Usuario = 'usuario';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Tecnico => 'Técnico',
            self::Usuario => 'Usuário',
        };
    }

    public static function technicianRoles(): array
    {
        return [self::Admin, self::Tecnico];
    }

    public function color(): string
    {
        return match ($this) {
            self::Usuario => 'badge-soft badge-neutral',
            self::Tecnico => 'badge-soft badge-accent',
            self::Admin => 'badge-soft badge-success',            
        };
    }
}
