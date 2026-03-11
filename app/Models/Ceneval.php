<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ceneval extends Model {
    protected $table = "ceneval";
    protected $primaryKey = "id_student";
    protected $fillable = ["id_student", "folio", "application_date", "curp"]; 

    public $timestamps = false;
}