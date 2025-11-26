<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ContentBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'news_id',
        'type',
        'text',
        'image',
        'order',
    ];

    public function news(): BelongsTo
    {
        return $this->belongsTo(News::class);
    }

    public function setImageAttribute(UploadedFile|null $file): void
    {
        if ($file instanceof UploadedFile) {

            if (!empty($this->attributes['image']) && Storage::disk('public')->exists($this->attributes['image'])) {
                Storage::disk('public')->delete($this->attributes['image']);
            }

            $this->attributes['image'] =   $file->store('content_blocks', 'public');
        }
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
