<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Respondent extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'email', 'no_hp', 'umur', 'jenis_kelamin', 'pendidikan', 'pekerjaan', 'jenis_layanan', 'destination_id', 'saran_masukan'];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
