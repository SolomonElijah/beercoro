<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller {

    public function index()
    {
        return view('admin.settings.index', ['settings' => AdminSetting::all()->keyBy('key')]);
    }

    public function update(Request $r)
    {
        $r->validate([
            'site_name'                => 'nullable|string|max:100',
            'site_description'         => 'nullable|string|max:300',
            'site_keywords'            => 'nullable|string|max:255',
            'admin_email'              => 'nullable|email',
            'bank_transfer_enabled'    => 'nullable|boolean',
            'bank_name'                => 'nullable|string|max:150',
            'bank_account_name'        => 'nullable|string|max:150',
            'bank_account_number'      => 'nullable|string|max:60',
            'bank_routing_number'      => 'nullable|string|max:60',
            'bank_instructions'        => 'nullable|string|max:500',
            'paypal_enabled'           => 'nullable|boolean',
            'paypal_email'             => 'nullable|email|max:150',
            'paypal_instructions'      => 'nullable|string|max:500',
            'notice_text'              => 'nullable|string',
            'referral_commission_usd'  => 'nullable|numeric|min:0',
            'referral_unlock_count'    => 'nullable|integer|min:1',
            'min_withdrawal_usd'       => 'nullable|numeric|min:0',
            'site_logo'                => 'nullable|file|image|max:2048',
            'site_favicon'             => 'nullable|file|mimes:png,ico,jpg,jpeg|max:512',
            'brand_color'              => 'nullable|regex:/^#[0-9a-fA-F]{6}$/',
            'brand_color_2'            => 'nullable|regex:/^#[0-9a-fA-F]{6}$/',
            'login_email'              => 'nullable|email|max:150',
            'new_password'             => 'nullable|string|min:8|confirmed',
        ]);

        $fileKeys    = ['site_logo', 'site_favicon'];
        $accountKeys = ['login_email', 'new_password', 'new_password_confirmation'];
        $skip        = array_merge(['_token', '_method'], $fileKeys, $accountKeys);

        foreach ($r->except($skip) as $key => $value) {
            AdminSetting::set($key, $value ?? '');
        }

        foreach ($fileKeys as $key) {
            if ($r->hasFile($key)) {
                $old = AdminSetting::get($key);
                if ($old) Storage::disk('public')->delete($old);
                $path = $r->file($key)->store('settings', 'public');
                AdminSetting::set($key, $path);
            }
        }

        // Update admin login credentials
        $admin = Auth::guard('admin')->user();
        if ($r->filled('login_email')) {
            $admin->email = $r->login_email;
        }
        if ($r->filled('new_password')) {
            $admin->password = Hash::make($r->new_password);
        }
        $admin->save();

        return back()->with('success', 'Settings saved successfully.');
    }
}
