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
                'phone' => '(206) 555-0415',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@boundleaf.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0415',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@boundleaf.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0415',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boundleaf Books',
            'company_phone' => '(206) 555-0415',
            'company_email' => 'hello@boundleaf.example',
            'whatsapp' => '12065550415',
            'service_area' => 'Seattle, Bellevue, Ballard & King County',
            'tax_rate' => '10.35',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Hardcover Fiction (featured)', 'sku' => 'BK-HC-1', 'category' => 'retail', 'unit_cost' => 14, 'unit_price' => 28, 'stock_qty' => 40],
            ['name' => 'Trade Paperback', 'sku' => 'BK-PB-2', 'category' => 'retail', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 80],
            ['name' => 'Children\'s Picture Book', 'sku' => 'BK-CH-3', 'category' => 'retail', 'unit_cost' => 7, 'unit_price' => 16, 'stock_qty' => 50],
            ['name' => 'Local Interest Title', 'sku' => 'BK-LOC-4', 'category' => 'retail', 'unit_cost' => 10, 'unit_price' => 22, 'stock_qty' => 30],
            ['name' => 'Special Order Fee', 'sku' => 'SVC-SO-1', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Event Ticket', 'sku' => 'SVC-EV-1', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 5, 'stock_qty' => 999],
            ['name' => 'Book Club Kit (8 copies)', 'sku' => 'SVC-CL-1', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Gift Wrap', 'sku' => 'SVC-GW-1', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 4, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Lee', 'email' => 'hannah@example.com', 'phone' => '(206) 555-3301', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98105', 'address' => '4500 University Way'],
            ['name' => 'Marcus Ortiz', 'email' => 'marcus@uwhistory.example', 'phone' => '(206) 555-3310', 'company' => 'UW History Club', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98195', 'address' => '4000 15th Ave NE'],
            ['name' => 'Priya Shah', 'email' => 'priya@bellevue.example', 'phone' => '(206) 555-3399', 'company' => null, 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '200 Bellevue Way'],
            ['name' => 'Chris Nguyen', 'email' => 'ops@ballardpta.example', 'phone' => '(206) 555-3188', 'company' => 'Ballard PTA', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98107', 'address' => '2000 NW Market'],
            ['name' => 'Elena Brooks', 'email' => 'elena@example.com', 'phone' => '(206) 555-3177', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98103', 'address' => '4000 Wallingford Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Special order — debut hardcover', 'service_type' => 'special', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 28],
            ['customer' => 1, 'title' => 'Author night — 80 seats', 'service_type' => 'event', 'status' => 'in_progress', 'sq_ft' => 80, 'quoted_amount' => 400],
            ['customer' => 2, 'title' => 'Book club kit — Ortiz', 'service_type' => 'club', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 140],
            ['customer' => 3, 'title' => 'School bulk — Ballard PTA', 'service_type' => 'school', 'status' => 'completed', 'sq_ft' => 120, 'quoted_amount' => 2160, 'final_amount' => 2160],
            ['customer' => 4, 'title' => 'Gift wrap batch — Brooks', 'service_type' => 'wrap', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 24, 'final_amount' => 24],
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
                    'notes' => 'Seeded demo job for Boundleaf ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.35/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.35/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.35/100), 2) : 0,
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
            ['title' => 'Special order pickup — Hannah Lee'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'special',
                'starts_at' => now()->addDays(1)->setTime(12, 0),
                'ends_at' => now()->addDays(1)->setTime(13, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Event setup — UW History Club'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'event',
                'starts_at' => now()->addDays(2)->setTime(17, 0),
                'ends_at' => now()->addDays(2)->setTime(19, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Special Orders Actually Work',
                'excerpt' => 'Publisher ETA, holds, and when we call you.',
                'cover' => 'https://images.unsplash.com/photo-1456513080405-487762adb570?auto=format&fit=crop&w=1200&q=80',
                'body' => "Boundleaf puts the ETA on your order so the wait is visible.",
            ],
            [
                'title' => 'Building a Book Club Kit Without Chaos',
                'excerpt' => 'Same ISBN, enough copies, discussion notes.',
                'cover' => 'https://images.unsplash.com/photo-1476275466078-4007374efbbe?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kits prevent the eight-edition scramble the night before.",
            ],
            [
                'title' => 'Why Indie Shelves Still Matter',
                'excerpt' => 'Staff picks beat endless scroll.',
                'cover' => 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our sections are written by people who read the stock.",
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
            ['category' => 'issues', 'title' => 'Hold not on shelf at pickup', 'body' => "Check the order record; we may have a delayed carton — we SMS on arrival."],
            ['category' => 'issues', 'title' => 'Event sold out but seats empty', 'body' => "No-shows happen; waitlist releases 15 minutes before start."],
            ['category' => 'guides', 'title' => 'Placing a school bulk order', 'body' => "Send ISBN list, quantities, and delivery window. We invoice PTAs cleanly."],
            ['category' => 'guides', 'title' => 'From special order to pickup', 'body' => "Request.
Publisher confirm.
Receive.
Hold shelf.
Pickup SMS."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a special order or event.
3. Schedule events.
4. Track title inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, events.
Staff: counter and appointments."],
            ['category' => 'troubleshoot', 'title' => 'ISBN stock mismatch', 'body' => "Recount shelf; adjust stock_qty; clear stale holds."],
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
