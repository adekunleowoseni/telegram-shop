<?php

namespace App\Console\Commands;

use App\Models\Setting;
use Illuminate\Console\Command;

class UpdateLandingSettings extends Command
{
    protected $signature = 'app:update-landing-settings 
                            {--name= : Application name}
                            {--description= : Application description}
                            {--currency= : Default currency (usd, eur, gbp, ngn, jpy)}
                            {--facebook= : Facebook URL}
                            {--twitter= : Twitter URL}
                            {--linkedin= : LinkedIn URL}';

    protected $description = 'Update landing page settings from the database';

    public function handle()
    {
        $updated = false;

        if ($this->option('name')) {
            Setting::setValue('app_name', $this->option('name'), 'string');
            $this->info("App name updated to: " . $this->option('name'));
            $updated = true;
        }

        if ($this->option('description')) {
            Setting::setValue('app_description', $this->option('description'), 'textarea');
            $this->info("App description updated");
            $updated = true;
        }

        if ($this->option('currency')) {
            Setting::setValue('app_currency', $this->option('currency'), 'select');
            $this->info("Currency updated to: " . $this->option('currency'));
            $updated = true;
        }

        if ($this->option('facebook')) {
            Setting::setValue('social_facebook', $this->option('facebook'), 'url');
            $this->info("Facebook URL updated to: " . $this->option('facebook'));
            $updated = true;
        }

        if ($this->option('twitter')) {
            Setting::setValue('social_twitter', $this->option('twitter'), 'url');
            $this->info("Twitter URL updated to: " . $this->option('twitter'));
            $updated = true;
        }

        if ($this->option('linkedin')) {
            Setting::setValue('social_linkedin', $this->option('linkedin'), 'url');
            $this->info("LinkedIn URL updated to: " . $this->option('linkedin'));
            $updated = true;
        }

        if (!$updated) {
            $this->info("Current landing page settings:");
            $this->line("App Name: " . Setting::getValue('app_name'));
            $this->line("App Description: " . Setting::getValue('app_description'));
            $this->line("Currency: " . Setting::getValue('app_currency'));
            $this->line("Facebook: " . Setting::getValue('social_facebook'));
            $this->line("Twitter: " . Setting::getValue('social_twitter'));
            $this->line("LinkedIn: " . Setting::getValue('social_linkedin'));
        } else {
            $this->info("Landing page settings updated successfully!");
        }

        return 0;
    }
}
