<?php

namespace App\Console\Commands;

use App\Services\AlumniNetworkService;
use Illuminate\Console\Command;

class SyncAlumniFromProgram extends Command
{
    protected $signature = 'alumni:sync-from-program {--fresh : Hapus akun demo dan bersihkan semua data lama agar 100% sesuai Portal Program}';

    protected $description = 'Sinkronkan seluruh akun alumni terverifikasi dari Portal Program ke Alumni Impact Gallery';

    public function handle(): int
    {
        $result = AlumniNetworkService::syncAllFromProgram((bool) $this->option('fresh'));

        if (! $result['success']) {
            $this->error($result['message']);
            return self::FAILURE;
        }

        $this->info($result['message']);
        return self::SUCCESS;
    }
}
