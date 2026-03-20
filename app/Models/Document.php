<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\AccessLog;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'category_id',
        'user_id',
        'is_archived',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_archived' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation: un document a une catégorie
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relation: un document a un auteur (user)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation: un document peut avoir plusieurs tags
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'document_tag')
                    ->select('tags.id', 'tags.name', 'tags.slug', 'tags.description', 'tags.usage_count', 'tags.created_at', 'tags.updated_at');
    }

    /**
     * Relation: un document peut avoir plusieurs logs d'accès
     */
    public function accessLogs(): HasMany
    {
        return $this->hasMany(AccessLog::class);
    }

    /**
     * Filtres de recherche avancée
     */
    public function scopeSearch(Builder $query, string $keyword): Builder
    {
        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('description', 'like', "%{$keyword}%");
        });
    }

    /**
     * Filtrer par catégorie
     */
    public function scopeByCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Filtrer par auteur
     */
    public function scopeByAuthor(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Filtrer par tag
     */
    public function scopeByTag(Builder $query, string $tagSlug): Builder
    {
        return $query->whereHas('tags', function (Builder $q) use ($tagSlug) {
            $q->where('slug', $tagSlug);
        });
    }

    /**
     * Filtrer par intervalle de dates
     */
    public function scopeBetweenDates(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('published_at', [$startDate, $endDate]);
    }

    /**
     * Filtrer par type de fichier
     */
    public function scopeByFileType(Builder $query, string $fileType): Builder
    {
        return $query->where('file_type', $fileType);
    }

    /**
     * Afficher uniquement les documents actifs
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_archived', false);
    }

    /**
     * Afficher uniquement les documents publiés
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at');
    }

    /**
     * Publier un document
     */
    public function publish()
    {
        $this->update(['published_at' => now()]);
    }

    /**
     * Archiver un document
     */
    public function archive()
    {
        $this->update(['is_archived' => true]);
    }

    /**
     * Dés-archiver un document
     */
    public function unarchive()
    {
        $this->update(['is_archived' => false]);
    }

    /**
     * Ajouter un tag
     */
    public function addTag(Tag $tag)
    {
        if (!$this->tags()->where('tag_id', $tag->id)->exists()) {
            $this->tags()->attach($tag->id);
            $tag->incrementUsage();
        }
    }

    /**
     * Retirer un tag
     */
    public function removeTag(Tag $tag)
    {
        if ($this->tags()->where('tag_id', $tag->id)->exists()) {
            $this->tags()->detach($tag->id);
            $tag->decrementUsage();
        }
    }

    /**
     * Synchroniser les tags
     */
    public function syncTags(array $tagIds)
    {
        // Récupérer les anciens tags pour décrémenter les compteurs
        $oldTags = $this->tags()->pluck('tags.id')->toArray();
        
        foreach ($oldTags as $oldTagId) {
            if (!in_array($oldTagId, $tagIds)) {
                Tag::find($oldTagId)?->decrementUsage();
            }
        }

        // Incrémenter pour les nouveaux tags
        foreach ($tagIds as $tagId) {
            if (!in_array($tagId, $oldTags)) {
                Tag::find($tagId)?->incrementUsage();
            }
        }

        $this->tags()->sync($tagIds);
    }

    /**
     * Enregistrer l'accès au document
     */
    public function logAccess(User $user, string $action = 'view', ?string $ipAddress = null, ?string $userAgent = null)
    {
        AccessLog::create([
            'user_id' => $user->id,
            'document_id' => $this->id,
            'action' => $action,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        // Incrémenter les compteurs
        if ($action === 'view') {
            $this->increment('view_count');
        } elseif ($action === 'download') {
            $this->increment('download_count');
        }
    }

    /**
     * Obtenir l'extension du fichier
     */
    public function getExtension(): string
    {
        return pathinfo($this->file_name, PATHINFO_EXTENSION);
    }

    /**
     * Obtenir le chemin complet du fichier
     */
    public function getFullPath(): string
    {
        return 'documents/' . $this->file_path;
    }

    /**
     * Vérifier si c'est un PDF
     */
    public function isPdf(): bool
    {
        return $this->file_type === 'pdf';
    }

    /**
     * Vérifier si c'est une image
     */
    public function isImage(): bool
    {
        return in_array($this->file_type, ['jpg', 'jpeg', 'png', 'gif']);
    }
}
