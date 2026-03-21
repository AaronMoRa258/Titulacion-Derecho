<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professors extends Model {
    protected $table = "professors";
    protected $primaryKey = "id";
    protected $fillable = ["id", "name", "email"]; 

    public $timestamps = false;
}