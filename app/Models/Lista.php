<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lista extends Model
{
    use HasFactory;
     protected $fillable = ['name', 'skill' , 'bio', 'local_id'];

     
    /** @use HasFactory<\Database\Factories\ListaFactory> */
    

    public function local(){

        return $this->belongsTo(Local::class);
    }

    //lista->Local->name
}
