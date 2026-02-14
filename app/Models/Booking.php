<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    public const PENDING = 0;
    public const APPROVED = 1;
    public const CANCELED = 2;

    public const PAID = 1;

    protected $fillable = [
        'user_id',
        'barber_id',
        'service_id',
        'schedule_id',
        'payment_method_id',
        'reference_no',
        'checkout_id',
        'payment_intent_id',
        'booking_id',
        'note',
        'is_online',
        'status',
        'is_paid',
        'remark',
    ];  

     // ============================== Relationship ==========================================

     public function user():BelongsTo
     {
         return $this->belongsTo(User::class);
     }
 
     public function service():BelongsTo
     {
         return $this->belongsTo(Service::class);
     }
 
     public function schedule():BelongsTo
     {
         return $this->belongsTo(Schedule::class);
     }

     public function barber():BelongsTo
     {
        return $this->belongsTo(Barber::class);
     }

     public function payment_method():BelongsTo
     {
         return $this->belongsTo(PaymentMethod::class);
     }
 
      // ============================== Accessor & Mutator ==========================================
 
      public function getPaymentReceiptAttribute()
      {
          return optional($this->getFirstMedia('payment_receipts'))->getUrl('card');
      }
 
      // ========================== Custom Methods ======================================================
         
     /**
      * media conversion
      */
     public function registerMediaCollections(): void
     {
         $this->addMediaConversion('card')
           ->width(600)
           ->keepOriginalImageFormat()
           ->nonQueued();
   }

}