<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Students extends Model {
    protected $table = "students";
    protected $primaryKey = "id";
    protected $fillable = ["id", "name", "degree", "accuracy", "tel", "email"]; 

    public $timestamps = false;
}