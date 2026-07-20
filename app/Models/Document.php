<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'metadata',
        'is_published',
        'date_create'
    ];

    protected $casts = [
        'metadata' => 'string',
        'is_published' => 'boolean',
        'date_create' => 'datetime'
    ];

    public function saveContent(string $content): bool
    {
        $path = 'documents/' . $this->slug . '.md';
        return Storage::disk('public')->put($path, $content);
    }

    public function getContent(): ?string
    {
        $path = 'documents/' . $this->slug . '.md';
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->get($path);
        }
        return null;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($document) {
            if (empty($document->slug)) {
                $document->slug = Str::slug($document->title);
            }
        });
    }
}
