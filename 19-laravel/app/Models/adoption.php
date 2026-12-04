<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id',
            'pet_id'])]
class adoption extends Model
{
    // relationship: one adoption belongs to user
    public function user() {
        return $this->belongsTo(User::class);
    }

    // relationship: one adoption belongs to pet
    public function pet() {
        return $this->belongsTo(Pet::class);
    }
}
