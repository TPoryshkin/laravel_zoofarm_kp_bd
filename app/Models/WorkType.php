<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkType extends Model
{
    protected $table = 'work_type';
    public $timestamps = false;
    protected $fillable = ['name','description','duration_min'];
}
