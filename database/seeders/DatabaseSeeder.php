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
                'phone' => '(269) 555-0183',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@baskethollowupick.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(269) 555-0183',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'orchard@baskethollowupick.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(269) 555-0183',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Baskethollow U-Pick',
            'company_phone' => '(269) 555-0183',
            'company_email' => 'hello@baskethollowupick.example',
            'whatsapp' => '12695550183',
            'service_area' => 'South Haven, Saugatuck, Holland & western Michigan day trips',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Berry Flat (empty)', 'sku' => 'CNT-FLAT', 'category' => 'supplies', 'unit_cost' => 0.4, 'unit_price' => 1.5, 'stock_qty' => 500],
            ['name' => 'Strawberry Flat Fill', 'sku' => 'FR-STR-FLAT', 'category' => 'product', 'unit_cost' => 3.0, 'unit_price' => 18.0, 'stock_qty' => 999],
            ['name' => 'Blueberry Pound', 'sku' => 'FR-BLU-LB', 'category' => 'product', 'unit_cost' => 1.2, 'unit_price' => 5.5, 'stock_qty' => 999],
            ['name' => 'Cherry Pound', 'sku' => 'FR-CHR-LB', 'category' => 'product', 'unit_cost' => 1.5, 'unit_price' => 6.5, 'stock_qty' => 999],
            ['name' => 'Peach Pound', 'sku' => 'FR-PCH-LB', 'category' => 'product', 'unit_cost' => 1.0, 'unit_price' => 4.0, 'stock_qty' => 999],
            ['name' => 'Apple Peck', 'sku' => 'FR-APL-PK', 'category' => 'product', 'unit_cost' => 4.0, 'unit_price' => 16.0, 'stock_qty' => 200],
            ['name' => 'Group Booking Deposit', 'sku' => 'GRP-DEP', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 50.0, 'stock_qty' => 999],
            ['name' => 'Wagon Cart Loaner', 'sku' => 'EQ-CART', 'category' => 'equipment', 'unit_cost' => 1.0, 'unit_price' => 5.0, 'stock_qty' => 35],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Ruiz', 'email' => 'elena@example.com', 'phone' => '(269) 555-3301', 'company' => null, 'city' => 'South Haven', 'state' => 'MI', 'zip' => '49090', 'address' => '300 Broadway'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@hollandpta.org', 'phone' => '(269) 555-3310', 'company' => 'Holland PTA', 'city' => 'Holland', 'state' => 'MI', 'zip' => '49423', 'address' => '90 River Ave'],
            ['name' => 'Priya Nair', 'email' => 'ops@saugatuckinns.com', 'phone' => '(269) 555-3399', 'company' => 'Saugatuck Inns', 'city' => 'Saugatuck', 'state' => 'MI', 'zip' => '49453', 'address' => '20 Culver St'],
            ['name' => 'Jonah Pike', 'email' => 'jonah.pike@example.com', 'phone' => '(269) 555-3188', 'company' => null, 'city' => 'Fennville', 'state' => 'MI', 'zip' => '49408', 'address' => '110 Main St'],
            ['name' => 'Grace Kim', 'email' => 'grace@lakeshoremarket.org', 'phone' => '(269) 555-3177', 'company' => 'Lakeshore Market', 'city' => 'Benton Harbor', 'state' => 'MI', 'zip' => '49022', 'address' => '450 Pipestone'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Strawberry Saturday — Ruiz family', 'service_type' => 'strawberry', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 96],
            ['customer' => 1, 'title' => 'Group day — Holland PTA', 'service_type' => 'group', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 520],
            ['customer' => 2, 'title' => 'Blueberry week — open rows', 'service_type' => 'blueberry', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Apple peck — Lakeshore Market', 'service_type' => 'apple', 'status' => 'completed', 'sq_ft' => 30, 'quoted_amount' => 480, 'final_amount' => 470],
            ['customer' => 4, 'title' => 'Cherry window — day trip', 'service_type' => 'cherry', 'status' => 'invoiced', 'sq_ft' => 18, 'quoted_amount' => 117, 'final_amount' => 110],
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
                    'notes' => 'Seeded demo job for Baskethollow ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2) : 0,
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
            ['title' => 'Group arrival — Holland PTA'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'group',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Market pickup — apple pecks'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'apple',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Read Our Morning Field Map',
                'excerpt' => 'Open rows, muddy lanes, and variety notes before you drive.',
                'cover' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1200&q=80',
                'body' => "Baskethollow posts which blocks are ripe and which lanes need boots so day-trippers waste less time at the gate.",
            ],
            [
                'title' => 'Berry Flats vs Weight Rules',
                'excerpt' => 'Know the checkout unit before you fill containers.',
                'cover' => 'https://images.unsplash.com/photo-1601004890684-d8cbf643f5f2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Strawberries usually check out by flat; blueberries and cherries often by pound. Gate staff explain the day's rule.",
            ],
            [
                'title' => 'Gentle Peach Picking Etiquette',
                'excerpt' => 'Cradle fruit, never shake limbs.',
                'cover' => 'https://images.unsplash.com/photo-1498557850523-fd3d11862cc4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Soft fruit bruises in the basket if trees are shaken. We post reminders at peach row entrances.",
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
            ['category' => 'issues', 'title' => 'Open strawberry rows picked out by noon', 'body' => "1. Open next ripe bed.
2. Update morning map.
3. Offer blueberry alternative if in season.
4. Note sell-out time."],
            ['category' => 'issues', 'title' => 'Group arrives without chaperone ratio', 'body' => "Hold weigh-out, assign staff escort if available, document on the group job."],
            ['category' => 'guides', 'title' => 'Guest prep for u-pick day', 'body' => "1. Check morning map.
2. Bring sun protection.
3. Wear closed shoes.
4. Bring coolers for the drive home."],
            ['category' => 'guides', 'title' => 'From gate to checkout', 'body' => "Map.
Container.
Pick.
Weigh.
Pay.
Cool."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests/groups.
2. Create a pick-day job.
3. Schedule group arrivals.
4. Track flats and fruit SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: pick days, inventory, invoices, scheduling.
Staff: field and checkout records."],
            ['category' => 'troubleshoot', 'title' => 'Flat stock zero but shed has containers', 'body' => "Return loaned flats from open jobs. Adjust after physical count."],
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
