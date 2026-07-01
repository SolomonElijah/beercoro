# 🍺 BW Beers Investment Platform

A full-featured Laravel 12 investment platform with multi-currency support, crypto payments, referral system, and admin panel.

---

## 📋 Features

- ✅ User auth (register with referral code, login, logout)
- ✅ Investment packages (VIP1–SVIP2) with daily income
- ✅ Crypto deposit with proof upload (BTC, USDT, ETH - admin configurable)
- ✅ Multi-currency display (USD, NGN, PHP, GHS, KES, EUR, GBP - admin configurable)
- ✅ Daily income cron job (auto-credits users at midnight)
- ✅ Referral system (earn per referral purchase, locked until 5 referrals)
- ✅ Withdrawal system with gate fees (IMF, COT, PIN, Tax - admin toggle on/off)
- ✅ Full admin panel (users, packages, deposits, withdrawals, wallets, currencies, gates, settings)
- ✅ Email notifications (user + admin on every key event)
- ✅ Transaction ledger (full audit trail)

---

## 🚀 Installation

### 1. Requirements
- PHP 8.2+
- MySQL 8.0+
- Composer
- Web server (Nginx/Apache)
- Queue worker (for emails)

### 2. Clone & Install
```bash
git clone <your-repo> bwbeers
cd bwbeers
composer install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_URL=https://yourdomain.com
DB_DATABASE=bwbeers
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

MAIL_HOST=smtp.mailgun.org
MAIL_USERNAME=your@mailgun.com
MAIL_PASSWORD=mailgun_password
MAIL_FROM_ADDRESS=noreply@yourdomain.com
```

### 4. Database Setup
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 5. First Login
- **Admin**: `admin@bwbeers.com` / `Admin@123456`
- Visit: `https://yourdomain.com/admin/dashboard`

---

## ⚙️ Configuration After Install

### Set Your Crypto Wallet Addresses
Admin Panel → Crypto Wallets → Edit each wallet and replace `REPLACE_*_ADDRESS` with your real addresses.

### Configure Currency
Admin Panel → Currencies → Update exchange rates, set default currency.

### Configure Packages
Admin Panel → Packages → Edit prices/income to match your desired values.
> **Note**: All amounts stored in USD internally. Admin sets exchange rates; users see their currency.

### Email Setup
Use Mailgun, SendGrid, or any SMTP. Update `.env` MAIL_* values.

---

## 🔐 Withdrawal Gates

Gates are additional fees users pay before withdrawals are processed.

**Admin Panel → Withdrawal Gates**

| Gate | Type Key | Default Fee |
|------|----------|-------------|
| IMF Clearance Fee | `imf` | $50 |
| COT Code Fee | `cot` | $30 |
| Withdrawal PIN Fee | `pin` | $20 |
| Withholding Tax | `tax` | $25 |

All gates are **OFF** by default. Toggle any gate ON to activate it.
You can add custom gates with any name/type.

---

## 📅 Cron Setup (Daily Income)

Add to server crontab:
```bash
crontab -e
```
```
* * * * * cd /path/to/bwbeers && php artisan schedule:run >> /dev/null 2>&1
```

The scheduler runs `income:process` daily at 00:01 to credit all active package holders.

---

## 📬 Queue Worker (Emails)

Run the queue worker for email delivery:
```bash
# Development
php artisan queue:work

# Production (use Supervisor)
php artisan queue:work --daemon --sleep=3 --tries=3
```

### Supervisor Config (`/etc/supervisor/conf.d/bwbeers-worker.conf`):
```ini
[program:bwbeers-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/bwbeers/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
```

---

## 🗄️ Database Schema Overview

```
users                   → Accounts, wallets, referral code
currencies              → Multi-currency (admin managed)
crypto_wallets          → BTC/USDT/ETH wallets (admin managed)
packages                → Investment plans
user_packages           → User's purchased plans
deposits                → Crypto deposit records with proof
withdrawals             → Withdrawal requests
withdrawal_gates        → IMF/COT/PIN fee gates
gate_payments           → User payments for each gate
referral_commissions    → Commission earned per referral
daily_income_logs       → Daily income credit log
transactions            → Master ledger (all money movements)
admin_settings          → Site configuration
email_logs              → Email delivery log
```

---

## 📱 Nginx Config

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/bwbeers/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## 🔑 Admin Routes

| Section | URL |
|---------|-----|
| Dashboard | `/admin/dashboard` |
| Users | `/admin/users` |
| Packages | `/admin/packages` |
| Deposits | `/admin/deposits` |
| Withdrawals | `/admin/withdrawals` |
| Crypto Wallets | `/admin/crypto` |
| Currencies | `/admin/currencies` |
| Withdrawal Gates | `/admin/gates` |
| Settings | `/admin/settings` |

---

## 🔄 Referral System

- Each user gets a unique referral code on registration
- Share link: `https://yourdomain.com/register?ref=YOURCODE`
- Referrer earns commission (default $3 USD) when referred user buys any plan
- Referral wallet is **locked** until user has 5 successful referrals
- Admin can change commission amount and unlock threshold in Settings

---

## 📧 Email Events

| Event | Recipients |
|-------|-----------|
| Welcome (registration) | User |
| Deposit submitted | User + Admin |
| Deposit approved/rejected | User |
| Package purchased | User + Admin |
| Daily income credited | User |
| Withdrawal submitted | User + Admin |
| Withdrawal approved/rejected | User |
| Referral commission earned | User |
| Gate payment submitted | Admin |
| Gate payment approved | User |

---

## 🛠️ Artisan Commands

```bash
# Process daily income manually
php artisan income:process

# Dry run (see what would be credited)
php artisan income:process --dry-run

# Clear cache after settings change
php artisan cache:clear
```

---

## ⚠️ Security Notes

1. Change admin password immediately after first login
2. Use HTTPS (SSL certificate required)
3. Set strong `APP_KEY` (done by `php artisan key:generate`)
4. Set `APP_DEBUG=false` in production
5. Keep `.env` file private (never commit to git)
6. Add your domain to `CORS` allowed origins if using API

---

## 📦 Tech Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: DaisyUI + Tailwind CSS (CDN)
- **Database**: MySQL 8
- **Queue**: Laravel Database Queue
- **Permissions**: Spatie Laravel Permission
- **Storage**: Laravel Filesystem (local/S3 compatible)
