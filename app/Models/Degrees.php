<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Degrees extends Model {
    protected $table = "degrees";
    protected $primaryKey = "id";
    protected $fillable = ["id", "name"]; 

    public $timestamps = false;
}