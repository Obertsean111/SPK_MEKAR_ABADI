<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Calculation extends Model {
    protected $fillable=['period_start','period_end','criteria_snapshot','results_snapshot'];
    protected $casts=['period_start'=>'date','period_end'=>'date','criteria_snapshot'=>'array','results_snapshot'=>'array'];
}
