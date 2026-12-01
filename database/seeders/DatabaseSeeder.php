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
                'phone' => '(860) 555-4401',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ashcroftgrammar.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(860) 555-4401',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'registrar@ashcroftgrammar.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(860) 555-4401',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ashcroft Grammar',
            'company_phone' => '(860) 555-4401',
            'company_email' => 'hello@ashcroftgrammar.example',
            'whatsapp' => '18605554401',
            'service_area' => 'Hartford, West Hartford, Glastonbury, Wethersfield & Capitol Region',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Annual Grammar Enrollment', 'sku' => 'AGR-ENR', 'category' => 'service', 'unit_cost' => 48, 'unit_price' => 3850, 'stock_qty' => 999],
            ['name' => 'Entrance Assessment Fee', 'sku' => 'AGR-ASM', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Classics Language Block (term)', 'sku' => 'AGR-CLS', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'House Activity Pack', 'sku' => 'AGR-HSE', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Extracurricular Club Season', 'sku' => 'AGR-CLB', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Founders Day Family Ticket', 'sku' => 'AGR-FDY', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Grammar Blazer & Tie Set', 'sku' => 'AGR-UNI', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 210],
            ['name' => 'Classics Reader Bundle', 'sku' => 'AGR-RDR', 'category' => 'supplies', 'unit_cost' => 32, 'unit_price' => 0, 'stock_qty' => 140],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Whitaker', 'email' => 'helen.whitaker@example.com', 'phone' => '(860) 555-4811', 'company' => null, 'city' => 'Hartford', 'state' => 'CT', 'zip' => '06106', 'address' => '45 Garden St'],
            ['name' => 'Capitol Classics League', 'email' => 'classics@capitolleague.example', 'phone' => '(860) 555-4820', 'company' => 'Capitol Classics League', 'city' => 'West Hartford', 'state' => 'CT', 'zip' => '06107', 'address' => '800 Farmington Ave'],
            ['name' => 'Theo Nguyen', 'email' => 'theo.nguyen@example.com', 'phone' => '(860) 555-4799', 'company' => null, 'city' => 'Glastonbury', 'state' => 'CT', 'zip' => '06033', 'address' => '12 Hebron Ave'],
            ['name' => 'Wethersfield House Boosters', 'email' => 'boosters@wethgrammar.example', 'phone' => '(860) 555-4788', 'company' => 'Wethersfield House Boosters', 'city' => 'Wethersfield', 'state' => 'CT', 'zip' => '06109', 'address' => '200 Silas Deane Hwy'],
            ['name' => 'Bloomfield Learning Guild', 'email' => 'guild@bloomlearn.example', 'phone' => '(860) 555-4777', 'company' => 'Bloomfield Learning Guild', 'city' => 'Bloomfield', 'state' => 'CT', 'zip' => '06002', 'address' => '330 Park Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Entrance assessment — Whitaker', 'service_type' => 'assessment', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 125],
            ['customer' => 1, 'title' => 'Classics block — Capitol League', 'service_type' => 'classics', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 5040],
            ['customer' => 2, 'title' => 'House pack — Wethersfield Boosters', 'service_type' => 'house', 'status' => 'quoted', 'sq_ft' => 28, 'quoted_amount' => 2660],
            ['customer' => 3, 'title' => 'Club season — Nguyen debate', 'service_type' => 'clubs', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 165, 'final_amount' => 165],
            ['customer' => 4, 'title' => 'Founders gala — Learning Guild', 'service_type' => 'events', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 180, 'final_amount' => 180],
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
                    'notes' => 'Seeded demo job for Ashcroft ERP.',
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
            ['title' => 'Entrance briefing — Helen Whitaker'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'briefing',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'House tutor — Theo Nguyen'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'pastoral',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Entrance Briefings Should Explain Houses Early',
                'excerpt' => 'Parents need pastoral context before offers.',
                'cover' => 'https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ashcroft briefings publish house tutor bios alongside assessment calendars.",
            ],
            [
                'title' => 'Classics Blocks Need Shared Rubrics',
                'excerpt' => 'Guardians should see the same standards teachers use.',
                'cover' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP classics rubrics feed term report summaries automatically.",
            ],
            [
                'title' => 'Founders Day RSVP Data Feeds Security Plans',
                'excerpt' => 'Usher counts matter for campus access.',
                'cover' => 'https://images.unsplash.com/photo-1517486807200-07955b1abb9f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Event RSVPs sync volunteer shifts staff see at gate desks.",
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
            ['category' => 'issues', 'title' => 'Learner anxious before entrance paper', 'body' => "1. Confirm extra-time flag.
2. Share quiet-room map.
3. Log guardian contact.
4. Schedule post-paper pastoral chat."],
            ['category' => 'issues', 'title' => 'Grammar blazer size mismatch', 'body' => "Swap uniform SKU; update house roster; charge supply line if applicable."],
            ['category' => 'guides', 'title' => 'First term at grammar school', 'body' => "1. Complete entrance briefing.
2. Confirm house assignment.
3. Register clubs.
4. Save founders-day dates.
5. Review classics pacing online."],
            ['category' => 'guides', 'title' => 'Requesting entrance reassessment', 'body' => "Open assessment desk.
Choose age band.
Confirm accommodations.
Track outcome online."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners and guardians.
2. Assign houses and forms.
3. Schedule briefings and assessments.
4. Track blazers and reader bundles.
5. Invoice fees.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: entrance, houses, clubs, invoices.
Staff: pastoral and event updates."],
            ['category' => 'troubleshoot', 'title' => 'Classics reader bundle low stock', 'body' => "Pause club holds; reorder vendor; notify form heads."],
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
