<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// ...
class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tenant_name',
        'category',
        'phone_number',
        'target_day_1',
        'target_day_2',
        'target_day_3',
        'sales_input_method',
    ];

    protected $casts = [
        'target_day_1' => 'integer',
        'target_day_2' => 'integer',
        'target_day_3' => 'integer',
    ];

    /**
     * Get the user that owns the tenant profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the sales for the tenant.
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}