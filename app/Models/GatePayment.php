<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GatePayment extends Model {
    protected $fillable = [
        'user_id', 'withdrawal_id', 'gate_id',
        'amount_usd', 'proof_image', 'status',
        'approved_at', 'authorization_code', 'admin_note',
    ];
    protected $casts = [
        'amount_usd'  => 'decimal:8',
        'approved_at' => 'datetime',
    ];

    public function user()       { return $this->belongsTo(User::class); }
    public function withdrawal() { return $this->belongsTo(Withdrawal::class); }
    public function gate()       { return $this->belongsTo(WithdrawalGate::class, 'gate_id'); }

    /** Generate a formatted authorization code like  BW-A3F9-XK72 */
    public static function generateCode(): string
    {
        $siteName = setting('site_name', 'BW');
        $prefix   = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $siteName), 0, 2)) ?: 'BW';
        return $prefix . '-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4));
    }
}
