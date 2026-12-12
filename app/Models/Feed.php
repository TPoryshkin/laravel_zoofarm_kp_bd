<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feed extends Model
{
    protected $table = 'feed';
    public $timestamps = false;
    protected $fillable = ['name','feed_type','unit','price','min_stock'];

    public const TYPES = ["м'ясний", 'рибний', 'зерновий', 'комбікорм', 'овочевий', 'грубий', 'молочний', 'вітамінний'];
    public const UNITS = ['кг', 'л', 'шт'];

    public function receipts() { return $this->hasMany(FeedReceipt::class); }
    public function feedings() { return $this->hasMany(Feeding::class); }
}
