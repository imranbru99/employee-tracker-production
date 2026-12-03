<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EmployeeTrackerProductionRecord;
use App\Models\EmployeeTrackerProductionParty;
use App\Models\EmployeeTrackerProductionCash;
use App\Models\EmployeeTrackerProductionCrew;
use App\Models\EmployeeTrackerProductionSupply;
use App\Models\EmployeeTrackerProductionDiary;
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
                'name' => 'Metrohouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000169',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@employee-tracker-production.test'],
            [
                'name' => 'Amara Adebayo Metrohouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000001691',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@employee-tracker-production.test'],
            [
                'name' => 'Chika Abebe Metrohouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000001692',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Metrohouse',
            'legal_name' => 'Metrohouse Employee Tracker Production',
            'tagline' => 'Employee Tracker Production in Lagos',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '269 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000169',
            'company_email' => 'hello@employee-tracker-production.test',
            'whatsapp' => '23400000169',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'METR-0169',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EmployeeTrackerProductionRecord::query()->updateOrCreate(
            ['work_order_no' => 'Employee Tracker Production record 1 · Amara Adebayo Metrohouse · Metrohouse'],
            [
                'work_order_no' => 'Employee Tracker Production record 1 · Amara Adebayo Metrohouse · Metrohouse',
                'batch_code' => 'Lagos Batch 1',
                'qty_good' => 81,
                'released' => true,
                'opened_on' => '2026-12-08',
                'source_name' => 'Amara Adebayo Metrohouse'
            ]
        );
        EmployeeTrackerProductionRecord::query()->updateOrCreate(
            ['work_order_no' => 'Employee Tracker Production record 2 · Chika Abebe Metrohouse · Metrohouse'],
            [
                'work_order_no' => 'Employee Tracker Production record 2 · Chika Abebe Metrohouse · Metrohouse',
                'batch_code' => 'Lagos Batch 2',
                'qty_good' => 86,
                'released' => false,
                'opened_on' => '2026-12-09',
                'source_name' => 'Chika Abebe Metrohouse'
            ]
        );
        EmployeeTrackerProductionRecord::query()->updateOrCreate(
            ['work_order_no' => 'Employee Tracker Production record 3 · Kwame Adebayo Metrohouse · Metrohouse'],
            [
                'work_order_no' => 'Employee Tracker Production record 3 · Kwame Adebayo Metrohouse · Metrohouse',
                'batch_code' => 'Lagos Batch 3',
                'qty_good' => 91,
                'released' => true,
                'opened_on' => '2026-12-10',
                'source_name' => 'Kwame Adebayo Metrohouse'
            ]
        );
        EmployeeTrackerProductionRecord::query()->updateOrCreate(
            ['work_order_no' => 'Employee Tracker Production record 4 · Amina Abebe Metrohouse · Metrohouse'],
            [
                'work_order_no' => 'Employee Tracker Production record 4 · Amina Abebe Metrohouse · Metrohouse',
                'batch_code' => 'Lagos Batch 4',
                'qty_good' => 6,
                'released' => false,
                'opened_on' => '2026-12-11',
                'source_name' => 'Amina Abebe Metrohouse'
            ]
        );
        EmployeeTrackerProductionParty::query()->updateOrCreate(
            ['account_name' => 'Employee Tracker Production party 1 · Jelani Adebayo Metrohouse · Metrohouse'],
            [
                'account_name' => 'Employee Tracker Production party 1 · Jelani Adebayo Metrohouse · Metrohouse',
                'contact_name' => 'Jelani Adebayo Metrohouse',
                'city_name' => 'Jelani Adebayo Metrohouse',
                'credit_ok' => true,
                'external_ref' => 'Lagos External reference 1',
                'sequence_no' => 81
            ]
        );
        EmployeeTrackerProductionParty::query()->updateOrCreate(
            ['account_name' => 'Employee Tracker Production party 2 · Zuri Abebe Metrohouse · Metrohouse'],
            [
                'account_name' => 'Employee Tracker Production party 2 · Zuri Abebe Metrohouse · Metrohouse',
                'contact_name' => 'Zuri Abebe Metrohouse',
                'city_name' => 'Zuri Abebe Metrohouse',
                'credit_ok' => false,
                'external_ref' => 'Lagos External reference 2',
                'sequence_no' => 86
            ]
        );
        EmployeeTrackerProductionParty::query()->updateOrCreate(
            ['account_name' => 'Employee Tracker Production party 3 · Kofi Adebayo Metrohouse · Metrohouse'],
            [
                'account_name' => 'Employee Tracker Production party 3 · Kofi Adebayo Metrohouse · Metrohouse',
                'contact_name' => 'Kofi Adebayo Metrohouse',
                'city_name' => 'Kofi Adebayo Metrohouse',
                'credit_ok' => true,
                'external_ref' => 'Lagos External reference 3',
                'sequence_no' => 91
            ]
        );
        EmployeeTrackerProductionParty::query()->updateOrCreate(
            ['account_name' => 'Employee Tracker Production party 4 · Ayo Abebe Metrohouse · Metrohouse'],
            [
                'account_name' => 'Employee Tracker Production party 4 · Ayo Abebe Metrohouse · Metrohouse',
                'contact_name' => 'Ayo Abebe Metrohouse',
                'city_name' => 'Ayo Abebe Metrohouse',
                'credit_ok' => false,
                'external_ref' => 'Lagos External reference 4',
                'sequence_no' => 6
            ]
        );
        EmployeeTrackerProductionCash::query()->updateOrCreate(
            ['payer_name' => 'Employee Tracker Production cash 1 · Imani Adebayo Metrohouse · Metrohouse'],
            [
                'payer_name' => 'Employee Tracker Production cash 1 · Imani Adebayo Metrohouse · Metrohouse',
                'issued_on' => '2026-12-08',
                'due_on' => '2026-12-08',
                'paid_amount' => 3273.00,
                'reference_code' => 'Lagos Reference 1',
                'chase_on' => '2026-12-08'
            ]
        );
        EmployeeTrackerProductionCash::query()->updateOrCreate(
            ['payer_name' => 'Employee Tracker Production cash 2 · Thabo Abebe Metrohouse · Metrohouse'],
            [
                'payer_name' => 'Employee Tracker Production cash 2 · Thabo Abebe Metrohouse · Metrohouse',
                'issued_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'paid_amount' => 3297.00,
                'reference_code' => 'Lagos Reference 2',
                'chase_on' => '2026-12-09'
            ]
        );
        EmployeeTrackerProductionCash::query()->updateOrCreate(
            ['payer_name' => 'Employee Tracker Production cash 3 · Nia Adebayo Metrohouse · Metrohouse'],
            [
                'payer_name' => 'Employee Tracker Production cash 3 · Nia Adebayo Metrohouse · Metrohouse',
                'issued_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'paid_amount' => 3321.00,
                'reference_code' => 'Lagos Reference 3',
                'chase_on' => '2026-12-10'
            ]
        );
        EmployeeTrackerProductionCash::query()->updateOrCreate(
            ['payer_name' => 'Employee Tracker Production cash 4 · Sefu Abebe Metrohouse · Metrohouse'],
            [
                'payer_name' => 'Employee Tracker Production cash 4 · Sefu Abebe Metrohouse · Metrohouse',
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'paid_amount' => 3345.00,
                'reference_code' => 'Lagos Reference 4',
                'chase_on' => '2026-12-11'
            ]
        );
        EmployeeTrackerProductionCrew::query()->updateOrCreate(
            ['role_title' => 'Employee Tracker Production crew 1 · Amara Adebayo Metrohouse · Metrohouse'],
            [
                'role_title' => 'Employee Tracker Production crew 1 · Amara Adebayo Metrohouse · Metrohouse',
                'shift_name' => 'open',
                'phone_no' => 'Lagos Phone 1',
                'hired_on' => '2026-12-08',
                'skill_name' => 'Amara Adebayo Metrohouse',
                'badge_code' => 'Lagos Badge 1'
            ]
        );
        EmployeeTrackerProductionCrew::query()->updateOrCreate(
            ['role_title' => 'Employee Tracker Production crew 2 · Chika Abebe Metrohouse · Metrohouse'],
            [
                'role_title' => 'Employee Tracker Production crew 2 · Chika Abebe Metrohouse · Metrohouse',
                'shift_name' => 'mid',
                'phone_no' => 'Lagos Phone 2',
                'hired_on' => '2026-12-09',
                'skill_name' => 'Chika Abebe Metrohouse',
                'badge_code' => 'Lagos Badge 2'
            ]
        );
        EmployeeTrackerProductionCrew::query()->updateOrCreate(
            ['role_title' => 'Employee Tracker Production crew 3 · Kwame Adebayo Metrohouse · Metrohouse'],
            [
                'role_title' => 'Employee Tracker Production crew 3 · Kwame Adebayo Metrohouse · Metrohouse',
                'shift_name' => 'close',
                'phone_no' => 'Lagos Phone 3',
                'hired_on' => '2026-12-10',
                'skill_name' => 'Kwame Adebayo Metrohouse',
                'badge_code' => 'Lagos Badge 3'
            ]
        );
        EmployeeTrackerProductionCrew::query()->updateOrCreate(
            ['role_title' => 'Employee Tracker Production crew 4 · Amina Abebe Metrohouse · Metrohouse'],
            [
                'role_title' => 'Employee Tracker Production crew 4 · Amina Abebe Metrohouse · Metrohouse',
                'shift_name' => 'night',
                'phone_no' => 'Lagos Phone 4',
                'hired_on' => '2026-12-11',
                'skill_name' => 'Amina Abebe Metrohouse',
                'badge_code' => 'Lagos Badge 4'
            ]
        );
        EmployeeTrackerProductionSupply::query()->updateOrCreate(
            ['item_name' => 'Employee Tracker Production supply 1 · Jelani Adebayo Metrohouse · Metrohouse'],
            [
                'item_name' => 'Employee Tracker Production supply 1 · Jelani Adebayo Metrohouse · Metrohouse',
                'sku_code' => 'Lagos Supplier SKU 1',
                'last_cost' => 3295.00,
                'quality_ok' => true,
                'warehouse_name' => 'Jelani Adebayo Metrohouse',
                'currency_code' => 'Lagos Currency 1'
            ]
        );
        EmployeeTrackerProductionSupply::query()->updateOrCreate(
            ['item_name' => 'Employee Tracker Production supply 2 · Zuri Abebe Metrohouse · Metrohouse'],
            [
                'item_name' => 'Employee Tracker Production supply 2 · Zuri Abebe Metrohouse · Metrohouse',
                'sku_code' => 'Lagos Supplier SKU 2',
                'last_cost' => 3319.00,
                'quality_ok' => false,
                'warehouse_name' => 'Zuri Abebe Metrohouse',
                'currency_code' => 'Lagos Currency 2'
            ]
        );
        EmployeeTrackerProductionSupply::query()->updateOrCreate(
            ['item_name' => 'Employee Tracker Production supply 3 · Kofi Adebayo Metrohouse · Metrohouse'],
            [
                'item_name' => 'Employee Tracker Production supply 3 · Kofi Adebayo Metrohouse · Metrohouse',
                'sku_code' => 'Lagos Supplier SKU 3',
                'last_cost' => 3343.00,
                'quality_ok' => true,
                'warehouse_name' => 'Kofi Adebayo Metrohouse',
                'currency_code' => 'Lagos Currency 3'
            ]
        );
        EmployeeTrackerProductionSupply::query()->updateOrCreate(
            ['item_name' => 'Employee Tracker Production supply 4 · Ayo Abebe Metrohouse · Metrohouse'],
            [
                'item_name' => 'Employee Tracker Production supply 4 · Ayo Abebe Metrohouse · Metrohouse',
                'sku_code' => 'Lagos Supplier SKU 4',
                'last_cost' => 3367.00,
                'quality_ok' => false,
                'warehouse_name' => 'Ayo Abebe Metrohouse',
                'currency_code' => 'Lagos Currency 4'
            ]
        );
        EmployeeTrackerProductionDiary::query()->updateOrCreate(
            ['witness_name' => 'Employee Tracker Production diary 1 · Imani Adebayo Metrohouse · Metrohouse'],
            [
                'witness_name' => 'Employee Tracker Production diary 1 · Imani Adebayo Metrohouse · Metrohouse',
                'public_flag' => true,
                'happened_on' => '2026-12-08',
                'happened_at' => '2026-12-08 08:15:00',
                'closed_flag' => true,
                'entry_body' => 'Employee Tracker Production diary 1 · Imani Adebayo Metrohouse · Metrohouse is a manufacturing row for Metrohouse in Lagos, Nigeria. The amount on this row is 3306.00 NGN. It belongs on the Diary · Metrohouse book and is not reused by another application.'
            ]
        );
        EmployeeTrackerProductionDiary::query()->updateOrCreate(
            ['witness_name' => 'Employee Tracker Production diary 2 · Thabo Abebe Metrohouse · Metrohouse'],
            [
                'witness_name' => 'Employee Tracker Production diary 2 · Thabo Abebe Metrohouse · Metrohouse',
                'public_flag' => false,
                'happened_on' => '2026-12-09',
                'happened_at' => '2026-12-09 09:15:00',
                'closed_flag' => false,
                'entry_body' => 'Employee Tracker Production diary 2 · Thabo Abebe Metrohouse · Metrohouse is a manufacturing row for Metrohouse in Lagos, Nigeria. The amount on this row is 3330.00 NGN. It belongs on the Diary · Metrohouse book and is not reused by another application.'
            ]
        );
        EmployeeTrackerProductionDiary::query()->updateOrCreate(
            ['witness_name' => 'Employee Tracker Production diary 3 · Nia Adebayo Metrohouse · Metrohouse'],
            [
                'witness_name' => 'Employee Tracker Production diary 3 · Nia Adebayo Metrohouse · Metrohouse',
                'public_flag' => true,
                'happened_on' => '2026-12-10',
                'happened_at' => '2026-12-10 10:15:00',
                'closed_flag' => true,
                'entry_body' => 'Employee Tracker Production diary 3 · Nia Adebayo Metrohouse · Metrohouse is a manufacturing row for Metrohouse in Lagos, Nigeria. The amount on this row is 3354.00 NGN. It belongs on the Diary · Metrohouse book and is not reused by another application.'
            ]
        );
        EmployeeTrackerProductionDiary::query()->updateOrCreate(
            ['witness_name' => 'Employee Tracker Production diary 4 · Sefu Abebe Metrohouse · Metrohouse'],
            [
                'witness_name' => 'Employee Tracker Production diary 4 · Sefu Abebe Metrohouse · Metrohouse',
                'public_flag' => false,
                'happened_on' => '2026-12-11',
                'happened_at' => '2026-12-11 11:15:00',
                'closed_flag' => false,
                'entry_body' => 'Employee Tracker Production diary 4 · Sefu Abebe Metrohouse · Metrohouse is a manufacturing row for Metrohouse in Lagos, Nigeria. The amount on this row is 3378.00 NGN. It belongs on the Diary · Metrohouse book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'employee-tracker-production-open'],
            [
                'title' => 'How Metrohouse opens Employee Tracker Production',
                'excerpt' => 'Employee Tracker Production is the operating desk Metrohouse uses in Lagos for manufacturing work: customers, stock, money, and the people on the plant.',
                'body' => 'Metrohouse in Lagos runs Employee Tracker Production from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'employee-tracker-production-monday'],
            [
                'title' => 'Employee Tracker Production Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Employee Tracker Production, then Money · Metrohouse, then Diary · Metrohouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
