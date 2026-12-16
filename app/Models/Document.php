<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;

    protected $table = 'documents';

    protected $fillable = [
        'original_name',
        'file_path',
        'file_type',
        'mime_type',
        'file_size',
        'extracted_text',
        'processing_status',
        'error_message',
        'uploaded_by',
        'processed_at',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'processed_at' => 'datetime',
    ];

    // Administrator who uploaded the document
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Knowledge entries associated with this document
    public function knowledgeEntries(): HasMany
    {
        return $this->hasMany(KnowledgeEntry::class, 'document_id');
    }
}


