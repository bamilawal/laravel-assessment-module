<?php

namespace Bamilawal\LaravelNotificationSuite\Console;

use Illuminate\Console\Command;
use Bamilawal\LaravelNotificationSuite\Licensing\LicenseManager;
use Bamilawal\LaravelNotificationSuite\Licensing\LicenseValidator;

class ActivateCommand extends Command
{
    protected $signature = 'notification-suite:activate';
    protected $description = 'Activate Laravel Notification Suite license';

    public function handle()
    {
        $purchaseCode = $this->ask('Enter your ThemeForest purchase code');

        $data = LicenseValidator::validate($purchaseCode);

        LicenseManager::store([
            'purchase_code' => $purchaseCode,
            'activated_at' => now()->toDateTimeString(),
            'data' => $data,
        ]);

        $this->info('✅ Laravel Notification Suite activated successfully!');
    }
}
