<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactCompany extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'surname', 'contact_general_id', 'choices', 'extra', 'email'];

    function general() {
        return $this->belongsTo(ContactGeneral::class, 'contact_genral_id');
    }
}
