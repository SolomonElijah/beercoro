<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GateAuthorization extends Model
{
    protected $fillable = [
        'user_id', 'gate_id', 'withdrawal_id',
        'proof_image', 'status', 'authorization_code',
        'code_verified_at', 'admin_note', 'expires_at',
    ];

    protected $casts = [
        'code_verified_at' => 'datetime',
        'expires_at'       => 'datetime',
    ];

    public function user()       { return $this->belongsTo(User::class); }
    public function gate()       { return $this->belongsTo(WithdrawalGate::class, 'gate_id'); }
    public function withdrawal() { return $this->belongsTo(Withdrawal::class); }

    public function isApproved(): bool { return $this->status === 'approved'; }
    public function isCleared(): bool
    {
        if (!$this->isApproved()) return false;
        if ($this->gate && $this->gate->requires_code && !$this->code_verified_at) return false;
        return true;
    }

    public static function generateCode(): string
    {
        $siteName = setting('site_name', 'BW');
        $prefix   = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $siteName), 0, 2)) ?: 'BW';
        return $prefix . '-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4));
    }

    /** Get the authorization status of all active gates for a user */
    public static function statusForUser(int $userId): object
    {
        $gates = WithdrawalGate::activeGates();
        if ($gates->isEmpty()) {
            return (object)['all_cleared' => true, 'gates' => collect(), 'auths' => collect()];
        }

        $auths = static::where('user_id', $userId)
            ->whereIn('gate_id', $gates->pluck('id'))
            ->whereIn('status', ['pending', 'approved'])
            ->whereNull('withdrawal_id') // not yet consumed
            ->get()
            ->keyBy('gate_id');

        $allCleared = $gates->every(fn($gate) => isset($auths[$gate->id]) && $auths[$gate->id]->isCleared());

        return (object)[
            'all_cleared' => $allCleared,
            'gates'       => $gates,
            'auths'       => $auths,
        ];
    }
}
