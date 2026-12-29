<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateOwner extends Command
{
    protected $signature = 'owner:create';

    protected $description = 'Create your dashboard login, or give it a new password';

    public function handle(): int
    {
        // Nobody can sign up on the website. This command is the only way to get a login.
        $details = [
            'name' => 'Owner',
            'email' => $this->ask('Your email'),
            'password' => $this->secret('Choose a password (you will not see it while you type)'),
        ];

        $check = Validator::make($details, [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:12'],
        ]);

        if ($check->fails()) {
            $this->error($check->errors()->first());

            return self::FAILURE;
        }

        User::updateOrCreate(['email' => $details['email']], $details);
        $this->info('Done. You can log in at /login now.');

        return self::SUCCESS;
    }
}
