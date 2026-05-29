<?php

namespace App\Console\Commands;

use App\Actions\Scheduler\ProcessOverdueBorrowsAction;
use Illuminate\Console\Command;

class ProcessOverdueBorrows extends Command
{
    protected $signature = 'borrows:process-overdue';

    protected $description = 'Mark borrowed books past their due date as overdue and send notifications';

    public function handle(): int
    {
        $this->info('Processing overdue borrows...');

        try {
            (new ProcessOverdueBorrowsAction())->execute();
        } catch (\Throwable $e) {
            $this->error("Failed to process overdue borrows: {$e->getMessage()}");
            logger()->error('overdue borrows processor failed', [
                'exception' => $e,
            ]);

            return self::FAILURE;
        }

        $this->info('Overdue borrows processed successfully.');

        return self::SUCCESS;
    }
}