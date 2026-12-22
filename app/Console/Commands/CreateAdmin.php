<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

#[Signature('admin:create {email} {--name=Administrator} {--role=admin : admin yoki editor}')]
#[Description('Admin panel foydalanuvchisini yaratadi (parol yashirin so\'raladi)')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $data = [
            'email' => $this->argument('email'),
            'name' => $this->option('name'),
            'role' => $this->option('role'),
            'password' => $this->secret('Parol (kamida 12 belgi, harf va raqam)'),
        ];

        $validator = Validator::make($data, [
            'email' => ['required', 'email', 'unique:users,email'],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::enum(Role::class)],
            'password' => ['required', Password::min(12)->letters()->numbers()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create($validator->safe()->only(['email', 'name', 'password']))->assignRole($data['role']);
        $this->info("{$data['email']} yaratildi. Kirish: ".url('/admin'));

        return self::SUCCESS;
    }
}
