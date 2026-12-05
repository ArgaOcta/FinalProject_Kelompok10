<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_code',
        'name',
        'category_id',
        'capacity',
        'location',
        'status',
    ];

    protected $casts = [
        'capacity' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function bookings()
    {
        return $this->hasMany(FacilityBooking::class, 'facility_id');
    }
}
