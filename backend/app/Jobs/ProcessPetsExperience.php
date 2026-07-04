<?php

namespace App\Jobs;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessPetsExperience implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        User::join('pets', 'users.pet_id', '=', 'pets.id')
            ->where('pets.sleep', true)
            ->increment('users.exp');
    }
}
