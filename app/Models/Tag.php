<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
use App\Models\Document;

class Tag extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    /**
     * Générer automatiquement le slug
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    /**
     * Relation: un tag peut être associé à plusieurs documents
     */
    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'document_tag')
                    ->select('documents.id', 'documents.title', 'documents.description', 'documents.file_path', 'documents.file_name', 'documents.file_type', 'documents.file_size', 'documents.category_id', 'documents.user_id', 'documents.is_archived', 'documents.published_at', 'documents.created_at', 'documents.updated_at', 'documents.deleted_at');
    }

    /**
     * Obtenir les tags les plus utilisés
     */
    public static function mostUsed($limit = 10)
    {
        return self::orderBy('usage_count', 'desc')->limit($limit)->get();
    }

    /**
     * Incrémenter le compteur d'utilisation
     */
    public function incrementUsage()
    {
        $this->increment('usage_count');
    }

    /**
     * Décrémenter le compteur d'utilisation
     */
    public function decrementUsage()
    {
        if ($this->usage_count > 0) {
            $this->decrement('usage_count');
        }
    }
}
