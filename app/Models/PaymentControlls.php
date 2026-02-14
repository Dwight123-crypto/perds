<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentControlls extends Model
{
    use HasFactory;

    public const PENDING = 0;
    public const SUCCESS = 1;

    public const READING = 2;

    protected $table = 'payment_controlls';

    protected $fillable = [
        'user_id',
        'barber_id',
        'service_id',
        'schedule_id',
        'checkout_id',
        'status'
    ];
}
