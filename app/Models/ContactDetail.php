<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactDetail extends Model
{
    use HasFactory;

    protected $fillable = ['contact_general_id', 'extra'];

    function general() {
        return $this->belongsTo(ContactGeneral::class, 'contact_genral_id');
    }
}
