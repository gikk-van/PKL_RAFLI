<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = ['unsur_id', 'isi'];

    public function unsur()
    {
        return $this->belongsTo(Unsur::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
