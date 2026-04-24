<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Task;
use App\Models\ActivityNote;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default User
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'sales@crm.test',
            'password' => Hash::make('password'),
        ]);

        // Companies
        $companies = [
            Company::create(['name' => 'Acme Corp', 'industry' => 'Software', 'website' => 'https://acme.test', 'phone' => '555-0100', 'address' => '123 Acme Way']),
            Company::create(['name' => 'Globex', 'industry' => 'Manufacturing', 'website' => 'https://globex.test', 'phone' => '555-0200', 'address' => '456 Globex Blvd']),
            Company::create(['name' => 'Initech', 'industry' => 'Technology', 'website' => 'https://initech.test', 'phone' => '555-0300', 'address' => '789 Initech Rd']),
        ];

        // Contacts
        $contacts = [];
        foreach ($companies as $comp) {
            $contacts[] = Contact::create([
                'company_id' => $comp->id,
                'first_name' => 'John',
                'last_name' => 'Doe ' . rand(1, 100),
                'email' => "contact" . rand(1, 1000) . "@" . strtolower(str_replace(' ', '', $comp->name)) . ".test",
                'phone' => '555-100' . rand(0, 9),
                'job_title' => 'Director',
                'status' => 'Active',
            ]);
            $contacts[] = Contact::create([
                'company_id' => $comp->id,
                'first_name' => 'Jane',
                'last_name' => 'Smith ' . rand(1, 100),
                'email' => "jane" . rand(1, 1000) . "@" . strtolower(str_replace(' ', '', $comp->name)) . ".test",
                'job_title' => 'Manager',
                'status' => 'Lead',
            ]);
        }

        // Deals
        $stages = ['Lead', 'Contacted', 'Proposal Made', 'Negotiation', 'Won', 'Lost'];
        $deals = [];
        foreach ($contacts as $contact) {
            $deals[] = Deal::create([
                'contact_id' => $contact->id,
                'company_id' => $contact->company_id,
                'user_id' => $user->id,
                'name' => "Software License for {$contact->first_name}",
                'expected_revenue' => rand(5000, 50000),
                'stage' => $stages[array_rand($stages)],
                'expected_close_date' => Carbon::now()->addDays(rand(-30, 60)),
            ]);
        }

        // Tasks & Notes
        foreach ($deals as $deal) {
            Task::create([
                'user_id' => $user->id,
                'title' => "Follow up with {$deal->contact->first_name}",
                'description' => 'Discuss the details of the proposal.',
                'due_date' => Carbon::now()->addDays(rand(1, 10)),
                'is_completed' => rand(0, 1) === 1,
                'taskable_id' => $deal->id,
                'taskable_type' => Deal::class ,
            ]);

            ActivityNote::create([
                'user_id' => $user->id,
                'content' => "Had a great initial call regarding the {$deal->name}.",
                'notable_id' => $deal->id,
                'notable_type' => Deal::class ,
            ]);
        }
    }
}
