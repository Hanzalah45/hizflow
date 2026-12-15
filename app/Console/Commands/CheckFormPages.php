<?php

namespace App\Console\Commands;

use App\Models\LeadSource;
use App\Models\Workspace;
use App\Services\Leads\FormPageCheck;
use App\Support\CurrentWorkspace;
use Illuminate\Console\Command;

class CheckFormPages extends Command
{
    protected $signature = 'sources:check-pages';

    protected $description = 'Open the page of every website form that has one set, and check the HizFlow form is still on it. The result shows on Lead sources and in the source alerts.';

    public function handle(FormPageCheck $check, CurrentWorkspace $current): int
    {
        $done = 0;
        Workspace::query()->where('status', 'active')->each(function (Workspace $workspace) use ($check, $current, &$done) {
            $current->runAs($workspace, function () use ($check, &$done) {
                LeadSource::where('form_enabled', true)->whereNotNull('form_page_url')->where('active', true)->each(function (LeadSource $s) use ($check, &$done) {
                    $check->check($s);
                    $done++;
                });
            });
        });
        $this->info(now()->format('H:i:s')." {$done} form page(s) checked.");

        return self::SUCCESS;
    }
}
