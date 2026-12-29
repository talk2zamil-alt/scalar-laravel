<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

// Makes the link name from the title: "Online stores" becomes "online-stores".
// It is made once, so old links keep working when the title changes.
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if ($model->slug) {
                return;
            }

            $base = Str::limit(Str::slug($model->title), 80, '') ?: 'item';
            $slug = $base;

            for ($number = 2; static::where('slug', $slug)->exists(); $number++) {
                $slug = "$base-$number";
            }

            $model->slug = $slug;
        });
    }
}
