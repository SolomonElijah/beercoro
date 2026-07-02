@extends('layouts.admin')
@section('title','Settings')
@section('page-title','Site Settings')
@section('content')

<div style="max-width:680px">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data"
          style="display:flex;flex-direction:column;gap:20px">
        @csrf

        {{-- Branding --}}
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(200,16,46,0.12);border:1px solid rgba(200,16,46,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">🎨</span>
                Branding
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Site Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name']->value ?? 'BW Beers' }}"
                           class="a-input" style="width:100%" placeholder="BW Beers">
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Admin Email</label>
                    <input type="email" name="admin_email" value="{{ $settings['admin_email']->value ?? '' }}"
                           class="a-input" style="width:100%" placeholder="admin@example.com">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Brand Color</label>
                    <div style="display:flex;align-items:center;gap:10px">
                        <input type="color" name="brand_color" value="{{ $settings['brand_color']->value ?? '#c8102e' }}"
                               style="width:44px;height:38px;padding:2px;border-radius:8px;border:1px solid var(--border);background:transparent;cursor:pointer">
                        <span style="font-size:12px;color:var(--t3)">Used across the public site, dashboard & buttons</span>
                    </div>
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Brand Accent Color</label>
                    <div style="display:flex;align-items:center;gap:10px">
                        <input type="color" name="brand_color_2" value="{{ $settings['brand_color_2']->value ?? '#ff3a58' }}"
                               style="width:44px;height:38px;padding:2px;border-radius:8px;border:1px solid var(--border);background:transparent;cursor:pointer">
                        <span style="font-size:12px;color:var(--t3)">Gradient partner & hover highlight</span>
                    </div>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Site Logo</label>
                    @php $logo = $settings['site_logo']->value ?? null; @endphp
                    @if($logo)
                    <div style="margin-bottom:8px">
                        <img src="{{ asset('storage/'.$logo) }}" style="height:40px;border-radius:8px;border:1px solid var(--border);object-contain">
                        <div style="font-size:11px;color:var(--t3);margin-top:4px">Current logo</div>
                    </div>
                    @endif
                    <input type="file" name="site_logo" accept="image/*"
                           style="width:100%;padding:10px;border-radius:10px;background:rgba(255,255,255,0.03);border:1px dashed var(--border);color:var(--t2);font-size:12px;cursor:pointer">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">PNG, JPG, SVG. Shown in header & nav.</div>
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Favicon</label>
                    @php $fav = $settings['site_favicon']->value ?? null; @endphp
                    @if($fav)
                    <div style="margin-bottom:8px">
                        <img src="{{ asset('storage/'.$fav) }}" style="height:24px;border-radius:4px;border:1px solid var(--border)">
                        <div style="font-size:11px;color:var(--t3);margin-top:4px">Current favicon</div>
                    </div>
                    @endif
                    <input type="file" name="site_favicon" accept=".png,.ico,.jpg,.jpeg"
                           style="width:100%;padding:10px;border-radius:10px;background:rgba(255,255,255,0.03);border:1px dashed var(--border);color:var(--t2);font-size:12px;cursor:pointer">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">PNG or ICO. 32×32 or 64×64 recommended.</div>
                </div>
            </div>
        </div>

        {{-- SEO & Social --}}
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(59,130,246,0.12);border:1px solid rgba(59,130,246,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">🔍</span>
                SEO & Social
            </div>
            <div style="margin-bottom:16px">
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Meta Description</label>
                <textarea name="site_description" rows="2" maxlength="300" class="a-input" style="width:100%;resize:none"
                          placeholder="A short summary shown in search results and social shares">{{ $settings['site_description']->value ?? '' }}</textarea>
                <div style="font-size:11px;color:var(--t3);margin-top:5px">Used for the page description and Open Graph/Twitter description. Max 300 characters.</div>
            </div>
            <div>
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Meta Keywords</label>
                <input type="text" name="site_keywords" value="{{ $settings['site_keywords']->value ?? '' }}"
                       class="a-input" style="width:100%" placeholder="e.g. investment platform, high yield investment">
                <div style="font-size:11px;color:var(--t3);margin-top:5px">Comma-separated keywords. The Site Logo above is also used as the Open Graph/Twitter share image.</div>
            </div>
        </div>

        {{-- Alternative Payment Methods --}}
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">🏦</span>
                Alternative Payment Methods
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <div style="font-size:12.5px;font-weight:700;color:var(--t2)">Bank Transfer</div>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                    <span style="font-size:11.5px;color:var(--t3);font-weight:600">{{ ($settings['bank_transfer_enabled']->value ?? false) ? 'Enabled' : 'Disabled' }}</span>
                    <input type="hidden" name="bank_transfer_enabled" value="0">
                    <input type="checkbox" name="bank_transfer_enabled" value="1" class="toggle toggle-sm toggle-success"
                           {{ ($settings['bank_transfer_enabled']->value ?? false) ? 'checked' : '' }}>
                </label>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Bank Name</label>
                    <input type="text" name="bank_name" value="{{ $settings['bank_name']->value ?? '' }}"
                           class="a-input" style="width:100%" placeholder="e.g. First National Bank">
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Account Name</label>
                    <input type="text" name="bank_account_name" value="{{ $settings['bank_account_name']->value ?? '' }}"
                           class="a-input" style="width:100%" placeholder="Account holder name">
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Account Number</label>
                    <input type="text" name="bank_account_number" value="{{ $settings['bank_account_number']->value ?? '' }}"
                           class="a-input" style="width:100%" placeholder="0000000000">
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Routing Number / IBAN</label>
                    <input type="text" name="bank_routing_number" value="{{ $settings['bank_routing_number']->value ?? '' }}"
                           class="a-input" style="width:100%" placeholder="Optional">
                </div>
            </div>
            <div style="margin-bottom:20px">
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Bank Instructions</label>
                <textarea name="bank_instructions" rows="2" class="a-input" style="width:100%;resize:none"
                          placeholder="Shown to users under the bank details, e.g. include your name as reference">{{ $settings['bank_instructions']->value ?? '' }}</textarea>
                <div style="font-size:11px;color:var(--t3);margin-top:5px">Toggle "Enabled" above and fill in the Account Number to show Bank Transfer as a payment option.</div>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <div style="font-size:12.5px;font-weight:700;color:var(--t2)">PayPal</div>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                    <span style="font-size:11.5px;color:var(--t3);font-weight:600">{{ ($settings['paypal_enabled']->value ?? false) ? 'Enabled' : 'Disabled' }}</span>
                    <input type="hidden" name="paypal_enabled" value="0">
                    <input type="checkbox" name="paypal_enabled" value="1" class="toggle toggle-sm toggle-success"
                           {{ ($settings['paypal_enabled']->value ?? false) ? 'checked' : '' }}>
                </label>
            </div>
            <div style="margin-bottom:16px">
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">PayPal Email</label>
                <input type="email" name="paypal_email" value="{{ $settings['paypal_email']->value ?? '' }}"
                       class="a-input" style="width:100%" placeholder="payments@example.com">
            </div>
            <div>
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">PayPal Instructions</label>
                <textarea name="paypal_instructions" rows="2" class="a-input" style="width:100%;resize:none"
                          placeholder="Shown to users under the PayPal email, e.g. send as Friends & Family">{{ $settings['paypal_instructions']->value ?? '' }}</textarea>
                <div style="font-size:11px;color:var(--t3);margin-top:5px">Toggle "Enabled" above and fill in the PayPal Email to show PayPal as a payment option.</div>
            </div>
        </div>

        {{-- Notice Banner --}}
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(245,158,11,0.12);border:1px solid rgba(245,158,11,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">📢</span>
                Notice Banner
            </div>
            <div>
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Banner Text</label>
                <textarea name="notice_text" rows="2" class="a-input" style="width:100%;resize:none"
                          placeholder="Message shown to all users at the top of the app">{{ $settings['notice_text']->value ?? '' }}</textarea>
                <div style="font-size:11px;color:var(--t3);margin-top:5px">Shown on the notice strip above the user app. Leave blank to disable.</div>
            </div>
        </div>

        {{-- Referral System --}}
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(99,102,241,0.12);border:1px solid rgba(99,102,241,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">🤝</span>
                Referral System
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Commission per Referral (USD)</label>
                    <input type="number" step="0.01" name="referral_commission_usd"
                           value="{{ $settings['referral_commission_usd']->value ?? 3 }}"
                           class="a-input" style="width:100%" placeholder="3.00">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">Credited when a referral purchases any plan</div>
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Referrals to Unlock Withdrawal</label>
                    <input type="number" name="referral_unlock_count"
                           value="{{ $settings['referral_unlock_count']->value ?? 5 }}"
                           class="a-input" style="width:100%" placeholder="5">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">How many successful referrals unlock the referral wallet</div>
                </div>
            </div>
        </div>

        {{-- Withdrawals --}}
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">💸</span>
                Withdrawals
            </div>
            <div style="max-width:260px">
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Minimum Withdrawal (USD)</label>
                <input type="number" step="0.01" name="min_withdrawal_usd"
                       value="{{ $settings['min_withdrawal_usd']->value ?? 10 }}"
                       class="a-input" style="width:100%" placeholder="10.00">
                <div style="font-size:11px;color:var(--t3);margin-top:5px">Users cannot withdraw below this amount</div>
            </div>
        </div>

        {{-- Admin Account --}}
        <div class="a-card" style="padding:22px">
            <div style="font-size:14px;font-weight:800;letter-spacing:-0.2px;margin-bottom:18px;display:flex;align-items:center;gap:8px">
                <span style="background:rgba(99,102,241,0.12);border:1px solid rgba(99,102,241,0.2);width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px">🔐</span>
                Admin Account
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div style="grid-column:1/-1">
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Login Email</label>
                    <input type="email" name="login_email" value="{{ auth('admin')->user()->email }}"
                           class="a-input" style="width:100%" placeholder="admin@example.com">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">Email address used to log in to the admin panel</div>
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">New Password</label>
                    <input type="password" name="new_password"
                           class="a-input" style="width:100%" placeholder="Leave blank to keep current">
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Confirm Password</label>
                    <input type="password" name="new_password_confirmation"
                           class="a-input" style="width:100%" placeholder="Repeat new password">
                    <div style="font-size:11px;color:var(--t3);margin-top:5px">Only updated if both fields are filled and match</div>
                </div>
            </div>
        </div>

        <div>
            <button type="submit" class="btn-primary" style="padding:14px 36px;font-size:15px">Save All Settings</button>
        </div>
    </form>
</div>

@endsection
