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
                'phone' => '(828) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@riverbendpaddle.com'],
            [
                'name' => 'Willow Hart',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shuttle@riverbendpaddle.com'],
            [
                'name' => 'Ben Carter',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverbend Paddle Co.',
            'company_phone' => '(828) 555-0174',
            'company_email' => 'hello@riverbendpaddle.com',
            'whatsapp' => '18285550174',
            'service_area' => 'Asheville, French Broad River & Western North Carolina',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Solo Kayak Day Rental', 'sku' => 'KC-SOLO-1', 'category' => 'rental', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Tandem Kayak Day Rental', 'sku' => 'KC-TAN-1', 'category' => 'rental', 'unit_cost' => 24, 'unit_price' => 75, 'stock_qty' => 22],
            ['name' => 'Canoe Day Rental', 'sku' => 'KC-CAN-1', 'category' => 'rental', 'unit_cost' => 22, 'unit_price' => 70, 'stock_qty' => 18],
            ['name' => 'Shuttle Seat', 'sku' => 'KC-SH-1', 'category' => 'shuttle', 'unit_cost' => 8, 'unit_price' => 20, 'stock_qty' => 999],
            ['name' => 'Sunset Paddle Package', 'sku' => 'KC-SS-1', 'category' => 'rental', 'unit_cost' => 30, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'PFD Day Use', 'sku' => 'KC-PFD-1', 'category' => 'gear', 'unit_cost' => 2, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'Dry Bag Rental', 'sku' => 'KC-DRY-1', 'category' => 'gear', 'unit_cost' => 3, 'unit_price' => 12, 'stock_qty' => 35],
            ['name' => 'Group Outing Block', 'sku' => 'KC-GRP-1', 'category' => 'rental', 'unit_cost' => 150, 'unit_price' => 480, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Moss', 'email' => 'elena@example.com', 'phone' => '(828) 555-3301', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '40 Patton Ave'],
            ['name' => 'Chris Lang', 'email' => 'chris@blueridgehr.com', 'phone' => '(828) 555-3310', 'company' => 'Blue Ridge HR Retreats', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28806', 'address' => '200 Haywood St'],
            ['name' => 'Priya Shah', 'email' => 'priya.shah@example.com', 'phone' => '(828) 555-3399', 'company' => null, 'city' => 'Weaverville', 'state' => 'NC', 'zip' => '28787', 'address' => '15 Main St'],
            ['name' => 'Tom Reeves', 'email' => 'tom@frenchbroadinn.com', 'phone' => '(828) 555-3188', 'company' => 'French Broad Inn', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28804', 'address' => '100 Riverside Dr'],
            ['name' => 'Ava Brooks', 'email' => 'ava.brooks@example.com', 'phone' => '(704) 555-3177', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '300 S Tryon St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Solo kayak — morning scenic', 'service_type' => 'solo', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 55],
            ['customer' => 1, 'title' => 'Corporate group — 8 kayaks + shuttle', 'service_type' => 'group', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Tandem + canoe family afternoon', 'service_type' => 'tandem', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 200],
            ['customer' => 3, 'title' => 'Sunset paddle — couple', 'service_type' => 'sunset', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 170, 'final_amount' => 170],
            ['customer' => 4, 'title' => 'Shuttle-only for private boats', 'service_type' => 'shuttle', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 80, 'final_amount' => 80],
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
                    'notes' => 'Seeded demo paddle rental for Riverbend ERP. sq_ft stores boat count proxy.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00 / 100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.07, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.07, 2) : 0,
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
            ['title' => 'Put-in brief — Moss solo'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'rental',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Group shuttle — Blue Ridge HR'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'group',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Kayak or Canoe on the French Broad?',
                'excerpt' => 'Stability, gear space, and how Riverbend matches craft to your crew.',
                'cover' => 'https://images.unsplash.com/photo-1544551763-6461baad7495?auto=format&fit=crop&w=1400&q=80',
                'body' => 'Solo kayaks shine for fitness and quiet miles. Canoes win for families, dogs, and coolers. Tandems split the difference for couples.

Tell Riverbend your group mix — we stage the right hulls before you arrive.',
            ],
            [
                'title' => 'Reading River Levels Before You Book',
                'excerpt' => 'USGS gauges, wind, and why we sometimes shift sunset paddles.',
                'cover' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1400&q=80',
                'body' => 'High water changes character fast. Riverbend checks gauges each morning and will reschedule when conditions exceed our recreational window.',
            ],
            [
                'title' => 'What to Pack for an Asheville Paddle',
                'excerpt' => 'Layers, dry bags, footwear, and the one item guests always forget.',
                'cover' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1400&q=80',
                'body' => 'Bring water shoes, a light layer, sunscreen, and a dry bag for phones. We provide PFDs — leave cotton jeans at the hotel.',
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
            ['category' => 'issues', 'title' => 'Guest arrives without closed-toe shoes', 'body' => 'Offer soft rental water shoes if stock allows. Note preference on the customer record for future bookings.'],
            ['category' => 'issues', 'title' => 'Shuttle van running late at take-out', 'body' => 'Radio dispatch, hold paddlers above the ramp, and log delay on the appointment. Adjust next block spacing in Settings.'],
            ['category' => 'guides', 'title' => 'PFD fit checklist', 'body' => 'Zip, tighten straps, lift-test at shoulders, and confirm whistle attached before launch.'],
            ['category' => 'guides', 'title' => 'How Riverbend stages a sunset paddle', 'body' => 'Confirm gauge → brief golden-hour timing → launch → mid-float check → recover before dark → invoice.'],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => 'Login at /admin with admin@example.com / password.
1. Add customers.
2. Create rental jobs.
3. Schedule shuttle appointments.
4. Track boat inventory.
5. Invoice and record payments.
6. Use AI Studio for blog drafts.
7. Update Settings for phone, WhatsApp, tax.'],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => 'Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: riverside records and shuttle updates.'],
            ['category' => 'troubleshoot', 'title' => 'Boat stock shows zero but racks are full', 'body' => 'Check open rentals still holding hulls. Return gear on completed projects. Adjust stock_qty after physical count.'],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => 'Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache.'],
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