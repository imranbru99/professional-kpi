<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalKpiRecord;
use App\Models\ProfessionalKpiParty;
use App\Models\ProfessionalKpiCash;
use App\Models\ProfessionalKpiCrew;
use App\Models\ProfessionalKpiSupply;
use App\Models\ProfessionalKpiDiary;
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
                'name' => 'Silvergate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000622',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-kpi.test'],
            [
                'name' => 'Omar Farouk Silvergate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000006221',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-kpi.test'],
            [
                'name' => 'Layla Rahal Silvergate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000006222',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silvergate',
            'legal_name' => 'Silvergate Professional KPI',
            'tagline' => 'Professional KPI in Istanbul',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '722 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000622',
            'company_email' => 'hello@professional-kpi.test',
            'whatsapp' => '9000000622',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'SILV-0622',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalKpiRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional KPI record 1 · Omar Farouk Silvergate · Silvergate'],
            [
                'matter_code' => 'Professional KPI record 1 · Omar Farouk Silvergate · Silvergate',
                'client_name' => 'Omar Farouk Silvergate',
                'tax_amount' => 2258.00,
                'balance_due' => 2258.00,
                'approved_flag' => true,
                'condition_note' => 'Professional KPI record 1 · Omar Farouk Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2258.00 TRY. It belongs on the Professional KPI book and is not reused by another application.'
            ]
        );
        ProfessionalKpiRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional KPI record 2 · Layla Rahal Silvergate · Silvergate'],
            [
                'matter_code' => 'Professional KPI record 2 · Layla Rahal Silvergate · Silvergate',
                'client_name' => 'Layla Rahal Silvergate',
                'tax_amount' => 2282.00,
                'balance_due' => 2282.00,
                'approved_flag' => false,
                'condition_note' => 'Professional KPI record 2 · Layla Rahal Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2282.00 TRY. It belongs on the Professional KPI book and is not reused by another application.'
            ]
        );
        ProfessionalKpiRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional KPI record 3 · Hassan Farouk Silvergate · Silvergate'],
            [
                'matter_code' => 'Professional KPI record 3 · Hassan Farouk Silvergate · Silvergate',
                'client_name' => 'Hassan Farouk Silvergate',
                'tax_amount' => 2306.00,
                'balance_due' => 2306.00,
                'approved_flag' => true,
                'condition_note' => 'Professional KPI record 3 · Hassan Farouk Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2306.00 TRY. It belongs on the Professional KPI book and is not reused by another application.'
            ]
        );
        ProfessionalKpiRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional KPI record 4 · Yara Rahal Silvergate · Silvergate'],
            [
                'matter_code' => 'Professional KPI record 4 · Yara Rahal Silvergate · Silvergate',
                'client_name' => 'Yara Rahal Silvergate',
                'tax_amount' => 2330.00,
                'balance_due' => 2330.00,
                'approved_flag' => false,
                'condition_note' => 'Professional KPI record 4 · Yara Rahal Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2330.00 TRY. It belongs on the Professional KPI book and is not reused by another application.'
            ]
        );
        ProfessionalKpiParty::query()->updateOrCreate(
            ['account_name' => 'Professional KPI party 1 · Karim Farouk Silvergate · Silvergate'],
            [
                'account_name' => 'Professional KPI party 1 · Karim Farouk Silvergate · Silvergate',
                'contact_name' => 'Karim Farouk Silvergate',
                'reference_code' => 'Istanbul Reference 1',
                'channel_name' => 'Karim Farouk Silvergate',
                'tax_amount' => 2269.00,
                'sequence_no' => 84
            ]
        );
        ProfessionalKpiParty::query()->updateOrCreate(
            ['account_name' => 'Professional KPI party 2 · Hiba Rahal Silvergate · Silvergate'],
            [
                'account_name' => 'Professional KPI party 2 · Hiba Rahal Silvergate · Silvergate',
                'contact_name' => 'Hiba Rahal Silvergate',
                'reference_code' => 'Istanbul Reference 2',
                'channel_name' => 'Hiba Rahal Silvergate',
                'tax_amount' => 2293.00,
                'sequence_no' => 89
            ]
        );
        ProfessionalKpiParty::query()->updateOrCreate(
            ['account_name' => 'Professional KPI party 3 · Samir Farouk Silvergate · Silvergate'],
            [
                'account_name' => 'Professional KPI party 3 · Samir Farouk Silvergate · Silvergate',
                'contact_name' => 'Samir Farouk Silvergate',
                'reference_code' => 'Istanbul Reference 3',
                'channel_name' => 'Samir Farouk Silvergate',
                'tax_amount' => 2317.00,
                'sequence_no' => 4
            ]
        );
        ProfessionalKpiParty::query()->updateOrCreate(
            ['account_name' => 'Professional KPI party 4 · Dina Rahal Silvergate · Silvergate'],
            [
                'account_name' => 'Professional KPI party 4 · Dina Rahal Silvergate · Silvergate',
                'contact_name' => 'Dina Rahal Silvergate',
                'reference_code' => 'Istanbul Reference 4',
                'channel_name' => 'Dina Rahal Silvergate',
                'tax_amount' => 2341.00,
                'sequence_no' => 9
            ]
        );
        ProfessionalKpiCash::query()->updateOrCreate(
            ['money_title' => 'Professional KPI cash 1 · Rashid Farouk Silvergate · Silvergate'],
            [
                'money_title' => 'Professional KPI cash 1 · Rashid Farouk Silvergate · Silvergate',
                'paid_amount' => 2280.00,
                'money_state' => 'draft',
                'reference_code' => 'Istanbul Reference 1',
                'chase_on' => '2026-12-02',
                'money_note' => 'Professional KPI cash 1 · Rashid Farouk Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2280.00 TRY. It belongs on the Money · Silvergate book and is not reused by another application.'
            ]
        );
        ProfessionalKpiCash::query()->updateOrCreate(
            ['money_title' => 'Professional KPI cash 2 · Salma Rahal Silvergate · Silvergate'],
            [
                'money_title' => 'Professional KPI cash 2 · Salma Rahal Silvergate · Silvergate',
                'paid_amount' => 2304.00,
                'money_state' => 'sent',
                'reference_code' => 'Istanbul Reference 2',
                'chase_on' => '2026-12-03',
                'money_note' => 'Professional KPI cash 2 · Salma Rahal Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2304.00 TRY. It belongs on the Money · Silvergate book and is not reused by another application.'
            ]
        );
        ProfessionalKpiCash::query()->updateOrCreate(
            ['money_title' => 'Professional KPI cash 3 · Farid Farouk Silvergate · Silvergate'],
            [
                'money_title' => 'Professional KPI cash 3 · Farid Farouk Silvergate · Silvergate',
                'paid_amount' => 2328.00,
                'money_state' => 'partial',
                'reference_code' => 'Istanbul Reference 3',
                'chase_on' => '2026-12-04',
                'money_note' => 'Professional KPI cash 3 · Farid Farouk Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2328.00 TRY. It belongs on the Money · Silvergate book and is not reused by another application.'
            ]
        );
        ProfessionalKpiCash::query()->updateOrCreate(
            ['money_title' => 'Professional KPI cash 4 · Amira Rahal Silvergate · Silvergate'],
            [
                'money_title' => 'Professional KPI cash 4 · Amira Rahal Silvergate · Silvergate',
                'paid_amount' => 2352.00,
                'money_state' => 'paid',
                'reference_code' => 'Istanbul Reference 4',
                'chase_on' => '2026-12-05',
                'money_note' => 'Professional KPI cash 4 · Amira Rahal Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2352.00 TRY. It belongs on the Money · Silvergate book and is not reused by another application.'
            ]
        );
        ProfessionalKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional KPI crew 1 · Omar Farouk Silvergate · Silvergate'],
            [
                'crew_name' => 'Professional KPI crew 1 · Omar Farouk Silvergate · Silvergate',
                'active_crew' => true,
                'overtime_ok' => true,
                'badge_code' => 'Istanbul Badge 1',
                'crew_note' => 'Professional KPI crew 1 · Omar Farouk Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2291.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'emergency_name' => 'Omar Farouk Silvergate'
            ]
        );
        ProfessionalKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional KPI crew 2 · Layla Rahal Silvergate · Silvergate'],
            [
                'crew_name' => 'Professional KPI crew 2 · Layla Rahal Silvergate · Silvergate',
                'active_crew' => false,
                'overtime_ok' => false,
                'badge_code' => 'Istanbul Badge 2',
                'crew_note' => 'Professional KPI crew 2 · Layla Rahal Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2315.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'emergency_name' => 'Layla Rahal Silvergate'
            ]
        );
        ProfessionalKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional KPI crew 3 · Hassan Farouk Silvergate · Silvergate'],
            [
                'crew_name' => 'Professional KPI crew 3 · Hassan Farouk Silvergate · Silvergate',
                'active_crew' => true,
                'overtime_ok' => true,
                'badge_code' => 'Istanbul Badge 3',
                'crew_note' => 'Professional KPI crew 3 · Hassan Farouk Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2339.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'emergency_name' => 'Hassan Farouk Silvergate'
            ]
        );
        ProfessionalKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional KPI crew 4 · Yara Rahal Silvergate · Silvergate'],
            [
                'crew_name' => 'Professional KPI crew 4 · Yara Rahal Silvergate · Silvergate',
                'active_crew' => false,
                'overtime_ok' => false,
                'badge_code' => 'Istanbul Badge 4',
                'crew_note' => 'Professional KPI crew 4 · Yara Rahal Silvergate · Silvergate is a professional services row for Silvergate in Istanbul, Turkey. The amount on this row is 2363.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'emergency_name' => 'Yara Rahal Silvergate'
            ]
        );
        ProfessionalKpiSupply::query()->updateOrCreate(
            ['item_name' => 'Professional KPI supply 1 · Karim Farouk Silvergate · Silvergate'],
            [
                'item_name' => 'Professional KPI supply 1 · Karim Farouk Silvergate · Silvergate',
                'sku_code' => 'Istanbul Supplier SKU 1',
                'pack_qty' => 84,
                'lead_days' => 84,
                'preferred' => true,
                'tax_number' => 'Istanbul Tax number 1'
            ]
        );
        ProfessionalKpiSupply::query()->updateOrCreate(
            ['item_name' => 'Professional KPI supply 2 · Hiba Rahal Silvergate · Silvergate'],
            [
                'item_name' => 'Professional KPI supply 2 · Hiba Rahal Silvergate · Silvergate',
                'sku_code' => 'Istanbul Supplier SKU 2',
                'pack_qty' => 89,
                'lead_days' => 89,
                'preferred' => false,
                'tax_number' => 'Istanbul Tax number 2'
            ]
        );
        ProfessionalKpiSupply::query()->updateOrCreate(
            ['item_name' => 'Professional KPI supply 3 · Samir Farouk Silvergate · Silvergate'],
            [
                'item_name' => 'Professional KPI supply 3 · Samir Farouk Silvergate · Silvergate',
                'sku_code' => 'Istanbul Supplier SKU 3',
                'pack_qty' => 4,
                'lead_days' => 4,
                'preferred' => true,
                'tax_number' => 'Istanbul Tax number 3'
            ]
        );
        ProfessionalKpiSupply::query()->updateOrCreate(
            ['item_name' => 'Professional KPI supply 4 · Dina Rahal Silvergate · Silvergate'],
            [
                'item_name' => 'Professional KPI supply 4 · Dina Rahal Silvergate · Silvergate',
                'sku_code' => 'Istanbul Supplier SKU 4',
                'pack_qty' => 9,
                'lead_days' => 9,
                'preferred' => false,
                'tax_number' => 'Istanbul Tax number 4'
            ]
        );
        ProfessionalKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional KPI diary 1 · Rashid Farouk Silvergate · Silvergate'],
            [
                'owner_name' => 'Professional KPI diary 1 · Rashid Farouk Silvergate · Silvergate',
                'attachment_ref' => 'Istanbul File reference 1',
                'minutes_spent' => 84,
                'public_flag' => true,
                'happened_on' => '2026-12-02',
                'happened_at' => '2026-12-02 08:15:00'
            ]
        );
        ProfessionalKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional KPI diary 2 · Salma Rahal Silvergate · Silvergate'],
            [
                'owner_name' => 'Professional KPI diary 2 · Salma Rahal Silvergate · Silvergate',
                'attachment_ref' => 'Istanbul File reference 2',
                'minutes_spent' => 89,
                'public_flag' => false,
                'happened_on' => '2026-12-03',
                'happened_at' => '2026-12-03 09:15:00'
            ]
        );
        ProfessionalKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional KPI diary 3 · Farid Farouk Silvergate · Silvergate'],
            [
                'owner_name' => 'Professional KPI diary 3 · Farid Farouk Silvergate · Silvergate',
                'attachment_ref' => 'Istanbul File reference 3',
                'minutes_spent' => 4,
                'public_flag' => true,
                'happened_on' => '2026-12-04',
                'happened_at' => '2026-12-04 10:15:00'
            ]
        );
        ProfessionalKpiDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional KPI diary 4 · Amira Rahal Silvergate · Silvergate'],
            [
                'owner_name' => 'Professional KPI diary 4 · Amira Rahal Silvergate · Silvergate',
                'attachment_ref' => 'Istanbul File reference 4',
                'minutes_spent' => 9,
                'public_flag' => false,
                'happened_on' => '2026-12-05',
                'happened_at' => '2026-12-05 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-kpi-open'],
            [
                'title' => 'How Silvergate opens Professional KPI',
                'excerpt' => 'Istanbul is where Silvergate put Professional KPI. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Silvergate in Istanbul runs Professional KPI from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-kpi-monday'],
            [
                'title' => 'Professional KPI Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional KPI, then Money · Silvergate, then Diary · Silvergate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
