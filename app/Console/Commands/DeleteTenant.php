<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;

class DeleteTenant extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:delete {id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete a tenant and its database';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $id = $this->argument('id');

        $tenant = Tenant::find($id);

        if (! $tenant) {
            $this->error("Tenant with ID '{$id}' not found.");

            return Command::FAILURE;
        }

        if (! $this->confirm("Are you sure you want to delete tenant '{$id}'? This will delete the tenant database and all its data.")) {
            $this->info('Operation cancelled.');

            return Command::SUCCESS;
        }

        $tenant->delete();

        $this->info("Tenant '{$id}' deleted successfully.");

        return Command::SUCCESS;
    }
}
