<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'text', 'points', 'note', 'message', 'proof_text', 'proof_link', 'extra', 'position'])]
class Service extends Model
{
    use HasSlug;

    protected function casts(): array
    {
        return ['points' => 'array', 'extra' => 'boolean'];
    }

    // One service has many prices.
    public function prices(): HasMany
    {
        return $this->hasMany(Price::class)->orderBy('position')->orderBy('id');
    }

    // The lowest price of this service, or a short line when it has none.
    public function priceLabel(): string
    {
        return $this->prices->sortBy('amount')->first()?->label() ?? 'Priced for your business';
    }

    public static function lowestPrice(string $slug): string
    {
        return static::firstWhere('slug', $slug)?->priceLabel() ?? 'Priced for your business';
    }

    // All services with their prices, in the order you chose.
    public static function inOrder()
    {
        return static::with('prices')->orderBy('position')->orderBy('id')->get();
    }
}
