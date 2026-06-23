<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightsBooking extends Model
{
   protected $table = 'flights_bookings';

    protected $fillable = [
        'booking_ref_no',
        'module_type',
        'flight_type',
        'booking_date',
        'booking_status',
        'pnr',
        'booking_additional_notes',
        'price_original',
        'price_markup',
        'agent_markup_price',
        'agent_net_profit',
        'agent_markup_percent',
        'checkin',
        'checkout',
        'booking_nights',
        'adults',
        'childs',
        'infants',
        'currency_original',
        'currency_markup',
        'payment_date',
        'cancellation_request',
        'cancellation_status',
        'booking_data',
        'routes',
        'guest',
        'user_data',
        'payment_status',
        'supplier',
        'transaction_id',
        'user_id',
        'nationality',
        'payment_gateway',
    ];

    protected $casts = [
        'booking_date' => 'datetime',
        'payment_date' => 'datetime',

        'booking_data' => 'array',
        'routes' => 'array',
        'guest' => 'array',
        'user_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function passengers()
    {
        return $this->hasMany(Passenger::class,'ticket_id');
    }

    // public function flight()
    // {
    //     return $this->belongsTo(Flight::class);
    // }
}