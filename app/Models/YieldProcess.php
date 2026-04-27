<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YieldProcess extends Model
{
    use HasFactory;

    protected $fillable = ['yield_part_id', 'process_number'];

    public function part()
    {
        return $this->belongsTo(YieldPart::class, 'yield_part_id');
    }

    public function items()
    {
        return $this->hasMany(YieldItem::class);
    }
}
