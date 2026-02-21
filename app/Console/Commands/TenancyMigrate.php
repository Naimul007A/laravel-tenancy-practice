<?php
namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class TenancyMigrate extends Command {
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenancy:migrate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run migrations per pod database';

    /**
     * Execute the console command.
     */
    public function handle() {
        $databases = Tenant::all()
            ->pluck('tenancy_db_name')
            ->filter()
            ->unique();

        foreach ($databases as $database) {

            $this->info("Migrating: $database");

            config([
                'database.connections.tenant_pod.database' => $database,
            ]);

            DB::purge('tenant_pod');
            DB::reconnect('tenant_pod');

            Artisan::call('migrate', [
                '--database' => 'tenant_pod',
                '--path'     => 'database/migrations/tenant',
                '--force'    => true,
            ]);

            $this->info(Artisan::output());
        }
    }
}
