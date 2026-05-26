<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Import Attribute Fillable dari core Eloquent
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'title', 'message', 'is_read'])]
class Notification extends Model
{
    use HasFactory;

    // Relasi balik ke User (Opsional, tapi berguna)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}