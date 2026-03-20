<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'document_id',
        'action',
        'ip_address',
        'user_agent',
        'accessed_at',
    ];

    protected $casts = [
        'accessed_at' => 'datetime',
    ];

    /**
     * Relation: un log appartient à un utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation: un log appartient à un document
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Obtenir les actions les plus récentes pour un utilisateur
     */
    public static function getRecentForUser(int $userId, int $limit = 20)
    {
        return self::where('user_id', $userId)
                   ->orderBy('accessed_at', 'desc')
                   ->limit($limit)
                   ->get();
    }

    /**
     * Obtenir les actions les plus récentes pour un document
     */
    public static function getRecentForDocument(int $documentId, int $limit = 20)
    {
        return self::where('document_id', $documentId)
                   ->orderBy('accessed_at', 'desc')
                   ->limit($limit)
                   ->get();
    }

    /**
     * Obtenir toutes les downloads d'un document
     */
    public static function getDownloadsForDocument(int $documentId)
    {
        return self::where('document_id', $documentId)
                   ->where('action', 'download')
                   ->get();
    }
}
