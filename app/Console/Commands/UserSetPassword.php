<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Sets a bbc user's password (users.password, bcrypt via Hash::make) and
 * rotates remember_token, so existing "remember me" cookies stop working.
 * Open file sessions stay valid until they expire (SESSION_LIFETIME).
 */
class UserSetPassword extends Command
{
    protected $signature = 'user:set-password
        {login : Exact user name or email}
        {password? : New password; omit it to be prompted (keeps it out of shell history)}
        {--force : Do not ask for confirmation}';

    protected $description = 'Set a bbc user\'s password and invalidate remember-me logins';

    private const MIN_LENGTH = 8;

    public function handle(): int
    {
        $login = (string) $this->argument('login');
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $users = User::where($field, $login)->get();
        if ($users->isEmpty()) {
            $this->error("No bbc user with {$field} '{$login}'.");
            return self::FAILURE;
        }
        if ($users->count() > 1) {
            $this->error("Ambiguous: {$users->count()} bbc users with {$field} '{$login}'.");
            return self::FAILURE;
        }
        $user = $users->first();

        $this->table(['id', 'name', 'email', 'role'], [[$user->id, $user->name, $user->email, $user->role]]);

        $password = $this->argument('password');
        if ($password === null) {
            $password = (string) $this->secret('New password');
            if ($password !== (string) $this->secret('Repeat new password')) {
                $this->error('Password repeat mismatch.');
                return self::FAILURE;
            }
        }
        if (strlen($password) < self::MIN_LENGTH) {
            $this->error('Password is too short (minimum ' . self::MIN_LENGTH . ' characters).');
            return self::FAILURE;
        }

        if (!$this->option('force') && !$this->confirm('Set the new password?', true)) {
            $this->line('Aborted.');
            return self::FAILURE;
        }

        // forceFill: password/remember_token bypass mass assignment; no model events needed.
        $user->forceFill([
            'password' => Hash::make($password),
            'remember_token' => Str::random(60),
        ])->save();

        $user->refresh();
        if (!Hash::check($password, $user->password)) {
            $this->error('Password verification FAILED.');
            return self::FAILURE;
        }

        $this->info("Password for '{$user->name}' updated, remember-me logins invalidated.");
        return self::SUCCESS;
    }
}
