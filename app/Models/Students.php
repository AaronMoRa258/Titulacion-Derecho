<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Students extends Model {
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $table = "students";
    protected $primaryKey = "id";
    protected $fillable = ["id", "name", "career", "average", "tel", "email"]; 

    public $timestamps = false;
}