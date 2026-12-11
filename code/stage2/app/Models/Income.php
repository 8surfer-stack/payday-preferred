<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Income extends Model
{
    public $timestamps = false;
    protected $fillable = ['amount_cents', 'description'];
    protected $casts = ['amount_cents' => 'integer'];

    public function transferBatch(): HasOne
    {
        return $this->hasOne(TransferBatch::class);
    }
}
