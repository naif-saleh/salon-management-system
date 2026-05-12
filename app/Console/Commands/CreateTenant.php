<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;

class CreateTenant extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:create {id} {domain}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new tenant with a domain';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $id = $this->argument('id');
        $domain = $this->argument('domain');

        if (Tenant::find($id)) {
            $this->error("Tenant with ID '{$id}' already exists.");

            return Command::FAILURE;
        }

        $tenant = Tenant::create(['id' => $id]);
        $tenant->domains()->create(['domain' => $domain]);

        $this->info("Tenant '{$id}' created successfully with domain '{$domain}'.");
        $this->info("Run migrations: php artisan tenants:migrate --tenants={$id}");

        return Command::SUCCESS;
    }
}
