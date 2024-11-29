<?php 

namespace App\Traits;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasManyBooking {

    /**
     * this model has many bookings
     */

    public function bookings() : HasMany
    {
        return $this->hasMany(Booking::class);
    }

}