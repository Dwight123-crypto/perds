<?php 

namespace App\Traits;

use App\Models\Barangay;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToBarangay {

    /**
     * this model belongs to barangay
     */

    public function barangay() : BelongsTo
    {
        return $this->belongsTo(Barangay::class);
    }

}