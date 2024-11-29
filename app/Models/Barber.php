<?php

namespace App\Models;

use App\Traits\HasOneUser;
use App\Traits\BelongsToBarangay;
use App\Traits\HasManyBooking;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Barber extends Model implements HasMedia
{
    use 
    HasManyBooking,
    BelongsToBarangay,
    HasOneUser,
    HasFactory, InteractsWithMedia;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'sex',
        'birth_date',
        'address',
        'barangay_id',
        'contact',
        'bio',
    ];

    
    // ============================== Accessor & Mutator ==========================================

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // ============================== Accessor & Mutator ==========================================

 
    public function getAvatarAttribute()
    {
        return $this->getFirstMedia('avatar')->getUrl('card');
    }

    public function getNameAttribute($value)
    {
        return ucfirst($value);
    }

    // ========================== Custom Methods ======================================================

    //media convertion
    public function registerMediaCollections(): void
    {
        // $this
        // ->addMediaConversion('original')
        // ->width(512)
        // ->keepOriginalImageFormat()
        // ->nonQueued();

        $this
        ->addMediaConversion('card')
        ->width(650)
        ->nonQueued();
    
    }
}