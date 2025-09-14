<?php

namespace App\Console\Commands;

use App\Models\Test;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CloseExpiredTests extends Command
{

    protected $signature = 'tests:close-expired';
    protected $description = 'إغلاق الامتحانات المنتهية تلقائيًا';

    public function handle()
    {
        $now = Carbon::now();
        $count = Test::where('status', 1)
            ->where('end_time', '<', $now)
            ->update(['status' => 0]);
        $this->info("تم إغلاق {$count} امتحان منتهي.");
    }
}
