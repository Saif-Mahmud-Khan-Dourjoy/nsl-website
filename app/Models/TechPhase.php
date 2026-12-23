<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use Database\Factories\TechPhaseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A numbered card under the tech rows ("01 Discover & strategy"): its tools and what it produces.
 * The number on the site comes from the card's position, so reordering renumbers them.
 */
#[Fillable(['title', 'produces', 'is_active', 'sort_order'])]
class TechPhase extends Model
{
    /** @use HasFactory<TechPhaseFactory> */
    use HasFactory, Sortable;

    protected function casts(): array
    {
        return ['produces' => 'array'];
    }

    /** Tools on the card, in the technologies' own order. */
    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class)->orderBy('technologies.sort_order')->orderBy('technologies.id');
    }
}
