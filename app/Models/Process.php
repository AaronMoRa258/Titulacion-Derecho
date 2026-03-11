<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Process extends Model {
    protected $table = "process";
    protected $primaryKey = "id_process";
    protected $fillable = ["id_process", "id_student", "start_date", "modality", "status", "num_oficio_dae", "num_oficio_library", "end_date"]; 

    public $timestamps = false;
}