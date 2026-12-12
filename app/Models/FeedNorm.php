<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedNorm extends Model
{
    protected $table = 'feed_norm';
    public $timestamps = false;
    protected $fillable = ['taxon_id','feed_id','daily_qty'];

    public $incrementing = false;
    protected $primaryKey = null;

    public function taxon() { return $this->belongsTo(Taxon::class); }
    public function feed() { return $this->belongsTo(Feed::class); }
}
