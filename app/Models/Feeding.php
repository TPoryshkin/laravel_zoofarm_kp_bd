<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feeding extends Model
{
    protected $table = 'feeding';
    public $timestamps = false;
    protected $fillable = ['room_id','feed_id','employee_id','fed_at','qty'];

    protected $casts = ['fed_at' => 'datetime'];

    public function room() { return $this->belongsTo(Room::class); }
    public function feed() { return $this->belongsTo(Feed::class); }
    public function employee() { return $this->belongsTo(Employee::class); }
}
