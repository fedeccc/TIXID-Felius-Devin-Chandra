<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['movie_id', 'cinema_id', 'hours', 'price'];

    //Memanggil relasi cinema, schedule memipunyai FK cinema
    //Karena one (cinema) to many (schedule) : nama tunggal
    public function cinema()
    {
        //untuk table yg memegang FK, menggunakan belongsTo
        return $this->belongsTo(Cinema::class);
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }  

    //casts: memastikan tipe data. agar json jadi array

    protected function casts(): array
    {
        return[
            'hours' => 'array'
        ];
    }
}