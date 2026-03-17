<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusFormatsAssignment extends Model {
    protected $table = "status_formats_assignment";
    protected $primaryKey = "id";
    protected $fillable = ["id", "name"]; 

    public $timestamps = false;
}