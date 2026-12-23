<?php

namespace App\Models;

use App\Models\Concerns\HasImageFiles;
use App\Models\Concerns\Sortable;
use Database\Factories\TechnologyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A technology in the Tech stack section: an icon in one of the two scrolling rows
 * and/or a tool on the phase cards.
 */
#[Fillable(['name', 'icon', 'row', 'is_active', 'sort_order'])]
class Technology extends Model
{
    /** @use HasFactory<TechnologyFactory> */
    use HasFactory, HasImageFiles, Sortable;

    /** Scrolling rows on the home page; a technology with no row only appears on phase cards. */
    public const ROWS = [
        1 => 'Top row: languages & frameworks',
        2 => 'Bottom row: data, cloud & infrastructure',
    ];

    protected function casts(): array
    {
        return ['row' => 'integer'];
    }

    public function imageFields(): array
    {
        return ['icon'];
    }

    public function phases(): BelongsToMany
    {
        return $this->belongsToMany(TechPhase::class);
    }

    protected function iconUrl(): Attribute
    {
        return Attribute::get(fn () => $this->publicUrl($this->icon));
    }
}
