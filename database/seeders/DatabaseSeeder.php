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
                'phone' => '(617) 555-0963',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pathlanevet.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0963',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'lab@pathlanevet.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0963',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pathlane Vet Diagnostics',
            'company_phone' => '(617) 555-0963',
            'company_email' => 'hello@pathlanevet.example',
            'whatsapp' => '16175550963',
            'service_area' => 'Boston, Cambridge, Quincy & Metro Massachusetts',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Chemistry Panel', 'sku' => 'PL-CHEM', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 72, 'stock_qty' => 999],
            ['name' => 'Hematology Panel', 'sku' => 'PL-HEME', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 58, 'stock_qty' => 999],
            ['name' => 'Cytology Review', 'sku' => 'PL-CYTO', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Histopathology Case', 'sku' => 'PL-HIST', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'STAT Chemistry Bundle', 'sku' => 'PL-STAT', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Courier Stop Fee', 'sku' => 'PL-COUR', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 999],
            ['name' => 'Vacutainer Pack', 'sku' => 'PL-TUBE', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Slide Box Pack', 'sku' => 'PL-SLIDE', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 0, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lila Grant', 'email' => 'lila@harborvet.example', 'phone' => '(617) 555-3601', 'company' => 'Harbor Vet Clinic', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02111', 'address' => '75 Kneeland St'],
            ['name' => 'Omar Diaz', 'email' => 'omar@cambridgepaw.example', 'phone' => '(617) 555-3610', 'company' => 'Cambridge Paw Care', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '100 Mass Ave'],
            ['name' => 'Beth Young', 'email' => 'beth@quincyvet.example', 'phone' => '(617) 555-3699', 'company' => 'Quincy Vet Group', 'city' => 'Quincy', 'state' => 'MA', 'zip' => '02169', 'address' => '400 Hancock St'],
            ['name' => 'Chris Ng', 'email' => 'chris.ng@example.com', 'phone' => '(617) 555-3188', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '200 Boylston St'],
            ['name' => 'Sofia Reyes', 'email' => 'sofia@metromasslab.example', 'phone' => '(617) 555-3177', 'company' => 'Metro Mass Clinic Net', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02114', 'address' => '55 Fruit St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Chemistry panel - Harbor Vet', 'service_type' => 'chem', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 864],
            ['customer' => 1, 'title' => 'STAT path - Cambridge Paw', 'service_type' => 'stat', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 440],
            ['customer' => 2, 'title' => 'Histo case - Quincy Vet', 'service_type' => 'histo', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 420],
            ['customer' => 3, 'title' => 'Cytology - Ng', 'service_type' => 'cyto', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 125, 'final_amount' => 125],
            ['customer' => 4, 'title' => 'Courier route - Metro Mass Net', 'service_type' => 'courier', 'status' => 'invoiced', 'sq_ft' => 28, 'quoted_amount' => 784, 'final_amount' => 784],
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
                    'notes' => 'Seeded demo job for Pathlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'Courier - Harbor Vet'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'courier',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'STAT - Cambridge Paw'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'stat',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Accessions Need Panel Codes on the Draw Note',
                'excerpt' => 'A unlabeled tube creates delay.',
                'cover' => 'https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pathlane keeps panel codes and TAT on one Boston accession board.",
            ],
            [
                'title' => 'STAT Pathways Belong Beside the Courier Stop',
                'excerpt' => 'A sticky note is not a priority route.',
                'cover' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1200&q=80',
                'body' => "STAT jobs attach courier priority before clinician alerts.",
            ],
            [
                'title' => 'Clinic Report Alerts Should Not Wait for a Portal Chase',
                'excerpt' => 'Clinics need sign-out fast.',
                'cover' => 'https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1200&q=80',
                'body' => "Accession jobs flag when the clinic needs the PDF.",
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
            ['category' => 'issues', 'title' => 'Clinic cannot see STAT TAT', 'body' => "Open the STAT job, publish expected window, and alert the clinician."],
            ['category' => 'issues', 'title' => 'Courier stop missing chain-of-custody', 'body' => "Pull the courier job, confirm handoff, then close the stop."],
            ['category' => 'guides', 'title' => 'First clinic onboarding checklist', 'body' => "1. Share draw protocols.
2. List STAT contacts.
3. Confirm courier window.
4. Test report delivery."],
            ['category' => 'guides', 'title' => 'From draw to report', 'body' => "Draw.
Accession.
Panel or STAT.
Sign-out.
Clinic alert.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clinic accounts.
2. Create accessions.
3. Schedule courier stops.
4. Track tube inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: accessions, inventory, invoices, courier.
Staff: accession desk and route status."],
            ['category' => 'troubleshoot', 'title' => 'Vacutainer inventory shows zero mid-route day', 'body' => "Reconcile issued packs against open courier jobs, restock, and pause add-ons until counts match."],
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
    }
}
