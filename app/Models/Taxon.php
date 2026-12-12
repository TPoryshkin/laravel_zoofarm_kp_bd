<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Taxon extends Model
{
    protected $table = 'taxon';
    public $timestamps = false;
    protected $fillable = ['parent_id','name','latin_name','taxon_rank','description'];

    public const RANKS = ['клас', 'ряд', 'родина', 'рід', 'вид'];

    public function parent() { return $this->belongsTo(Taxon::class, 'parent_id'); }
    public function children() { return $this->hasMany(Taxon::class, 'parent_id')->orderBy('name'); }
    public function animals() { return $this->hasMany(Animal::class); }
    public function feedNorms() { return $this->hasMany(FeedNorm::class); }
    public function workNorms() { return $this->hasMany(WorkNorm::class); }

    /** Повний шлях у класифікаторі (через збережену функцію БД). */
    public function getPathAttribute(): string
    {
        return \DB::selectOne('SELECT fn_taxon_path(?) AS p', [$this->id])->p;
    }
}
