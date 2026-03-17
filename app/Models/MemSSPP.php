<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemSSPP extends Model {
    protected $table = "memsspp";
    protected $primaryKey = "id_student";
    protected $fillable = ["id_student", "position", "professor", "of_assignment_status", "send_assignment_date", "vote_date"]; 

    public $timestamps = false;
}