<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkLog extends Model
{
    protected $table = 'work_log';
    public $timestamps = false;
    protected $fillable = ['animal_id','work_type_id','employee_id','performed_at','notes'];

    protected $casts = ['performed_at' => 'datetime'];

    public function animal() { return $this->belongsTo(Animal::class); }
    public function workType() { return $this->belongsTo(WorkType::class); }
    public function employee() { return $this->belongsTo(Employee::class); }
}
