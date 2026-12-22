<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScrapedArticle extends Model
{
    protected $table = 'scraped_articles';

    protected $fillable = [
        // Informasi sumber
        'source_name',
        'source_type',
        'platform',
        'author_name',

        // Informasi konten
        'content_type',
        'title',
        'excerpt',
        'raw_content',

        // Identitas konten
        'url',
        'url_hash',
        'external_id',

        // Informasi wilayah dan interaksi
        'matched_region',
        'engagement_count',

        // Waktu
        'published_at',
        'fetched_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'fetched_at' => 'datetime',
        'engagement_count' => 'integer',
    ];
}
