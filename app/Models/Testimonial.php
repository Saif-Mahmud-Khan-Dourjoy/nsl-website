<?php

namespace App\Models;

use App\Models\Concerns\HasImageFiles;
use App\Models\Concerns\Sortable;
use App\Support\VideoEmbed;
use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['company_label', 'quote', 'person_name', 'designation', 'company', 'location', 'photo', 'video_url', 'is_placeholder', 'is_active', 'sort_order'])]
class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory, HasImageFiles, Sortable;

    protected function casts(): array
    {
        return ['is_placeholder' => 'boolean'];
    }

    public function imageFields(): array
    {
        return ['photo'];
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->publicUrl($this->photo));
    }

    protected function videoEmbedUrl(): Attribute
    {
        return Attribute::get(fn () => VideoEmbed::url($this->video_url));
    }
}
