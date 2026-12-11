<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


// ...
class Attendee extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $hidden = [
        'ticket_pin',
    ];

    protected $casts = [
        'age' => 'integer',
    ];

    /**
     * Get the attendance records for the attendee.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the lottery wins for the attendee.
     */
    public function lotteryWinners()
    {
        return $this->hasMany(LotteryWinner::class);
    }
}