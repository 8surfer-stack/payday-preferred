<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransferBatch extends Model
{
    public $timestamps = false;
    protected $fillable = ['total_cents', 'entries'];
    protected $casts = ['income_id' => 'integer', 'total_cents' => 'integer', 'entries' => 'array'];

    public function income(): BelongsTo
    {
        return $this->belongsTo(Income::class);
    }
}
