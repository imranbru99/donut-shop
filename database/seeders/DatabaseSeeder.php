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
                'phone' => '(312) 555-0123',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@glazehook.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0123',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'kitchen@glazehook.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0123',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Glazehook Donuts',
            'company_phone' => '(312) 555-0123',
            'company_email' => 'hello@glazehook.example',
            'whatsapp' => '13125550123',
            'service_area' => 'Chicago, Logan Square, Wicker Park & Cook County',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Classic Glazed Dozen', 'sku' => 'DN-GLZ-12', 'category' => 'finished', 'unit_cost' => 6, 'unit_price' => 16, 'stock_qty' => 80],
            ['name' => 'Filled Specialty Dozen', 'sku' => 'DN-FIL-12', 'category' => 'finished', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 50],
            ['name' => 'Catering Assortment Box', 'sku' => 'DN-CAT-24', 'category' => 'finished', 'unit_cost' => 14, 'unit_price' => 38, 'stock_qty' => 40],
            ['name' => 'Wholesale Tray (50)', 'sku' => 'DN-WH-50', 'category' => 'finished', 'unit_cost' => 28, 'unit_price' => 75, 'stock_qty' => 25],
            ['name' => 'Flour 50lb', 'sku' => 'RAW-FLR-50', 'category' => 'raw', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Glaze Mix (lb)', 'sku' => 'RAW-GLZ-1', 'category' => 'raw', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 100],
            ['name' => 'Custom Glaze Setup', 'sku' => 'SVC-GLZ-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Pop-Up Staff Hour', 'sku' => 'SVC-POP-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@loganoffice.example', 'phone' => '(312) 555-3301', 'company' => 'Logan Office Collective', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60647', 'address' => '2400 N Milwaukee'],
            ['name' => 'Luis Ortega', 'email' => 'ops@wickercafe.example', 'phone' => '(312) 555-3310', 'company' => 'Wicker Cafe', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60622', 'address' => '1600 N Damen'],
            ['name' => 'Harper Quinn', 'email' => 'harper@cookcoevents.example', 'phone' => '(312) 555-3399', 'company' => 'Cook Co Events', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '200 E Randolph'],
            ['name' => 'Dev Patel', 'email' => 'dev@rivernorthhq.example', 'phone' => '(312) 555-3188', 'company' => 'River North HQ', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60654', 'address' => '400 W Chicago'],
            ['name' => 'Nina Brooks', 'email' => 'nina@example.com', 'phone' => '(312) 555-3177', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2200 N Lincoln'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Catering — Logan Office', 'service_type' => 'catering', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 304],
            ['customer' => 1, 'title' => 'Wholesale trays — Wicker Cafe', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 10, 'quoted_amount' => 750],
            ['customer' => 2, 'title' => 'Custom glaze — Cook Co Events', 'service_type' => 'custom', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 420],
            ['customer' => 3, 'title' => 'Standing order — River North', 'service_type' => 'standing', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 960, 'final_amount' => 960],
            ['customer' => 4, 'title' => 'Pop-up — Nina block party', 'service_type' => 'popup', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 380, 'final_amount' => 380],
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
                    'notes' => 'Seeded demo job for Glazehook ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Fry window — Logan catering'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'fry',
                'starts_at' => now()->addDays(1)->setTime(5, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Custom glaze sample — Cook Co'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'custom',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Schedule Fry Windows',
                'excerpt' => 'Windows beat wishful sell-outs.',
                'cover' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Glazehook maps yeast proof against pickup times so catering stays honest.",
            ],
            [
                'title' => 'Reading an Allergen Card',
                'excerpt' => 'Clarity for offices.',
                'cover' => 'https://images.unsplash.com/photo-1576618148400-f54bed99fcfd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every box lists glaze and nut notes so buyers can share confidently.",
            ],
            [
                'title' => 'Standing Orders Without Stale Trays',
                'excerpt' => 'Freshness is the product.',
                'cover' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We book trays against office open — not just when the fryer is free.",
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
            ['category' => 'issues', 'title' => 'Glaze set too soft for transport', 'body' => "1. Check humidity notes.
2. Hold delivery.
3. Re-glaze or switch to a firmer profile.
4. Log CAPA."],
            ['category' => 'issues', 'title' => 'Catering box short on count', 'body' => "Photo the box, open a ticket, and we credit or remake from the order record."],
            ['category' => 'guides', 'title' => 'Prep checklist before fry day', 'body' => "1. Confirm flour and glaze stock.
2. Sanitize trays.
3. Verify allergen cards.
4. Book delivery capacity."],
            ['category' => 'guides', 'title' => 'From sample glaze to catering box', 'body' => "Sample.
Approve.
Scale fry.
Box.
Invoice.
Deliver."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add cafe and office accounts.
2. Create a bake job.
3. Schedule fry windows.
4. Track flour, glaze, trays.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bake jobs, inventory, invoices, scheduling.
Staff: fry notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Tray inventory shows zero mid-morning', 'body' => "Return empties from completed jobs. Adjust after physical count. Check open standing orders."],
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
