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
                'phone' => '(813) 555-0319',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@shieldroot.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(813) 555-0319',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tech@shieldroot.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(813) 555-0319',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Shieldroot Pest Control',
            'company_phone' => '(813) 555-0319',
            'company_email' => 'hello@shieldroot.example',
            'whatsapp' => '18135550319',
            'service_area' => 'Tampa, St. Petersburg, Clearwater & South Shore',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Exterior Barrier Concentrate', 'sku' => 'PEST-EXT-1', 'category' => 'chemicals', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Interior Gel Tubes', 'sku' => 'PEST-GEL', 'category' => 'chemicals', 'unit_cost' => 14, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Rodent Station', 'sku' => 'ROD-STAT', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 100],
            ['name' => 'Bait Blocks (box)', 'sku' => 'ROD-BAIT', 'category' => 'chemicals', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Wasp Nest Kit', 'sku' => 'WASP-KIT', 'category' => 'supplies', 'unit_cost' => 16, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Quarterly Visit', 'sku' => 'SVC-QTR', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 135, 'stock_qty' => 999],
            ['name' => 'Rodent Exclusion Visit', 'sku' => 'SVC-ROD', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Termite Inspection', 'sku' => 'SVC-TERM', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 175, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Luis Mendoza', 'email' => 'luis@southtampahomes.example', 'phone' => '(813) 555-9101', 'company' => null, 'city' => 'Tampa', 'state' => 'FL', 'zip' => '33629', 'address' => '4200 W San Miguel St'],
            ['name' => 'Karen White', 'email' => 'karen@stpetepm.example', 'phone' => '(727) 555-9110', 'company' => 'St Pete PM Co', 'city' => 'St. Petersburg', 'state' => 'FL', 'zip' => '33701', 'address' => '200 Central Ave'],
            ['name' => 'Noah Park', 'email' => 'noah@clearwaterflats.example', 'phone' => '(727) 555-9199', 'company' => 'Clearwater Flats', 'city' => 'Clearwater', 'state' => 'FL', 'zip' => '33755', 'address' => '600 Cleveland St'],
            ['name' => 'Elena Vargas', 'email' => 'elena@southshore.example', 'phone' => '(813) 555-9188', 'company' => null, 'city' => 'Apollo Beach', 'state' => 'FL', 'zip' => '33572', 'address' => '6400 US-41'],
            ['name' => 'James Okonkwo', 'email' => 'james@tampaipm.example', 'phone' => '(813) 555-9177', 'company' => 'Bay Kitchen Group', 'city' => 'Tampa', 'state' => 'FL', 'zip' => '33607', 'address' => '3400 W Kennedy Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Quarterly barrier — South Tampa', 'service_type' => 'quarterly', 'status' => 'scheduled', 'sq_ft' => 2200, 'quoted_amount' => 135],
            ['customer' => 1, 'title' => 'Rodent exclusion — St Pete duplex', 'service_type' => 'rodent', 'status' => 'in_progress', 'sq_ft' => 1800, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Wasp nest — Clearwater eaves', 'service_type' => 'wasp', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 160],
            ['customer' => 3, 'title' => 'Interior follow-up — Apollo Beach', 'service_type' => 'interior', 'status' => 'completed', 'sq_ft' => 2100, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'Kitchen IPM — Bay Kitchen', 'service_type' => 'ipm', 'status' => 'invoiced', 'sq_ft' => 2400, 'quoted_amount' => 220, 'final_amount' => 220],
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
                    'notes' => 'Seeded demo job for Shieldroot ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2) : 0,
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
            ['title' => 'Rodent map — St Pete duplex'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'inspection',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Quarterly spray — South Tampa'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'treatment',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Quarterly Beats Panic Sprays',
                'excerpt' => 'Cadence keeps pressure down.',
                'cover' => 'https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1200&q=80',
                'body' => "Shieldroot renews exterior barriers on schedule so activity does not rebound unnoticed.",
            ],
            [
                'title' => 'Rodent Exclusion Before Bait',
                'excerpt' => 'Seal the gaps.',
                'cover' => 'https://images.unsplash.com/photo-1584622781867-64310d961c86?auto=format&fit=crop&w=1200&q=80',
                'body' => "Stations work better when entry points are mapped and closed.",
            ],
            [
                'title' => 'What Goes on a Treatment Ticket',
                'excerpt' => 'Products and next due dates.',
                'cover' => 'https://images.unsplash.com/photo-1632935254449-e999e5f4c1c0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every visit logs materials so owners and auditors see a clear history.",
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
            ['category' => 'issues', 'title' => 'Activity returns two weeks after spray', 'body' => "1. Recheck entry points.
2. Review product notes.
3. Schedule interior follow-up.
4. Update plan cadence."],
            ['category' => 'issues', 'title' => 'Pet-sensitive household', 'body' => "Use labeled products, ventilate per label, and note pet timing on the ticket."],
            ['category' => 'guides', 'title' => 'Truck chemical count', 'body' => "1. Scan concentrates.
2. Restock gels.
3. Count stations.
4. Sync due plans."],
            ['category' => 'guides', 'title' => 'From inspection to plan', 'body' => "Inspect.
Quote.
Treat.
Map stations.
Set next due.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create treatment jobs.
3. Schedule visits.
4. Track inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: treatment notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Station inventory at zero', 'body' => "Restock warehouse. Adjust after count. Check open rodent jobs."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
