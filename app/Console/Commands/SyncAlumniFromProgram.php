<?php

namespace App\Console\Commands;

use App\Services\AlumniNetworkService;
use Illuminate\Console\Command;

class SyncAlumniFromProgram extends Command
{
    protected $signature = 'alumni:sync-from-program';

    protected $description = 'Sinkronkan seluruh akun alumni terverifikasi dari Portal Program ke Alumni Impact Gallery';

    public function handle(): int
    {
        $result = AlumniNetworkService::syncAllFromProgram();

        if (! $result['success']) {
            $this->error($result['message']);
            return self::FAILURE;
        }

        $this->info($result['message']);
        return self::SUCCESS;
    }
}
