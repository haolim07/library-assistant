<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class KnowledgeEntry extends Model
{
    use HasFactory;

    protected $table = 'knowledge_entries';

    protected $fillable = [
        'title',
        'category',
        'content',
        'keywords',
        'source_type',
        'source_name',
        'source_url',
        'document_id',
        'status',
        'created_by',
        'updated_by',
        'last_reviewed_at',
        'next_review_date',
    ];

    protected $casts = [
        'last_reviewed_at' => 'datetime',
        'next_review_date' => 'date',
    ];

    // Related uploaded document
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    // Administrator who created the knowledge
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Administrator who last updated the knowledge
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Get published knowledge entries
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    // Get draft knowledge entries
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }
}

