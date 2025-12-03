<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class RemoveExpiredCourseEnrollments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'courses:remove-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove course enrollments that have passed their expires_at timestamp';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $now = now();

        $deleted = DB::table('course_user')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', $now)
            ->delete();

        $this->info("Removed {$deleted} expired course enrollments.");

        return 0;
    }
}
