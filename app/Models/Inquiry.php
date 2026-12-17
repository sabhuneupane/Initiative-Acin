<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['name', 'organization', 'email', 'phone', 'country', 'subject', 'service', 'message', 'reference_number', 'status'];
}
