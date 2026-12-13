<?php

namespace App\Models\Concerns;

use App\Support\ImageStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

/**
 * Deletes stored image files when they are replaced or when the record is deleted.
 * Models list their file columns in imageFields().
 *
 * Used only on Eloquent models; the tags below tell the editor which Model methods it relies on.
 *
 * @mixin Model
 *
 * @method static void updated(\Closure|string $callback)
 * @method static void deleted(\Closure|string $callback)
 * @method mixed getOriginal(string|null $key = null, mixed $default = null)
 * @method bool wasChanged(array<int, string>|string|null $attributes = null)
 */
trait HasImageFiles
{
    /** @return array<int, string> */
    abstract public function imageFields(): array;

    public static function bootHasImageFiles(): void
    {
        static::updated(function (self $model) {
            foreach ($model->imageFields() as $field) {
                $old = $model->getOriginal($field);
                if ($model->wasChanged($field) && $old && $old !== $model->{$field}) {
                    ImageStore::delete($old);
                }
            }
        });

        static::deleted(function (self $model) {
            foreach ($model->imageFields() as $field) {
                ImageStore::delete($model->{$field});
            }
        });
    }

    protected function publicUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk(ImageStore::DISK);

        return $disk->url($path);
    }
}
