<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YieldPart extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'yield_percent'];

    public function processes()
    {
        return $this->hasMany(YieldProcess::class);
    }
}
