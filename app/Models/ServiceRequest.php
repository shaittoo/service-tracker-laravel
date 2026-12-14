<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    // The only statuses a request can have. Used by validation and the dropdowns.
    public const STATUSES = ['new', 'scheduled', 'completed', 'cancelled'];

    // Columns that can be filled with create() or update().
    // Anything not listed here (like id) is ignored, which blocks mass assignment attacks.
    protected $fillable = ['customer_name', 'appliance', 'issue', 'status'];
}
