<?php

namespace INTCore\OneARTFoundation\Support;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Bus;

class JobRunner
{
    public function run(object $job)
    {
        // If the function provided is for input queue
        if ($job instanceof ShouldQueue) {
            return dispatch($job);
        }

        // Otherwise, it will execute sync
        return Bus::dispatchSync($job);
    }
}