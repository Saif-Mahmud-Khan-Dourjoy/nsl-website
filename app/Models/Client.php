<?php

namespace App\Models;

use App\Models\Concerns\HasImageFiles;
use App\Models\Concerns\Sortable;
use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'logo', 'website_url', 'is_active', 'sort_order'])]
class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
    use HasFactory, HasImageFiles, Sortable;

    public function imageFields(): array
    {
        return ['logo'];
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->publicUrl($this->logo));
    }
}
