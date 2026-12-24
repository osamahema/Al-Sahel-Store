<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['إلكترونيات', 'ملابس', 'إكسسوارات'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        if (config('admin.email') && config('admin.password')) {
            User::firstOrNew(['email' => config('admin.email')])
                ->forceFill([
                    'name' => 'المدير',
                    'password' => config('admin.password'),
                    'is_admin' => true,
                ])
                ->save();
        }
    }
}
