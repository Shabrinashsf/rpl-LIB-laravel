<?php

namespace App\Jobs;

use App\Models\Book;
use App\Actions\Scheduler\ProcessWaitlistQueueAction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessWaitlistQueue implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public ?string $bookId = null,
    ) {}

    public function handle(): void
    {
        if ($this->bookId) {
            $action = new ProcessWaitlistQueueAction();
            $action->processBookQueue($this->bookId);
        }
    }
}