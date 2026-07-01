<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Package;
use App\Models\Currency;
use App\Models\CryptoWallet;
use App\Models\WithdrawalGate;
use App\Models\AdminSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'user',  'guard_name' => 'web']);

        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@bwbeers.com'],
            ['name' => 'Admin', 'password' => Hash::make('Admin@123456'), 'is_active' => true]
        );
        $admin->assignRole('admin');

        // Currencies
        $currencies = [
            ['name'=>'US Dollar','code'=>'USD','symbol'=>'$','rate_to_usd'=>1,'is_default'=>true,'is_active'=>true,'decimal_places'=>2],
            ['name'=>'Nigerian Naira','code'=>'NGN','symbol'=>'₦','rate_to_usd'=>1600,'is_default'=>false,'is_active'=>true,'decimal_places'=>0],
            ['name'=>'Philippine Peso','code'=>'PHP','symbol'=>'₱','rate_to_usd'=>56,'is_default'=>false,'is_active'=>true,'decimal_places'=>2],
            ['name'=>'Ghanaian Cedi','code'=>'GHS','symbol'=>'GH₵','rate_to_usd'=>15.5,'is_default'=>false,'is_active'=>true,'decimal_places'=>2],
            ['name'=>'Kenyan Shilling','code'=>'KES','symbol'=>'KSh','rate_to_usd'=>130,'is_default'=>false,'is_active'=>true,'decimal_places'=>0],
            ['name'=>'Euro','code'=>'EUR','symbol'=>'€','rate_to_usd'=>0.92,'is_default'=>false,'is_active'=>true,'decimal_places'=>2],
            ['name'=>'British Pound','code'=>'GBP','symbol'=>'£','rate_to_usd'=>0.79,'is_default'=>false,'is_active'=>true,'decimal_places'=>2],
        ];
        foreach ($currencies as $c) { Currency::firstOrCreate(['code'=>$c['code']], $c); }

        // Crypto Wallets
        $wallets = [
            ['name'=>'Tether (USDT)','symbol'=>'USDT','network'=>'TRC20','wallet_address'=>'REPLACE_USDT_ADDRESS','is_active'=>true,'for_deposit'=>true,'for_withdrawal'=>true,'instructions'=>'Send USDT via TRC20 only.'],
            ['name'=>'Bitcoin','symbol'=>'BTC','network'=>'Bitcoin','wallet_address'=>'REPLACE_BTC_ADDRESS','is_active'=>true,'for_deposit'=>true,'for_withdrawal'=>true,'instructions'=>'Send BTC only.'],
            ['name'=>'Ethereum','symbol'=>'ETH','network'=>'ERC20','wallet_address'=>'REPLACE_ETH_ADDRESS','is_active'=>true,'for_deposit'=>true,'for_withdrawal'=>true,'instructions'=>'Send ETH via ERC20 only.'],
        ];
        foreach ($wallets as $w) { CryptoWallet::firstOrCreate(['symbol'=>$w['symbol'],'network'=>$w['network']], $w); }

        // Packages
        $packages = [
            ['name'=>'VIP1','tier'=>'vip','price_usd'=>2.50,'daily_income_usd'=>0.50,'validity_days'=>60,'total_income_usd'=>30.00,'sort_order'=>1,'is_active'=>true,'description'=>'Entry level - 60 days'],
            ['name'=>'VIP2','tier'=>'vip','price_usd'=>5.00,'daily_income_usd'=>1.00,'validity_days'=>60,'total_income_usd'=>60.00,'sort_order'=>2,'is_active'=>true,'description'=>'Standard - 60 days'],
            ['name'=>'VIP3','tier'=>'vip','price_usd'=>12.50,'daily_income_usd'=>2.625,'validity_days'=>60,'total_income_usd'=>157.50,'sort_order'=>3,'is_active'=>true,'description'=>'Premium - 60 days'],
            ['name'=>'SVIP1','tier'=>'svip','price_usd'=>18.75,'daily_income_usd'=>6.25,'validity_days'=>10,'total_income_usd'=>62.50,'sort_order'=>4,'is_active'=>true,'description'=>'Super VIP 1 - 10 days'],
            ['name'=>'SVIP2','tier'=>'svip','price_usd'=>37.50,'daily_income_usd'=>15.00,'validity_days'=>20,'total_income_usd'=>300.00,'sort_order'=>5,'is_active'=>true,'description'=>'Super VIP 2 - 20 days'],
        ];
        foreach ($packages as $p) { Package::firstOrCreate(['name'=>$p['name']], $p); }

        // Withdrawal Gates (all OFF by default)
        $gates = [
            ['gate_type'=>'imf','label'=>'IMF Clearance Fee','amount_usd'=>50.00,'is_active'=>false,'description'=>'IMF clearance for international transfers.','instructions'=>'Pay to admin wallet and upload proof.','sort_order'=>1],
            ['gate_type'=>'cot','label'=>'COT Code Fee','amount_usd'=>30.00,'is_active'=>false,'description'=>'Cost of Transfer authorization code.','instructions'=>'Pay COT fee and upload proof.','sort_order'=>2],
            ['gate_type'=>'pin','label'=>'Withdrawal PIN Fee','amount_usd'=>20.00,'is_active'=>false,'description'=>'PIN activation for secure withdrawals.','instructions'=>'Pay fee to receive your PIN.','sort_order'=>3],
            ['gate_type'=>'tax','label'=>'Withholding Tax','amount_usd'=>25.00,'is_active'=>false,'description'=>'Government withholding tax on earnings.','instructions'=>'Pay tax before withdrawal is processed.','sort_order'=>4],
        ];
        foreach ($gates as $g) { WithdrawalGate::firstOrCreate(['gate_type'=>$g['gate_type']], $g); }

        // Settings
        $settings = [
            ['key'=>'site_name','value'=>'BW Beers','label'=>'Site Name','group'=>'general'],
            ['key'=>'brand_color','value'=>'#c8102e','label'=>'Brand Color','group'=>'general'],
            ['key'=>'brand_color_2','value'=>'#ff3a58','label'=>'Brand Accent Color','group'=>'general'],
            ['key'=>'admin_email','value'=>'admin@bwbeers.com','label'=>'Admin Email','group'=>'general'],
            ['key'=>'notice_text','value'=>'🍺 Welcome to BW Beers! Start earning daily income today.','label'=>'Notice Text','group'=>'general'],
            ['key'=>'referral_commission_usd','value'=>'3.00','label'=>'Referral Commission (USD)','group'=>'referral'],
            ['key'=>'referral_unlock_count','value'=>'5','label'=>'Referrals to Unlock Withdrawal','group'=>'referral'],
            ['key'=>'min_withdrawal_usd','value'=>'10.00','label'=>'Min Withdrawal (USD)','group'=>'withdrawal'],
            ['key'=>'maintenance_mode','value'=>'0','label'=>'Maintenance Mode','group'=>'general'],
        ];
        foreach ($settings as $s) { AdminSetting::firstOrCreate(['key'=>$s['key']], $s); }

        $this->command->info('Seeder complete! Admin: admin@bwbeers.com / Admin@123456');
    }
}
