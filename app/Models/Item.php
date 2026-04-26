<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Yields where this item is the parent (source)
    public function childYields()
    {
        return $this->hasMany(ItemYield::class, 'parent_item_id');
    }

    // Yields where this item is the child (result)
    public function parentYields()
    {
        return $this->hasMany(ItemYield::class, 'child_item_id');
    }
}
