<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TransferUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transfer:users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Transfer all users from mysql_old connection to default mysql connection';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $oldUsers = DB::connection('mysql_old')->table('users')->get();
        $this->info('Found ' . $oldUsers->count() . ' users to transfer.');
        foreach ($oldUsers as $user) {
            DB::connection('mysql')->table('users')->updateOrInsert(
                ['email' => $user->email],
                [
                    'name' => $user->name,
                    'email' => $user->email,
                    'password' => $user->password,
                    'role' => $user->role ?? 'student',
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ]
            );
        }
        $this->info('User transfer complete!');
    }
} 