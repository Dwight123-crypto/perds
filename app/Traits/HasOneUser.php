<?php 

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasOne;

trait HasOneUser {

    /**
     * this model has one user
     */

    public function user() : HasOne
    {
        return $this->hasOne(User::class);
    }

}