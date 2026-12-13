<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

/**
 * Shared by the four home-page content models: an is_active flag and a manual sort_order.
 * New records go to the end of the list unless a sort_order is given.
 *
 * Used only on Eloquent models; the tags below tell the editor which Model members it relies on.
 *
 * @property int $sort_order
 * @property bool $is_active
 *
 * @method static void creating(\Closure|string $callback)
 * @method static Builder query()
 * @method $this mergeCasts(array<string, string> $casts)
 */
trait Sortable
{
    public static function bootSortable(): void
    {
        static::creating(function (self $model) {
            if (! $model->sort_order) {
                $model->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });
    }

    public function initializeSortable(): void
    {
        $this->mergeCasts(['is_active' => 'boolean', 'sort_order' => 'integer']);
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }
}
