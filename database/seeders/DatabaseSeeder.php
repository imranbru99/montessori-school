<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(303) 555-4202',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@casaveramontessori.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-4202',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'guide@casaveramontessori.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-4202',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Casavera Montessori',
            'company_phone' => '(303) 555-4202',
            'company_email' => 'hello@casaveramontessori.example',
            'whatsapp' => '13035554202',
            'service_area' => 'Boulder, Louisville, Lafayette, Longmont & Boulder County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Classroom Observation', 'sku' => 'CSM-OBS', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Montessori Semester Enrollment', 'sku' => 'CSM-ENR', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 6200, 'stock_qty' => 999],
            ['name' => 'Primary Classroom (semester)', 'sku' => 'CSM-PRI', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Elementary Plane (semester)', 'sku' => 'CSM-ELEM', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Parent Education Night', 'sku' => 'CSM-PED', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Summer Montessori Session (week)', 'sku' => 'CSM-SUM', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 385, 'stock_qty' => 999],
            ['name' => 'Practical Life Material Kit', 'sku' => 'CSM-PL', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 45],
            ['name' => 'Student Work Journal Pack', 'sku' => 'CSM-JRNL', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 0, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vasquez', 'email' => 'elena.v@example.com', 'phone' => '(303) 555-9201', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '900 Spruce St'],
            ['name' => 'Boulder Montessori Guild', 'email' => 'guild@bouldermg.example', 'phone' => '(303) 555-9210', 'company' => 'Boulder Montessori Guild', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80301', 'address' => '1500 Pearl St'],
            ['name' => 'Nate Hoffman', 'email' => 'nate.h@example.com', 'phone' => '(303) 555-9299', 'company' => null, 'city' => 'Louisville', 'state' => 'CO', 'zip' => '80027', 'address' => '500 McCaslin Blvd'],
            ['name' => 'Priya Raman', 'email' => 'priya.r@example.com', 'phone' => '(303) 555-9188', 'company' => null, 'city' => 'Lafayette', 'state' => 'CO', 'zip' => '80026', 'address' => '800 S Public Rd'],
            ['name' => 'Front Range Parent Circle', 'email' => 'circle@frontrangepc.example', 'phone' => '(303) 555-9177', 'company' => 'Front Range Parent Circle', 'city' => 'Longmont', 'state' => 'CO', 'zip' => '80501', 'address' => '300 Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Primary enrollment — Vasquez', 'service_type' => 'enroll', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 6200],
            ['customer' => 1, 'title' => 'Observation cohort — Montessori Guild', 'service_type' => 'obs', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Elementary plane — Hoffman', 'service_type' => 'elementary', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Summer session — Raman', 'service_type' => 'summer', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 1540, 'final_amount' => 1540],
            ['customer' => 4, 'title' => 'Parent education — Parent Circle', 'service_type' => 'parent', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 0, 'final_amount' => 0],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Casavera ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Classroom observation — Elena Vasquez'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'observation',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Parent education — Nate Hoffman'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'parent',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(19, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Observations Beat Marketing Brochures',
                'excerpt' => 'Families choose Montessori when they see work in motion.',
                'cover' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Casavera observation mornings end with guide notes families can discuss at home.",
            ],
            [
                'title' => 'Presentation Logs Keep Planes Coherent',
                'excerpt' => 'Without logs, guides repeat or skip critical chains.',
                'cover' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP presentation records show the next lesson each child is ready for.",
            ],
            [
                'title' => 'Summer Sessions That Bridge Planes',
                'excerpt' => 'June themes should respect developmental sequence.',
                'cover' => 'https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Summer material lists sync to fall classroom prep orders.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Child unsettled after plane change', 'body' => "1. Review observation notes with guide.
2. Offer familiar practical life work.
3. Schedule brief parent check-in.
4. Log on enrollment."],
            ['category' => 'issues', 'title' => 'Material kit shortage before presentation', 'body' => "Pull reserve stock; mark maintenance ticket; notify guide with alternate lesson."],
            ['category' => 'guides', 'title' => 'First month in primary classroom', 'body' => "1. Confirm journal pack.
2. Set observation follow-up.
3. Review at-home shelf tips.
4. Enable portal alerts."],
            ['category' => 'guides', 'title' => 'From observation to enrollment', 'body' => "Observation.
Application.
Plane offer.
Deposit.
Orientation.
First work cycle."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add pupils and guardians.
2. Assign planes and guides.
3. Schedule observations.
4. Track material inventory.
5. Invoice semester tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: planes, inventory, invoices, events.
Staff: classroom and observation updates."],
            ['category' => 'troubleshoot', 'title' => 'Journal pack shows zero stock', 'body' => "Recount packs. Check pending enrollment holds. Adjust stock and re-link SKUs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
