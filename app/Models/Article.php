<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
class Article extends Model
{
    /** @use HasFactory<\Database\Factories\ArticleFactory> */

    use HasFactory;
    protected $fillable = [
        'title',
        'content',
        'image',
        'image_path',
        'video_path',
        'image_thumbnail',
        'video_thumbnail',
        'media_metadata',
        'count_views',
        'section_id',
    ];

    protected $casts = [
        'media_metadata' => 'array',
        'count_views' => 'integer',
    ];

    public function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->image_path ? asset("storage/{$this->image_path}") : null
        );
    }

    public function videoUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->video_path ? asset("storage/{$this->video_path}") : null
        );
    }
    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($article) {
            if ($article->media_path) {
                Storage::disk('news_media')->delete($article->media_path);
            }
            if ($article->thumbnail_path) {
                Storage::disk('news_media')->delete($article->thumbnail_path);
            }
        });
    }
}
