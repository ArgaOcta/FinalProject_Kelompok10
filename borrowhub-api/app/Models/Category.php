<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
    ];

    public function items()
    {
        return $this->hasMany(Item::class, 'category_id');
    }

    public function facilities()
    {
        return $this->hasMany(Facility::class, 'category_id');
    }
}
