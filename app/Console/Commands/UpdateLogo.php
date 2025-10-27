<?php

namespace App\Console\Commands;

use App\Models\Setting;
use Illuminate\Console\Command;

class UpdateLogo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-logo {path : The path to the logo file (e.g., images/new-logo.png)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update the application logo path in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $path = $this->argument('path');
        
        // Validate the path
        if (!file_exists(public_path($path))) {
            $this->error("Logo file not found at: public/{$path}");
            return 1;
        }

        // Update the logo setting
        Setting::setValue('app_logo', $path, 'string');
        
        $this->info("Logo updated successfully to: {$path}");
        $this->info("The new logo will be displayed across all pages.");
        
        return 0;
    }
}
