<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Company;
use Illuminate\Support\Facades\Mail;
use App\Mail\RenewalNoticeMail;

class SendRenewalNotices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Run as: php artisan send:renewal-notices
     */
    protected $signature = 'send:renewal-notices';

    /**
     * The console command description.
     */
    protected $description = 'Send membership renewal notices to unpaid companies';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $companies = Company::where('paid_up_year', '<', now()->year)
            ->where(function ($query) {
                $query->where('renewal_stage', 'none')
                    ->orWhere(function ($q) {
                        $q->where('renewal_stage', 'first')
                          ->where('renewal_notice_sent_at', '<', now()->subDays(30));
                    })
                    ->orWhere(function ($q) {
                        $q->where('renewal_stage', 'second')
                          ->where('renewal_notice_sent_at', '<', now()->subDays(30));
                    });
            })
            ->get();

        if ($companies->isEmpty()) {
            $this->info('No companies need renewal notices today.');
            return 0;
        }

        foreach ($companies as $company) {
            // Determine next stage
            $nextStage = match ($company->renewal_stage) {
                'none' => 'first',
                'first' => 'second',
                'second' => 'final',
                default => 'final',
            };

            // Send Email
            Mail::to($company->email)->send(new RenewalNoticeMail($company, $nextStage));

            // Update company record
            $company->update([
                'renewal_stage' => $nextStage,
                'renewal_notice_sent_at' => now(),
            ]);

            $this->info("{$nextStage} notice sent to {$company->name}");
        }

        return 0;
    }
}
