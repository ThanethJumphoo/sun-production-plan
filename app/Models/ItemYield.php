<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemYield extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function parentItem()
    {
        return $this->belongsTo(Item::class, 'parent_item_id');
    }

    public function childItem()
    {
        return $this->belongsTo(Item::class, 'child_item_id');
    }

    public function process()
    {
        return $this->belongsTo(Process::class, 'process_id');
    }
}
