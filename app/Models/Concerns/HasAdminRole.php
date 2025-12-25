<?php

namespace App\Models\Concerns;

trait HasAdminRole
{
    public function isAdmin(): bool
    {
        // Ваша логика проверки
        return $this->role === 'admin' || $this->is_admin === true;
    }
}