<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PageSection extends Model
{
    use HasFactory;

    protected $table = 'page_sections';

    protected $fillable = [
        'page_slug',
        'section_key',
        'badge',
        'title',
        'subtitle',
        'content',
        'image_path',
        'button_text',
        'button_url',
        'metadata',
        'order',
        'is_active',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get a specific section for a page.
     */
    public static function getSection(string $pageSlug, string $sectionKey): ?self
    {
        return static::where('page_slug', $pageSlug)
            ->where('section_key', $sectionKey)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get all active sections for a page keyed by section_key.
     */
    public static function getForPage(string $pageSlug): array
    {
        return static::where('page_slug', $pageSlug)
            ->where('is_active', true)
            ->orderBy('order')
            ->get()
            ->keyBy('section_key')
            ->all();
    }
}
