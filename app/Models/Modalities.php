<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modalities extends Model {
    protected $table = "modalities";
    protected $primaryKey = "id";
    protected $fillable = ["id", "name"]; 

    public $timestamps = false;
}