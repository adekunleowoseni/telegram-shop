<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;

class EndExpiredTrials extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trials:end-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'End expired trials for users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired trials...');

        $expiredTrials = User::where('is_trial', true)
            ->where('trial_ends_at', '<', now())
            ->get();

        if ($expiredTrials->isEmpty()) {
            $this->info('No expired trials found.');
            return 0;
        }

        $this->info("Found {$expiredTrials->count()} expired trials.");

        foreach ($expiredTrials as $user) {
            $user->endTrial();
            $this->line("Ended trial for user: {$user->email}");
        }

        $this->info('Successfully ended all expired trials.');
        return 0;
    }
}
