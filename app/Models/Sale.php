<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Sale extends Model {
    protected $fillable=['product_id','sale_date','quantity'];
    protected $casts=['sale_date'=>'date','quantity'=>'float'];
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
}
