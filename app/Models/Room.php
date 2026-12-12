<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'room';
    public $timestamps = false;
    protected $fillable = ['name','room_type','area','capacity','description'];

    public const TYPES = ['шед', 'вольєр', 'клітковий блок', 'карантин', 'ізолятор'];

    public function animals() { return $this->hasMany(Animal::class); }
}
