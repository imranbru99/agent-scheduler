<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AgentSchedulerRecord;
use App\Models\AgentSchedulerParty;
use App\Models\AgentSchedulerCash;
use App\Models\AgentSchedulerCrew;
use App\Models\AgentSchedulerSupply;
use App\Models\AgentSchedulerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Velvettable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000414',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@agent-scheduler.test'],
            [
                'name' => 'Elena Moreau Velvettable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000004141',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@agent-scheduler.test'],
            [
                'name' => 'Jonas Costa Velvettable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000004142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvettable',
            'legal_name' => 'Velvettable Agent Scheduler',
            'tagline' => 'Agent Scheduler in Auckland',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '514 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000414',
            'company_email' => 'hello@agent-scheduler.test',
            'whatsapp' => '6400000414',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'VELV-0414',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AgentSchedulerRecord::query()->updateOrCreate(
            ['property_code' => 'Agent Scheduler record 1 · Elena Moreau Velvettable · Velvettable'],
            [
                'property_code' => 'Agent Scheduler record 1 · Elena Moreau Velvettable · Velvettable',
                'address_line' => 'Auckland Address 1',
                'agent_name' => 'Elena Moreau Velvettable',
                'due_on' => '2026-12-10',
                'handler_name' => 'Elena Moreau Velvettable',
                'window_end' => '2026-12-10 08:15:00'
            ]
        );
        AgentSchedulerRecord::query()->updateOrCreate(
            ['property_code' => 'Agent Scheduler record 2 · Jonas Costa Velvettable · Velvettable'],
            [
                'property_code' => 'Agent Scheduler record 2 · Jonas Costa Velvettable · Velvettable',
                'address_line' => 'Auckland Address 2',
                'agent_name' => 'Jonas Costa Velvettable',
                'due_on' => '2026-12-11',
                'handler_name' => 'Jonas Costa Velvettable',
                'window_end' => '2026-12-11 09:15:00'
            ]
        );
        AgentSchedulerRecord::query()->updateOrCreate(
            ['property_code' => 'Agent Scheduler record 3 · Ines Moreau Velvettable · Velvettable'],
            [
                'property_code' => 'Agent Scheduler record 3 · Ines Moreau Velvettable · Velvettable',
                'address_line' => 'Auckland Address 3',
                'agent_name' => 'Ines Moreau Velvettable',
                'due_on' => '2026-12-12',
                'handler_name' => 'Ines Moreau Velvettable',
                'window_end' => '2026-12-12 10:15:00'
            ]
        );
        AgentSchedulerRecord::query()->updateOrCreate(
            ['property_code' => 'Agent Scheduler record 4 · Hugo Costa Velvettable · Velvettable'],
            [
                'property_code' => 'Agent Scheduler record 4 · Hugo Costa Velvettable · Velvettable',
                'address_line' => 'Auckland Address 4',
                'agent_name' => 'Hugo Costa Velvettable',
                'due_on' => '2026-12-13',
                'handler_name' => 'Hugo Costa Velvettable',
                'window_end' => '2026-12-13 11:15:00'
            ]
        );
        AgentSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Agent Scheduler party 1 · Greta Moreau Velvettable · Velvettable'],
            [
                'account_name' => 'Agent Scheduler party 1 · Greta Moreau Velvettable · Velvettable',
                'contact_name' => 'Greta Moreau Velvettable',
                'since_on' => '2026-12-10',
                'priority_band' => 'low',
                'tax_amount' => 3117.00,
                'balance_due' => 3117.00
            ]
        );
        AgentSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Agent Scheduler party 2 · Luca Costa Velvettable · Velvettable'],
            [
                'account_name' => 'Agent Scheduler party 2 · Luca Costa Velvettable · Velvettable',
                'contact_name' => 'Luca Costa Velvettable',
                'since_on' => '2026-12-11',
                'priority_band' => 'normal',
                'tax_amount' => 3141.00,
                'balance_due' => 3141.00
            ]
        );
        AgentSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Agent Scheduler party 3 · Freya Moreau Velvettable · Velvettable'],
            [
                'account_name' => 'Agent Scheduler party 3 · Freya Moreau Velvettable · Velvettable',
                'contact_name' => 'Freya Moreau Velvettable',
                'since_on' => '2026-12-12',
                'priority_band' => 'high',
                'tax_amount' => 3165.00,
                'balance_due' => 3165.00
            ]
        );
        AgentSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Agent Scheduler party 4 · Mateo Costa Velvettable · Velvettable'],
            [
                'account_name' => 'Agent Scheduler party 4 · Mateo Costa Velvettable · Velvettable',
                'contact_name' => 'Mateo Costa Velvettable',
                'since_on' => '2026-12-13',
                'priority_band' => 'urgent',
                'tax_amount' => 3189.00,
                'balance_due' => 3189.00
            ]
        );
        AgentSchedulerCash::query()->updateOrCreate(
            ['currency_code' => 'Agent Scheduler cash 1 · Clara Moreau Velvettable · Velvettable'],
            [
                'currency_code' => 'Agent Scheduler cash 1 · Clara Moreau Velvettable · Velvettable',
                'late_fee' => 3128.00,
                'money_note' => 'Agent Scheduler cash 1 · Clara Moreau Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3128.00 NZD. It belongs on the Money · Velvettable book and is not reused by another application.',
                'net_amount' => 3128.00,
                'tax_amount' => 3128.00,
                'receipt_sent' => true
            ]
        );
        AgentSchedulerCash::query()->updateOrCreate(
            ['currency_code' => 'Agent Scheduler cash 2 · Soren Costa Velvettable · Velvettable'],
            [
                'currency_code' => 'Agent Scheduler cash 2 · Soren Costa Velvettable · Velvettable',
                'late_fee' => 3152.00,
                'money_note' => 'Agent Scheduler cash 2 · Soren Costa Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3152.00 NZD. It belongs on the Money · Velvettable book and is not reused by another application.',
                'net_amount' => 3152.00,
                'tax_amount' => 3152.00,
                'receipt_sent' => false
            ]
        );
        AgentSchedulerCash::query()->updateOrCreate(
            ['currency_code' => 'Agent Scheduler cash 3 · Petra Moreau Velvettable · Velvettable'],
            [
                'currency_code' => 'Agent Scheduler cash 3 · Petra Moreau Velvettable · Velvettable',
                'late_fee' => 3176.00,
                'money_note' => 'Agent Scheduler cash 3 · Petra Moreau Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3176.00 NZD. It belongs on the Money · Velvettable book and is not reused by another application.',
                'net_amount' => 3176.00,
                'tax_amount' => 3176.00,
                'receipt_sent' => true
            ]
        );
        AgentSchedulerCash::query()->updateOrCreate(
            ['currency_code' => 'Agent Scheduler cash 4 · Nolan Costa Velvettable · Velvettable'],
            [
                'currency_code' => 'Agent Scheduler cash 4 · Nolan Costa Velvettable · Velvettable',
                'late_fee' => 3200.00,
                'money_note' => 'Agent Scheduler cash 4 · Nolan Costa Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3200.00 NZD. It belongs on the Money · Velvettable book and is not reused by another application.',
                'net_amount' => 3200.00,
                'tax_amount' => 3200.00,
                'receipt_sent' => false
            ]
        );
        AgentSchedulerCrew::query()->updateOrCreate(
            ['phone_no' => 'Agent Scheduler crew 1 · Elena Moreau Velvettable · Velvettable'],
            [
                'phone_no' => 'Agent Scheduler crew 1 · Elena Moreau Velvettable · Velvettable',
                'hours_week' => 56,
                'review_on' => '2026-12-10',
                'crew_note' => 'Agent Scheduler crew 1 · Elena Moreau Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3139.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.',
                'emergency_name' => 'Elena Moreau Velvettable',
                'language_name' => 'Elena Moreau Velvettable'
            ]
        );
        AgentSchedulerCrew::query()->updateOrCreate(
            ['phone_no' => 'Agent Scheduler crew 2 · Jonas Costa Velvettable · Velvettable'],
            [
                'phone_no' => 'Agent Scheduler crew 2 · Jonas Costa Velvettable · Velvettable',
                'hours_week' => 61,
                'review_on' => '2026-12-11',
                'crew_note' => 'Agent Scheduler crew 2 · Jonas Costa Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3163.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.',
                'emergency_name' => 'Jonas Costa Velvettable',
                'language_name' => 'Jonas Costa Velvettable'
            ]
        );
        AgentSchedulerCrew::query()->updateOrCreate(
            ['phone_no' => 'Agent Scheduler crew 3 · Ines Moreau Velvettable · Velvettable'],
            [
                'phone_no' => 'Agent Scheduler crew 3 · Ines Moreau Velvettable · Velvettable',
                'hours_week' => 66,
                'review_on' => '2026-12-12',
                'crew_note' => 'Agent Scheduler crew 3 · Ines Moreau Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3187.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.',
                'emergency_name' => 'Ines Moreau Velvettable',
                'language_name' => 'Ines Moreau Velvettable'
            ]
        );
        AgentSchedulerCrew::query()->updateOrCreate(
            ['phone_no' => 'Agent Scheduler crew 4 · Hugo Costa Velvettable · Velvettable'],
            [
                'phone_no' => 'Agent Scheduler crew 4 · Hugo Costa Velvettable · Velvettable',
                'hours_week' => 71,
                'review_on' => '2026-12-13',
                'crew_note' => 'Agent Scheduler crew 4 · Hugo Costa Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3211.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.',
                'emergency_name' => 'Hugo Costa Velvettable',
                'language_name' => 'Hugo Costa Velvettable'
            ]
        );
        AgentSchedulerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Agent Scheduler supply 1 · Greta Moreau Velvettable · Velvettable'],
            [
                'warehouse_name' => 'Agent Scheduler supply 1 · Greta Moreau Velvettable · Velvettable',
                'supply_note' => 'Agent Scheduler supply 1 · Greta Moreau Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3150.00 NZD. It belongs on the Suppliers · Agent Scheduler book and is not reused by another application.',
                'tax_number' => 'Auckland Tax number 1',
                'currency_code' => 'Auckland Currency 1',
                'last_cost' => 3150.00,
                'quality_ok' => true
            ]
        );
        AgentSchedulerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Agent Scheduler supply 2 · Luca Costa Velvettable · Velvettable'],
            [
                'warehouse_name' => 'Agent Scheduler supply 2 · Luca Costa Velvettable · Velvettable',
                'supply_note' => 'Agent Scheduler supply 2 · Luca Costa Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3174.00 NZD. It belongs on the Suppliers · Agent Scheduler book and is not reused by another application.',
                'tax_number' => 'Auckland Tax number 2',
                'currency_code' => 'Auckland Currency 2',
                'last_cost' => 3174.00,
                'quality_ok' => false
            ]
        );
        AgentSchedulerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Agent Scheduler supply 3 · Freya Moreau Velvettable · Velvettable'],
            [
                'warehouse_name' => 'Agent Scheduler supply 3 · Freya Moreau Velvettable · Velvettable',
                'supply_note' => 'Agent Scheduler supply 3 · Freya Moreau Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3198.00 NZD. It belongs on the Suppliers · Agent Scheduler book and is not reused by another application.',
                'tax_number' => 'Auckland Tax number 3',
                'currency_code' => 'Auckland Currency 3',
                'last_cost' => 3198.00,
                'quality_ok' => true
            ]
        );
        AgentSchedulerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Agent Scheduler supply 4 · Mateo Costa Velvettable · Velvettable'],
            [
                'warehouse_name' => 'Agent Scheduler supply 4 · Mateo Costa Velvettable · Velvettable',
                'supply_note' => 'Agent Scheduler supply 4 · Mateo Costa Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3222.00 NZD. It belongs on the Suppliers · Agent Scheduler book and is not reused by another application.',
                'tax_number' => 'Auckland Tax number 4',
                'currency_code' => 'Auckland Currency 4',
                'last_cost' => 3222.00,
                'quality_ok' => false
            ]
        );
        AgentSchedulerDiary::query()->updateOrCreate(
            ['witness_name' => 'Agent Scheduler diary 1 · Clara Moreau Velvettable · Velvettable'],
            [
                'witness_name' => 'Agent Scheduler diary 1 · Clara Moreau Velvettable · Velvettable',
                'attachment_ref' => 'Auckland File reference 1',
                'diary_note' => 'Agent Scheduler diary 1 · Clara Moreau Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3161.00 NZD. It belongs on the Diary · Velvettable book and is not reused by another application.',
                'follow_up_on' => '2026-12-10',
                'entry_body' => 'Agent Scheduler diary 1 · Clara Moreau Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3161.00 NZD. It belongs on the Diary · Velvettable book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        AgentSchedulerDiary::query()->updateOrCreate(
            ['witness_name' => 'Agent Scheduler diary 2 · Soren Costa Velvettable · Velvettable'],
            [
                'witness_name' => 'Agent Scheduler diary 2 · Soren Costa Velvettable · Velvettable',
                'attachment_ref' => 'Auckland File reference 2',
                'diary_note' => 'Agent Scheduler diary 2 · Soren Costa Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3185.00 NZD. It belongs on the Diary · Velvettable book and is not reused by another application.',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'Agent Scheduler diary 2 · Soren Costa Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3185.00 NZD. It belongs on the Diary · Velvettable book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        AgentSchedulerDiary::query()->updateOrCreate(
            ['witness_name' => 'Agent Scheduler diary 3 · Petra Moreau Velvettable · Velvettable'],
            [
                'witness_name' => 'Agent Scheduler diary 3 · Petra Moreau Velvettable · Velvettable',
                'attachment_ref' => 'Auckland File reference 3',
                'diary_note' => 'Agent Scheduler diary 3 · Petra Moreau Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3209.00 NZD. It belongs on the Diary · Velvettable book and is not reused by another application.',
                'follow_up_on' => '2026-12-12',
                'entry_body' => 'Agent Scheduler diary 3 · Petra Moreau Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3209.00 NZD. It belongs on the Diary · Velvettable book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        AgentSchedulerDiary::query()->updateOrCreate(
            ['witness_name' => 'Agent Scheduler diary 4 · Nolan Costa Velvettable · Velvettable'],
            [
                'witness_name' => 'Agent Scheduler diary 4 · Nolan Costa Velvettable · Velvettable',
                'attachment_ref' => 'Auckland File reference 4',
                'diary_note' => 'Agent Scheduler diary 4 · Nolan Costa Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3233.00 NZD. It belongs on the Diary · Velvettable book and is not reused by another application.',
                'follow_up_on' => '2026-12-13',
                'entry_body' => 'Agent Scheduler diary 4 · Nolan Costa Velvettable · Velvettable is a real estate row for Velvettable in Auckland, New Zealand. The amount on this row is 3233.00 NZD. It belongs on the Diary · Velvettable book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'agent-scheduler-open'],
            [
                'title' => 'How Velvettable opens Agent Scheduler',
                'excerpt' => 'Auckland is where Velvettable put Agent Scheduler. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Velvettable in Auckland runs Agent Scheduler from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'agent-scheduler-monday'],
            [
                'title' => 'Agent Scheduler Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Agent Scheduler, then Money · Velvettable, then Diary · Velvettable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
