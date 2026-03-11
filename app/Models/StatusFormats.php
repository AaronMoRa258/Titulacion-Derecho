<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusFormats extends Model {
    protected $table = "status_formats";
    protected $primaryKey = "id";
    protected $fillable = ["id", "name"]; 

    public $timestamps = false;
}