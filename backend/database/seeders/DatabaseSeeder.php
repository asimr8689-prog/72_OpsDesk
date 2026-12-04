<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $departments = collect(['IT', 'Sales', 'Marketing', 'Finance', 'Operations', 'Human Resources'])
            ->map(fn ($name) => Department::create(['name' => $name, 'description' => "{$name} department"]));

        $categories = collect(['Hardware', 'Software', 'Network', 'Account Access', 'Email', 'Printer', 'Security'])
            ->map(fn ($name) => TicketCategory::create([
                'name' => $name,
                'description' => "{$name} related issues",
                'color' => fake()->hexColor(),
            ]));

        $admin = User::create([
            'name' => 'Ada Admin',
            'email' => 'admin@opsdesk.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'department_id' => $departments->firstWhere('name', 'IT')->id,
            'job_title' => 'IT Director',
        ]);

        $itStaff = collect(['Ian Technician', 'Priya Support', 'Leo Helpdesk'])->map(
            fn ($name) => User::create([
                'name' => $name,
                'email' => strtolower(str_replace(' ', '.', $name)).'@opsdesk.test',
                'password' => Hash::make('password'),
                'role' => 'it_staff',
                'department_id' => $departments->firstWhere('name', 'IT')->id,
                'job_title' => 'IT Support Specialist',
            ])
        );

        $employees = User::factory()
            ->count(12)
            ->sequence(fn ($sequence) => ['department_id' => $departments->random()->id])
            ->create();

        $allStaff = $employees->merge($itStaff)->push($admin);

        // Assets: half assigned, half sitting in stock.
        $assets = Asset::factory()->count(30)->create([
            'department_id' => fn () => $departments->random()->id,
        ]);

        $assets->take(18)->each(function (Asset $asset) use ($employees, $itStaff) {
            $assignee = $employees->concat($itStaff)->random();
            AssetAssignment::create([
                'asset_id' => $asset->id,
                'user_id' => $assignee->id,
                'assigned_by' => $itStaff->random()->id,
                'assigned_at' => now()->subDays(rand(1, 300)),
            ]);
            $asset->update(['status' => 'assigned']);
        });

        // Tickets: a realistic mixed set created by employees, worked by IT staff.
        Ticket::factory()
            ->count(40)
            ->create()
            ->each(function (Ticket $ticket) use ($employees, $itStaff, $departments) {
                $creator = $employees->random();
                $data = [
                    'created_by' => $creator->id,
                    'department_id' => $creator->department_id,
                ];

                if (in_array($ticket->status, ['in_progress', 'on_hold', 'resolved', 'closed'])) {
                    $data['assigned_to'] = $itStaff->random()->id;
                }
                if (in_array($ticket->status, ['resolved', 'closed'])) {
                    $data['resolved_at'] = now()->subDays(rand(0, 60));
                }

                $ticket->update($data);

                if (rand(0, 1)) {
                    $ticket->comments()->create([
                        'user_id' => $data['assigned_to'] ?? $itStaff->random()->id,
                        'body' => fake()->sentence(12),
                        'is_internal' => (bool) rand(0, 1),
                    ]);
                }
            });

        $this->command->info('Demo data seeded. Login as admin@opsdesk.test / password');
    }
}
