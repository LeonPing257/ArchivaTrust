<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    /**
     * Relation: une seule role peut avoir plusieurs utilisateurs
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'role_user');
    }

    /**
     * Vérifier si cette rolle est un administrateur
     */
    public function isAdmin(): bool
    {
        return $this->slug === 'administrateur';
    }

    /**
     * Vérifier si cette rolle est un contributeur
     */
    public function isContributor(): bool
    {
        return $this->slug === 'contributeur';
    }

    /**
     * Vérifier si cette rolle est un lecteur
     */
    public function isReader(): bool
    {
        return $this->slug === 'lecteur';
    }
}
