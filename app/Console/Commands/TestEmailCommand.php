<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailVerificationLink;

class TestEmailCommand extends Command
{
    protected $signature = 'test:email';
    protected $description = 'Test email sending functionality';

    public function handle()
    {
        $this->info('Testing Gmail SMTP configuration...');

        // Debug configuration
        $this->info('Mail Configuration:');
        $this->line('MAIL_MAILER: ' . config('mail.default'));
        $this->line('MAIL_HOST: ' . config('mail.mailers.smtp.host'));
        $this->line('MAIL_PORT: ' . config('mail.mailers.smtp.port'));
        $this->line('MAIL_USERNAME: ' . config('mail.mailers.smtp.username'));
        $this->line('MAIL_ENCRYPTION: ' . config('mail.mailers.smtp.encryption'));
        $this->line('MAIL_FROM_ADDRESS: ' . config('mail.from.address'));
        $this->line('MAIL_FROM_NAME: ' . config('mail.from.name'));

        try {
            $testEmail = 'abu15-4716@diu.edu.bd';
            $verificationUrl = 'http://localhost:8000/test-verification-link';

            $this->info("Sending test email to: $testEmail");

            Mail::to($testEmail)->send(new EmailVerificationLink($testEmail, $verificationUrl));

            $this->info('✅ Email sent successfully!');
            $this->info("Please check your inbox at: $testEmail");
        } catch (\Exception $e) {
            $this->error('❌ Failed to send email: ' . $e->getMessage());
            $this->error('Error file: ' . $e->getFile() . ' line ' . $e->getLine());
        }

        return 0;
    }
}
