<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GalleryAlbum extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [];
    }

    public function items(): HasMany
    {
        return $this->hasMany(GalleryItem::class)->orderBy('sort_order');
    }

    /** "collection · name" label for admin selects, e.g. "home · حفلات التخرج". */
    protected function adminLabel(): Attribute
    {
        return Attribute::get(fn () => $this->collection.' · '.$this->name);
    }
}
