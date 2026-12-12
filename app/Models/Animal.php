<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    protected $table = 'animal';
    public $timestamps = false;
    protected $fillable = ['name','taxon_id','room_id','mother_id','sex','birth_date','arrival_date','weight','color','status','notes'];

    public const STATUSES = ['утримується', 'продано', 'вибула'];
    protected $casts = ['birth_date' => 'date', 'arrival_date' => 'date'];

    public function taxon() { return $this->belongsTo(Taxon::class); }
    public function room() { return $this->belongsTo(Room::class); }
    public function mother() { return $this->belongsTo(Animal::class, 'mother_id'); }
    public function workLogs() { return $this->hasMany(WorkLog::class)->orderByDesc('performed_at'); }
}
