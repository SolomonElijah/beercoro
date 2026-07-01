<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Withdrawal extends Model {
    protected $fillable = ['reference','user_id','wallet_type','amount_usd','crypto_symbol','crypto_address','status','gates_cleared','gates_required','admin_note','approved_at','paid_at','approved_by'];
    protected $casts = ['amount_usd'=>'decimal:8','gates_cleared'=>'array','gates_required'=>'array','approved_at'=>'datetime','paid_at'=>'datetime'];
    protected static function boot(): void {
        parent::boot();
        static::creating(function($m){ if(!$m->reference) $m->reference='WD-'.strtoupper(Str::random(10)); });
    }
    public function user() { return $this->belongsTo(User::class); }
    public function gatePayments() { return $this->hasMany(GatePayment::class); }
    public function hasAllGatesCleared(): bool {
        $required = $this->gates_required ?? [];
        $cleared = $this->gates_cleared ?? [];
        return empty(array_diff($required,$cleared));
    }
    public function pendingGates(): array {
        return array_values(array_diff($this->gates_required??[],$this->gates_cleared??[]));
    }
}
