<?php

namespace App\Support;

use App\Models\Client;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Technology;
use App\Models\TechPhase;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * The content types managed in the admin panel.
 * Keys are the URL segments used by the resource routes.
 */
class AdminResources
{
    public const TYPES = [
        'products' => ['model' => Product::class, 'label' => 'Products', 'singular' => 'Product', 'icon' => 'box', 'title' => 'name'],
        'clients' => ['model' => Client::class, 'label' => 'Clients', 'singular' => 'Client', 'icon' => 'building', 'title' => 'name'],
        'testimonials' => ['model' => Testimonial::class, 'label' => 'Testimonials', 'singular' => 'Testimonial', 'icon' => 'quote', 'title' => 'person_name'],
        'faqs' => ['model' => Faq::class, 'label' => 'FAQs', 'singular' => 'FAQ', 'icon' => 'help', 'title' => 'question'],
        'technologies' => ['model' => Technology::class, 'label' => 'Technologies', 'singular' => 'Technology', 'icon' => 'code', 'title' => 'name'],
        'tech-phases' => ['model' => TechPhase::class, 'label' => 'Phase cards', 'singular' => 'Phase card', 'icon' => 'layers', 'title' => 'title'],
    ];

    /** @return array{model: class-string<Model>, label: string, singular: string, icon: string, title: string} */
    public static function get(string $type): array
    {
        return self::TYPES[$type] ?? throw new NotFoundHttpException;
    }

    public static function find(string $type, int $id): Model
    {
        return self::get($type)['model']::findOrFail($id);
    }

    public static function titleOf(string $type, Model $model): string
    {
        return (string) $model->{self::get($type)['title']};
    }

    /**
     * Swap a record with its neighbour in the full ordered list.
     * Renumbers the list first so gaps and duplicate sort_order values never block a move.
     */
    public static function move(string $type, Model $model, string $direction): bool
    {
        $class = self::get($type)['model'];

        return DB::transaction(function () use ($class, $model, $direction) {
            $ids = $class::query()->ordered()->lockForUpdate()->pluck('id')->all();
            $index = array_search($model->getKey(), $ids, true);
            $target = $direction === 'up' ? $index - 1 : $index + 1;

            if ($index === false || ! isset($ids[$target])) {
                return false;
            }

            [$ids[$index], $ids[$target]] = [$ids[$target], $ids[$index]];

            foreach ($ids as $position => $id) {
                $class::whereKey($id)->update(['sort_order' => $position + 1]);
            }

            return true;
        });
    }
}
