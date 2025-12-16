<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'user_id',
        'nom',
        'telephone',
        'email',
    ];

    // Relation : un contact appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}