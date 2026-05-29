<?php

namespace App\Console\Commands;

use App\Actions\Scheduler\ProcessWaitlistQueueAction;
use Illuminate\Console\Command;

class ProcessWaitlistQueue extends Command
{
    protected $signature = 'waitlist:process';

    protected $description = 'Process the waitlist queue: expire stale entries and promote waiting entries';

    public function handle(): int
    {
        $this->info('Processing waitlist queue...');

        try {
            (new ProcessWaitlistQueueAction())->execute();
        } catch (\Throwable $e) {
            $this->error("Failed to process waitlist queue: {$e->getMessage()}");
            logger()->error('waitlist queue processor failed', [
                'exception' => $e,
            ]);

            return self::FAILURE;
        }

        $this->info('Waitlist queue processed successfully.');

        return self::SUCCESS;
    }
}