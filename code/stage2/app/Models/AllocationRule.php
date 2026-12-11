<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AllocationRule extends Model
{
    public $timestamps = false;
    public $incrementing = false;
    protected $fillable = ['id', 'destinations'];
    protected $casts = ['destinations' => 'array'];
}
