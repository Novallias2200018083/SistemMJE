<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'location',
        'start_time',
        'end_time',
        'day',
    ];

    /**
     * Tipe data asli dari atribut harus di-cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'day' => 'integer',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];
}