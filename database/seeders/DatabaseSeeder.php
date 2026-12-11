<?php

namespace Database\Seeders;

use App\Models\FloorPlan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $staffRole = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);

        // Admin user. Set ADMIN_DEFAULT_PASSWORD in Railway to create or reset it.
        $admin = User::firstOrNew([
            'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        ]);
        $defaultAdminPassword = env('ADMIN_DEFAULT_PASSWORD');

        if (filled($defaultAdminPassword)) {
            $admin->password = Hash::make($defaultAdminPassword);
        } elseif (! $admin->exists) {
            throw new \RuntimeException('ADMIN_DEFAULT_PASSWORD must be set before running the database seeder.');
        }

        $admin->name = 'Admin Fashion & F&B Festival';
        $admin->save();
        $admin->assignRole($adminRole);

        // Optional staff account. Staff accounts are limited to the check-in scanner.
        $staffEmail = env('STAFF_EMAIL');
        $staffPassword = env('STAFF_DEFAULT_PASSWORD');

        if (filled($staffEmail) && filled($staffPassword)) {
            $staff = User::firstOrNew(['email' => $staffEmail]);
            $staff->name = 'Staff Check-in';
            $staff->password = Hash::make($staffPassword);
            $staff->save();
            $staff->syncRoles([$staffRole]);
        }

        $defaultFloorPlanImageName = 'floorplan-fashion-fnb-festival-2027.svg';
        $defaultFloorPlanStoragePath = storage_path('app/public/floor-plans/' . $defaultFloorPlanImageName);

        if (! is_dir(dirname($defaultFloorPlanStoragePath))) {
            mkdir(dirname($defaultFloorPlanStoragePath), 0777, true);
        }

        if (file_exists(public_path('images/' . $defaultFloorPlanImageName)) && ! file_exists($defaultFloorPlanStoragePath)) {
            copy(public_path('images/' . $defaultFloorPlanImageName), $defaultFloorPlanStoragePath);
        }

        FloorPlan::query()
            ->whereIn('image', [
                'floor-plans/floorplan-indo-restorasi-expo-2026.png',
                'floor-plans/floorplan-fashion-fnb-expo-2026.svg',
            ])
            ->update([
                'image' => 'floor-plans/' . $defaultFloorPlanImageName,
                'title' => 'Fashion & F&B Festival 2027',
            ]);

        FloorPlan::query()
            ->where('image', 'floor-plans/' . $defaultFloorPlanImageName)
            ->update(['title' => 'Fashion & F&B Festival 2027']);

        if (FloorPlan::count() === 0) {
            FloorPlan::create([
                'title' => 'Fashion & F&B Festival 2027',
                'image' => 'floor-plans/' . $defaultFloorPlanImageName,
                'is_active' => true,
            ]);
        }

        $this->call(FestivalEventSeeder::class);
        $this->call(SponsorSeeder::class);
    }
}
