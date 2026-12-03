<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TrainingTrackerConstructionRecord;
use App\Models\TrainingTrackerConstructionParty;
use App\Models\TrainingTrackerConstructionCash;
use App\Models\TrainingTrackerConstructionCrew;
use App\Models\TrainingTrackerConstructionSupply;
use App\Models\TrainingTrackerConstructionDiary;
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
                'name' => 'Vividforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35100000248',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@training-tracker-construction.test'],
            [
                'name' => 'Elena Lind Vividforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+351000002481',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@training-tracker-construction.test'],
            [
                'name' => 'Jonas Keller Vividforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+351000002482',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividforge',
            'legal_name' => 'Vividforge Training Tracker Construction',
            'tagline' => 'Training Tracker Construction in Lisbon',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Portugal',
            'city' => 'Lisbon',
            'currency' => 'EUR',
            'address' => '348 Avenida da Liberdade, Lisbon, Portugal',
            'timezone' => 'Europe/Lisbon',
            'locale' => 'pt_PT',
            'company_phone' => '+35100000248',
            'company_email' => 'hello@training-tracker-construction.test',
            'whatsapp' => '35100000248',
            'service_area' => 'Lisbon, Portugal',
            'tax_name' => 'IVA',
            'tax_rate' => '23',
            'invoice_prefix' => 'VIVI-0248',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TrainingTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Training Tracker Construction record 1 · Elena Lind Vividforge · Vividforge'],
            [
                'job_code' => 'Training Tracker Construction record 1 · Elena Lind Vividforge · Vividforge',
                'site_name' => 'Elena Lind Vividforge',
                'percent_done' => 70,
                'handler_name' => 'Elena Lind Vividforge',
                'condition_note' => 'Training Tracker Construction record 1 · Elena Lind Vividforge · Vividforge is a construction row for Vividforge in Lisbon, Portugal. The amount on this row is 4752.00 EUR. It belongs on the Training Tracker Construction book and is not reused by another application.',
                'source_name' => 'Elena Lind Vividforge'
            ]
        );
        TrainingTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Training Tracker Construction record 2 · Jonas Keller Vividforge · Vividforge'],
            [
                'job_code' => 'Training Tracker Construction record 2 · Jonas Keller Vividforge · Vividforge',
                'site_name' => 'Jonas Keller Vividforge',
                'percent_done' => 75,
                'handler_name' => 'Jonas Keller Vividforge',
                'condition_note' => 'Training Tracker Construction record 2 · Jonas Keller Vividforge · Vividforge is a construction row for Vividforge in Lisbon, Portugal. The amount on this row is 4776.00 EUR. It belongs on the Training Tracker Construction book and is not reused by another application.',
                'source_name' => 'Jonas Keller Vividforge'
            ]
        );
        TrainingTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Training Tracker Construction record 3 · Ines Lind Vividforge · Vividforge'],
            [
                'job_code' => 'Training Tracker Construction record 3 · Ines Lind Vividforge · Vividforge',
                'site_name' => 'Ines Lind Vividforge',
                'percent_done' => 80,
                'handler_name' => 'Ines Lind Vividforge',
                'condition_note' => 'Training Tracker Construction record 3 · Ines Lind Vividforge · Vividforge is a construction row for Vividforge in Lisbon, Portugal. The amount on this row is 4800.00 EUR. It belongs on the Training Tracker Construction book and is not reused by another application.',
                'source_name' => 'Ines Lind Vividforge'
            ]
        );
        TrainingTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Training Tracker Construction record 4 · Hugo Keller Vividforge · Vividforge'],
            [
                'job_code' => 'Training Tracker Construction record 4 · Hugo Keller Vividforge · Vividforge',
                'site_name' => 'Hugo Keller Vividforge',
                'percent_done' => 85,
                'handler_name' => 'Hugo Keller Vividforge',
                'condition_note' => 'Training Tracker Construction record 4 · Hugo Keller Vividforge · Vividforge is a construction row for Vividforge in Lisbon, Portugal. The amount on this row is 4824.00 EUR. It belongs on the Training Tracker Construction book and is not reused by another application.',
                'source_name' => 'Hugo Keller Vividforge'
            ]
        );
        TrainingTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Training Tracker Construction party 1 · Greta Lind Vividforge · Vividforge'],
            [
                'account_name' => 'Training Tracker Construction party 1 · Greta Lind Vividforge · Vividforge',
                'contact_name' => 'Greta Lind Vividforge',
                'open_balance' => 4763.00,
                'since_on' => '2026-12-06',
                'credit_ok' => true,
                'channel_name' => 'Greta Lind Vividforge'
            ]
        );
        TrainingTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Training Tracker Construction party 2 · Luca Keller Vividforge · Vividforge'],
            [
                'account_name' => 'Training Tracker Construction party 2 · Luca Keller Vividforge · Vividforge',
                'contact_name' => 'Luca Keller Vividforge',
                'open_balance' => 4787.00,
                'since_on' => '2026-12-07',
                'credit_ok' => false,
                'channel_name' => 'Luca Keller Vividforge'
            ]
        );
        TrainingTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Training Tracker Construction party 3 · Freya Lind Vividforge · Vividforge'],
            [
                'account_name' => 'Training Tracker Construction party 3 · Freya Lind Vividforge · Vividforge',
                'contact_name' => 'Freya Lind Vividforge',
                'open_balance' => 4811.00,
                'since_on' => '2026-12-08',
                'credit_ok' => true,
                'channel_name' => 'Freya Lind Vividforge'
            ]
        );
        TrainingTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Training Tracker Construction party 4 · Mateo Keller Vividforge · Vividforge'],
            [
                'account_name' => 'Training Tracker Construction party 4 · Mateo Keller Vividforge · Vividforge',
                'contact_name' => 'Mateo Keller Vividforge',
                'open_balance' => 4835.00,
                'since_on' => '2026-12-09',
                'credit_ok' => false,
                'channel_name' => 'Mateo Keller Vividforge'
            ]
        );
        TrainingTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Training Tracker Construction cash 1 · Clara Lind Vividforge · Vividforge'],
            [
                'payer_name' => 'Training Tracker Construction cash 1 · Clara Lind Vividforge · Vividforge',
                'net_amount' => 4774.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-06',
                'late_fee' => 4774.00,
                'money_note' => 'Training Tracker Construction cash 1 · Clara Lind Vividforge · Vividforge is a construction row for Vividforge in Lisbon, Portugal. The amount on this row is 4774.00 EUR. It belongs on the Money · Vividforge book and is not reused by another application.'
            ]
        );
        TrainingTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Training Tracker Construction cash 2 · Soren Keller Vividforge · Vividforge'],
            [
                'payer_name' => 'Training Tracker Construction cash 2 · Soren Keller Vividforge · Vividforge',
                'net_amount' => 4798.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-07',
                'late_fee' => 4798.00,
                'money_note' => 'Training Tracker Construction cash 2 · Soren Keller Vividforge · Vividforge is a construction row for Vividforge in Lisbon, Portugal. The amount on this row is 4798.00 EUR. It belongs on the Money · Vividforge book and is not reused by another application.'
            ]
        );
        TrainingTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Training Tracker Construction cash 3 · Petra Lind Vividforge · Vividforge'],
            [
                'payer_name' => 'Training Tracker Construction cash 3 · Petra Lind Vividforge · Vividforge',
                'net_amount' => 4822.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-08',
                'late_fee' => 4822.00,
                'money_note' => 'Training Tracker Construction cash 3 · Petra Lind Vividforge · Vividforge is a construction row for Vividforge in Lisbon, Portugal. The amount on this row is 4822.00 EUR. It belongs on the Money · Vividforge book and is not reused by another application.'
            ]
        );
        TrainingTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Training Tracker Construction cash 4 · Nolan Keller Vividforge · Vividforge'],
            [
                'payer_name' => 'Training Tracker Construction cash 4 · Nolan Keller Vividforge · Vividforge',
                'net_amount' => 46.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-09',
                'late_fee' => 46.00,
                'money_note' => 'Training Tracker Construction cash 4 · Nolan Keller Vividforge · Vividforge is a construction row for Vividforge in Lisbon, Portugal. The amount on this row is 46.00 EUR. It belongs on the Money · Vividforge book and is not reused by another application.'
            ]
        );
        TrainingTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Training Tracker Construction crew 1 · Elena Lind Vividforge · Vividforge'],
            [
                'role_title' => 'Training Tracker Construction crew 1 · Elena Lind Vividforge · Vividforge',
                'hired_on' => '2026-12-06',
                'hours_week' => 70,
                'skill_name' => 'Elena Lind Vividforge',
                'review_on' => '2026-12-06',
                'overtime_ok' => true
            ]
        );
        TrainingTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Training Tracker Construction crew 2 · Jonas Keller Vividforge · Vividforge'],
            [
                'role_title' => 'Training Tracker Construction crew 2 · Jonas Keller Vividforge · Vividforge',
                'hired_on' => '2026-12-07',
                'hours_week' => 75,
                'skill_name' => 'Jonas Keller Vividforge',
                'review_on' => '2026-12-07',
                'overtime_ok' => false
            ]
        );
        TrainingTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Training Tracker Construction crew 3 · Ines Lind Vividforge · Vividforge'],
            [
                'role_title' => 'Training Tracker Construction crew 3 · Ines Lind Vividforge · Vividforge',
                'hired_on' => '2026-12-08',
                'hours_week' => 80,
                'skill_name' => 'Ines Lind Vividforge',
                'review_on' => '2026-12-08',
                'overtime_ok' => true
            ]
        );
        TrainingTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Training Tracker Construction crew 4 · Hugo Keller Vividforge · Vividforge'],
            [
                'role_title' => 'Training Tracker Construction crew 4 · Hugo Keller Vividforge · Vividforge',
                'hired_on' => '2026-12-09',
                'hours_week' => 85,
                'skill_name' => 'Hugo Keller Vividforge',
                'review_on' => '2026-12-09',
                'overtime_ok' => false
            ]
        );
        TrainingTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Training Tracker Construction supply 1 · Greta Lind Vividforge · Vividforge'],
            [
                'item_name' => 'Training Tracker Construction supply 1 · Greta Lind Vividforge · Vividforge',
                'lead_days' => 70,
                'min_order' => 70,
                'contract_until' => '2026-12-06',
                'warehouse_name' => 'Greta Lind Vividforge',
                'tax_number' => 'Lisbon Tax number 1'
            ]
        );
        TrainingTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Training Tracker Construction supply 2 · Luca Keller Vividforge · Vividforge'],
            [
                'item_name' => 'Training Tracker Construction supply 2 · Luca Keller Vividforge · Vividforge',
                'lead_days' => 75,
                'min_order' => 75,
                'contract_until' => '2026-12-07',
                'warehouse_name' => 'Luca Keller Vividforge',
                'tax_number' => 'Lisbon Tax number 2'
            ]
        );
        TrainingTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Training Tracker Construction supply 3 · Freya Lind Vividforge · Vividforge'],
            [
                'item_name' => 'Training Tracker Construction supply 3 · Freya Lind Vividforge · Vividforge',
                'lead_days' => 80,
                'min_order' => 80,
                'contract_until' => '2026-12-08',
                'warehouse_name' => 'Freya Lind Vividforge',
                'tax_number' => 'Lisbon Tax number 3'
            ]
        );
        TrainingTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Training Tracker Construction supply 4 · Mateo Keller Vividforge · Vividforge'],
            [
                'item_name' => 'Training Tracker Construction supply 4 · Mateo Keller Vividforge · Vividforge',
                'lead_days' => 85,
                'min_order' => 85,
                'contract_until' => '2026-12-09',
                'warehouse_name' => 'Mateo Keller Vividforge',
                'tax_number' => 'Lisbon Tax number 4'
            ]
        );
        TrainingTrackerConstructionDiary::query()->updateOrCreate(
            ['witness_name' => 'Training Tracker Construction diary 1 · Clara Lind Vividforge · Vividforge'],
            [
                'witness_name' => 'Training Tracker Construction diary 1 · Clara Lind Vividforge · Vividforge',
                'minutes_spent' => 70,
                'cost_impact' => 4807.00,
                'public_flag' => true,
                'happened_on' => '2026-12-06',
                'closed_flag' => true
            ]
        );
        TrainingTrackerConstructionDiary::query()->updateOrCreate(
            ['witness_name' => 'Training Tracker Construction diary 2 · Soren Keller Vividforge · Vividforge'],
            [
                'witness_name' => 'Training Tracker Construction diary 2 · Soren Keller Vividforge · Vividforge',
                'minutes_spent' => 75,
                'cost_impact' => 4831.00,
                'public_flag' => false,
                'happened_on' => '2026-12-07',
                'closed_flag' => false
            ]
        );
        TrainingTrackerConstructionDiary::query()->updateOrCreate(
            ['witness_name' => 'Training Tracker Construction diary 3 · Petra Lind Vividforge · Vividforge'],
            [
                'witness_name' => 'Training Tracker Construction diary 3 · Petra Lind Vividforge · Vividforge',
                'minutes_spent' => 80,
                'cost_impact' => 55.00,
                'public_flag' => true,
                'happened_on' => '2026-12-08',
                'closed_flag' => true
            ]
        );
        TrainingTrackerConstructionDiary::query()->updateOrCreate(
            ['witness_name' => 'Training Tracker Construction diary 4 · Nolan Keller Vividforge · Vividforge'],
            [
                'witness_name' => 'Training Tracker Construction diary 4 · Nolan Keller Vividforge · Vividforge',
                'minutes_spent' => 85,
                'cost_impact' => 79.00,
                'public_flag' => false,
                'happened_on' => '2026-12-09',
                'closed_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'training-tracker-construction-open'],
            [
                'title' => 'How Vividforge opens Training Tracker Construction',
                'excerpt' => 'For construction in Lisbon, Vividforge uses Training Tracker Construction instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Vividforge in Lisbon runs Training Tracker Construction from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'training-tracker-construction-monday'],
            [
                'title' => 'Training Tracker Construction Monday checklist',
                'category' => 'construction',
                'body' => 'Open Training Tracker Construction, then Money · Vividforge, then Diary · Vividforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
