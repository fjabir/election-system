<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nomination extends Model
{
    protected $fillable = ['user_id', 'pdf_path','cv_path', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
