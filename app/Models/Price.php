<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'amount', 'is_from', 'text', 'position'])]
class Price extends Model
{
    protected function casts(): array
    {
        return ['amount' => 'integer', 'is_from' => 'boolean'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    // 150000 becomes "From ₦150,000".
    public function label(): string
    {
        return ($this->is_from ? 'From ' : '').'₦'.number_format($this->amount);
    }
}
