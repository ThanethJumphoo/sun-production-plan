<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YieldItem extends Model
{
    use HasFactory;

    protected $fillable = ['yield_process_id', 'name', 'yield_percent', 'type'];

    public function process()
    {
        return $this->belongsTo(YieldProcess::class, 'yield_process_id');
    }
}
