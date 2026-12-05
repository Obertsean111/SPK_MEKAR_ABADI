<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    protected $table = 'criterias';
    protected $fillable = ['code','name','type','rank','weight'];
    protected $casts = ['rank'=>'integer','weight'=>'float'];
}
