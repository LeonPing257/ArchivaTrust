<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Determine whether the user can view any model.
     */
    public function viewAny(User $user): bool
    {
        return true; // Tous les utilisateurs authentifiés peuvent voir la liste
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Document $document): bool
    {
        // Admin peut voir tous les documents
        if ($user->isAdmin()) {
            return true;
        }

        // Les contributeurs et lecteurs peuvent voir les documents publiés
        if ($document->published_at !== null && !$document->is_archived) {
            return true;
        }

        // Le propriétaire du document peut le voir même s'il n'est pas publié
        if ($user->id === $document->user_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Seuls les contributeurs et admin peuvent créer
        return $user->isContributor() || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Document $document): bool
    {
        // Admin peut modifier tous les documents
        if ($user->isAdmin()) {
            return true;
        }

        // Le propriétaire peut modifier son propre document
        if ($user->id === $document->user_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Document $document): bool
    {
        // Admin peut supprimer tous les documents
        if ($user->isAdmin()) {
            return true;
        }

        // Le propriétaire peut supprimer son propre document
        if ($user->id === $document->user_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Document $document): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Document $document): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can download the model.
     */
    public function download(User $user, Document $document): bool
    {
        return $this->view($user, $document);
    }

    /**
     * Determine whether the user can archive the model.
     */
    public function archive(User $user, Document $document): bool
    {
        return $this->update($user, $document);
    }

    /**
     * Determine whether the user can change tags on the model.
     */
    public function manageTags(User $user, Document $document): bool
    {
        return $this->update($user, $document);
    }
}
