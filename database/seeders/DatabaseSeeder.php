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
                'phone' => '(612) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@coldstackarchive.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'vault@coldstackarchive.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Coldstack Archive',
            'company_phone' => '(612) 555-0191',
            'company_email' => 'hello@coldstackarchive.example',
            'whatsapp' => '16125550191',
            'service_area' => 'Minneapolis, St. Paul, Bloomington, Edina & Twin Cities metro',
            'tax_rate' => '8.03',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Vault Slot — Cubic Foot (mo)', 'sku' => 'ARCH-VAULT-CF', 'category' => 'storage', 'unit_cost' => 3.5, 'unit_price' => 9.5, 'stock_qty' => 999],
            ['name' => 'Accession Lot Intake', 'sku' => 'ARCH-ACC', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 80],
            ['name' => 'Finding Aid Stub Pack', 'sku' => 'ARCH-FAID', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 40],
            ['name' => 'Vault Retrieval — Standard', 'sku' => 'ARCH-RET', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 100],
            ['name' => 'Digital Handoff — Per Box', 'sku' => 'ARCH-DIG', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 60],
            ['name' => 'Climate Audit Visit', 'sku' => 'ARCH-CLIM', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 380, 'stock_qty' => 30],
            ['name' => 'Retention Plan Workshop', 'sku' => 'ARCH-RETN', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 520, 'stock_qty' => 25],
            ['name' => 'Deaccession Coordination', 'sku' => 'ARCH-DEACC', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 240, 'stock_qty' => 35],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@northloopmuseum.example', 'phone' => '(612) 555-2201', 'company' => 'North Loop Heritage Museum', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '200 N 1st St'],
            ['name' => 'Carl Jensen', 'email' => 'carl@twinrivermed.example', 'phone' => '(612) 555-2210', 'company' => 'Twin River Medical Archives', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55454', 'address' => '2450 Riverside Ave'],
            ['name' => 'Maya Olson', 'email' => 'maya@stpaularts.org', 'phone' => '(651) 555-2299', 'company' => 'St. Paul Arts Collective', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '75 W 5th St'],
            ['name' => 'Drew Keller', 'email' => 'drew.keller@example.com', 'phone' => '(952) 555-2288', 'company' => null, 'city' => 'Edina', 'state' => 'MN', 'zip' => '55435', 'address' => '4801 W 50th St'],
            ['name' => 'Ingrid Vo', 'email' => 'ingrid@bloomingtonfirm.example', 'phone' => '(952) 555-2277', 'company' => 'Bloomington Counsel PLLC', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '7900 Xerxes Ave S'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Accession — Museum photo series', 'service_type' => 'accession', 'status' => 'scheduled', 'sq_ft' => 42, 'quoted_amount' => 5040],
            ['customer' => 1, 'title' => 'Vault expand — Twin River charts', 'service_type' => 'vault', 'status' => 'in_progress', 'sq_ft' => 180, 'quoted_amount' => 17100],
            ['customer' => 2, 'title' => 'Retention plan — St. Paul Arts', 'service_type' => 'retention', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 5200],
            ['customer' => 3, 'title' => 'Digital handoff — Keller estate papers', 'service_type' => 'digital', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 760, 'final_amount' => 740],
            ['customer' => 4, 'title' => 'Deaccession — Bloomington closed files', 'service_type' => 'deaccession', 'status' => 'invoiced', 'sq_ft' => 30, 'quoted_amount' => 2400, 'final_amount' => 2400],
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
                    'notes' => 'Seeded demo job for Coldstack ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.03/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2) : 0,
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
            ['title' => 'Vault walkthrough — North Loop Museum'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Climate audit — Twin River vault B'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'site',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Climate Logs Belong on the Lot',
                'excerpt' => 'A vault without checks is a hope.',
                'cover' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Coldstack attaches humidity and temperature notes to each zone so accession stays honest.",
            ],
            [
                'title' => 'Finding Aids That Survive Staff Turnover',
                'excerpt' => 'Stub aids beat tribal knowledge.',
                'cover' => 'https://images.unsplash.com/photo-1568992687947-868a62a9f521?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every lot gets creator, date range, and restrictions before it hits the shelf.",
            ],
            [
                'title' => 'Digital Handoff Without Emptying Shelves',
                'excerpt' => 'Scan the priority series first.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "We digitize what researchers need now and leave the rest accessioned.",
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
            ['category' => 'issues', 'title' => 'Vault humidity out of range', 'body' => "1. Log climate exception.
2. Move sensitive lots if needed.
3. Schedule HVAC check.
4. Note on vault zone card."],
            ['category' => 'issues', 'title' => 'Accession stub missing restrictions', 'body' => "Pause shelving, confirm with client, update finding aid, reprint labels."],
            ['category' => 'guides', 'title' => 'Preparing a Twin Cities collection for Coldstack', 'body' => "1. Group by series.
2. Note restrictions.
3. Estimate cubic feet.
4. Book accession window."],
            ['category' => 'guides', 'title' => 'From accession to first vault pull', 'body' => "Intake.
Finding aid.
Slot.
Climate check.
Test retrieval.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add institutions.
2. Create an archive job.
3. Schedule accession.
4. Track vault inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: vault notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Vault capacity SKU looks full', 'body' => "Reconcile cubic feet after accession. Adjust after moves. Check open jobs holding provisional lots."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
