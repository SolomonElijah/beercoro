<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WithdrawalGate extends Model {
    protected $fillable = [
        'gate_type', 'label', 'amount_usd',
        'is_active', 'description', 'instructions',
        'sort_order', 'requires_code',
    ];
    protected $casts = [
        'amount_usd'   => 'decimal:8',
        'is_active'    => 'boolean',
        'requires_code'=> 'boolean',
    ];

    public function gatePayments() { return $this->hasMany(GatePayment::class, 'gate_id'); }
    public static function activeGates() { return static::where('is_active', true)->orderBy('sort_order')->get(); }
}
