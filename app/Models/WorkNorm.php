<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkNorm extends Model
{
    protected $table = 'work_norm';
    public $timestamps = false;
    protected $fillable = ['taxon_id','work_type_id','period_days'];

    public $incrementing = false;
    protected $primaryKey = null;

    public function taxon() { return $this->belongsTo(Taxon::class); }
    public function workType() { return $this->belongsTo(WorkType::class); }
}
