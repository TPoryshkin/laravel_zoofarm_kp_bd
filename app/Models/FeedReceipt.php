<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedReceipt extends Model
{
    protected $table = 'feed_receipt';
    public $timestamps = false;
    protected $fillable = ['feed_id','supplier_id','receipt_date','qty','price'];

    protected $casts = ['receipt_date' => 'date'];

    public function feed() { return $this->belongsTo(Feed::class); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
}
