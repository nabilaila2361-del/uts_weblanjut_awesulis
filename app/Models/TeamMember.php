<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'nim', 'description', 'photo_path', 'is_master'])]
class TeamMember extends Model
{
    public function getInitialsAttribute(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        if (str_starts_with($this->photo_path, 'team-members/')) {
            return Storage::disk('public')->exists($this->photo_path)
                ? Storage::disk('public')->url($this->photo_path)
                : null;
        }

        return file_exists(public_path($this->photo_path))
            ? asset($this->photo_path)
            : null;
    }
}
