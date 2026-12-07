<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use LogicException;

class InitialSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ownerPassword = (string) config('kimy.initial_owner.password');

        if (strlen($ownerPassword) < 12) {
            throw new LogicException('Configure a secure KIMY_OWNER_PASSWORD of at least 12 characters before seeding.');
        }

        foreach (['kimy.company.name', 'kimy.main_branch.name', 'kimy.initial_owner.name'] as $key) {
            if (blank(config($key))) {
                throw new LogicException('Configure '.$key.' before seeding.');
            }
        }

        if (! filter_var(config('kimy.initial_owner.email'), FILTER_VALIDATE_EMAIL)) {
            throw new LogicException('Configure a valid KIMY_OWNER_EMAIL before seeding.');
        }

        DB::transaction(function () use ($ownerPassword): void {
            $company = Company::query()->firstOrCreate(
                ['name' => (string) config('kimy.company.name')],
                ['active' => true, 'phone' => config('kimy.company.phone')],
            );

            Branch::query()->firstOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => (string) config('kimy.main_branch.name'),
                ],
                ['active' => true, 'address' => config('kimy.company.address'), 'phone' => config('kimy.company.phone')],
            );

            User::query()->firstOrCreate(
                ['email' => (string) config('kimy.initial_owner.email')],
                [
                    'company_id' => $company->id,
                    'name' => (string) config('kimy.initial_owner.name'),
                    'password' => $ownerPassword,
                    'role' => UserRole::Owner,
                    'active' => true,
                ],
            );
        });
    }
}
