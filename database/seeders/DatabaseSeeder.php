<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DefectTrackerRecord;
use App\Models\DefectTrackerParty;
use App\Models\DefectTrackerCash;
use App\Models\DefectTrackerCrew;
use App\Models\DefectTrackerSupply;
use App\Models\DefectTrackerDiary;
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
                'name' => 'Primehouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000167',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@defect-tracker.test'],
            [
                'name' => 'Amara Nkrumah Primehouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000001671',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@defect-tracker.test'],
            [
                'name' => 'Chika Mensah Primehouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000001672',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primehouse',
            'legal_name' => 'Primehouse Defect Tracker',
            'tagline' => 'Defect Tracker in Casablanca',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '267 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000167',
            'company_email' => 'hello@defect-tracker.test',
            'whatsapp' => '21200000167',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'PRIM-0167',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DefectTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Defect Tracker record 1 · Amara Nkrumah Primehouse · Primehouse'],
            [
                'work_order_no' => 'Defect Tracker record 1 · Amara Nkrumah Primehouse · Primehouse',
                'batch_code' => 'Casablanca Batch 1',
                'qty_good' => 79,
                'released' => true,
                'reference_code' => 'Casablanca Reference 1',
                'sequence_no' => 79
            ]
        );
        DefectTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Defect Tracker record 2 · Chika Mensah Primehouse · Primehouse'],
            [
                'work_order_no' => 'Defect Tracker record 2 · Chika Mensah Primehouse · Primehouse',
                'batch_code' => 'Casablanca Batch 2',
                'qty_good' => 84,
                'released' => false,
                'reference_code' => 'Casablanca Reference 2',
                'sequence_no' => 84
            ]
        );
        DefectTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Defect Tracker record 3 · Kwame Nkrumah Primehouse · Primehouse'],
            [
                'work_order_no' => 'Defect Tracker record 3 · Kwame Nkrumah Primehouse · Primehouse',
                'batch_code' => 'Casablanca Batch 3',
                'qty_good' => 89,
                'released' => true,
                'reference_code' => 'Casablanca Reference 3',
                'sequence_no' => 89
            ]
        );
        DefectTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Defect Tracker record 4 · Amina Mensah Primehouse · Primehouse'],
            [
                'work_order_no' => 'Defect Tracker record 4 · Amina Mensah Primehouse · Primehouse',
                'batch_code' => 'Casablanca Batch 4',
                'qty_good' => 4,
                'released' => false,
                'reference_code' => 'Casablanca Reference 4',
                'sequence_no' => 4
            ]
        );
        DefectTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Defect Tracker party 1 · Jelani Nkrumah Primehouse · Primehouse'],
            [
                'account_name' => 'Defect Tracker party 1 · Jelani Nkrumah Primehouse · Primehouse',
                'contact_name' => 'Jelani Nkrumah Primehouse',
                'city_name' => 'Jelani Nkrumah Primehouse',
                'credit_ok' => true,
                'window_start' => '2026-12-06 08:15:00',
                'external_ref' => 'Casablanca External reference 1'
            ]
        );
        DefectTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Defect Tracker party 2 · Zuri Mensah Primehouse · Primehouse'],
            [
                'account_name' => 'Defect Tracker party 2 · Zuri Mensah Primehouse · Primehouse',
                'contact_name' => 'Zuri Mensah Primehouse',
                'city_name' => 'Zuri Mensah Primehouse',
                'credit_ok' => false,
                'window_start' => '2026-12-07 09:15:00',
                'external_ref' => 'Casablanca External reference 2'
            ]
        );
        DefectTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Defect Tracker party 3 · Kofi Nkrumah Primehouse · Primehouse'],
            [
                'account_name' => 'Defect Tracker party 3 · Kofi Nkrumah Primehouse · Primehouse',
                'contact_name' => 'Kofi Nkrumah Primehouse',
                'city_name' => 'Kofi Nkrumah Primehouse',
                'credit_ok' => true,
                'window_start' => '2026-12-08 10:15:00',
                'external_ref' => 'Casablanca External reference 3'
            ]
        );
        DefectTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Defect Tracker party 4 · Ayo Mensah Primehouse · Primehouse'],
            [
                'account_name' => 'Defect Tracker party 4 · Ayo Mensah Primehouse · Primehouse',
                'contact_name' => 'Ayo Mensah Primehouse',
                'city_name' => 'Ayo Mensah Primehouse',
                'credit_ok' => false,
                'window_start' => '2026-12-09 11:15:00',
                'external_ref' => 'Casablanca External reference 4'
            ]
        );
        DefectTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Defect Tracker cash 1 · Imani Nkrumah Primehouse · Primehouse'],
            [
                'payer_name' => 'Defect Tracker cash 1 · Imani Nkrumah Primehouse · Primehouse',
                'issued_on' => '2026-12-06',
                'due_on' => '2026-12-06',
                'tax_amount' => 3235.00,
                'reference_code' => 'Casablanca Reference 1',
                'currency_code' => 'Casablanca Currency 1'
            ]
        );
        DefectTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Defect Tracker cash 2 · Thabo Mensah Primehouse · Primehouse'],
            [
                'payer_name' => 'Defect Tracker cash 2 · Thabo Mensah Primehouse · Primehouse',
                'issued_on' => '2026-12-07',
                'due_on' => '2026-12-07',
                'tax_amount' => 3259.00,
                'reference_code' => 'Casablanca Reference 2',
                'currency_code' => 'Casablanca Currency 2'
            ]
        );
        DefectTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Defect Tracker cash 3 · Nia Nkrumah Primehouse · Primehouse'],
            [
                'payer_name' => 'Defect Tracker cash 3 · Nia Nkrumah Primehouse · Primehouse',
                'issued_on' => '2026-12-08',
                'due_on' => '2026-12-08',
                'tax_amount' => 3283.00,
                'reference_code' => 'Casablanca Reference 3',
                'currency_code' => 'Casablanca Currency 3'
            ]
        );
        DefectTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Defect Tracker cash 4 · Sefu Mensah Primehouse · Primehouse'],
            [
                'payer_name' => 'Defect Tracker cash 4 · Sefu Mensah Primehouse · Primehouse',
                'issued_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'tax_amount' => 3307.00,
                'reference_code' => 'Casablanca Reference 4',
                'currency_code' => 'Casablanca Currency 4'
            ]
        );
        DefectTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Defect Tracker crew 1 · Amara Nkrumah Primehouse · Primehouse'],
            [
                'role_title' => 'Defect Tracker crew 1 · Amara Nkrumah Primehouse · Primehouse',
                'shift_name' => 'open',
                'hourly_rate' => 3246.00,
                'overtime_ok' => true,
                'badge_code' => 'Casablanca Badge 1',
                'language_name' => 'Amara Nkrumah Primehouse'
            ]
        );
        DefectTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Defect Tracker crew 2 · Chika Mensah Primehouse · Primehouse'],
            [
                'role_title' => 'Defect Tracker crew 2 · Chika Mensah Primehouse · Primehouse',
                'shift_name' => 'mid',
                'hourly_rate' => 3270.00,
                'overtime_ok' => false,
                'badge_code' => 'Casablanca Badge 2',
                'language_name' => 'Chika Mensah Primehouse'
            ]
        );
        DefectTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Defect Tracker crew 3 · Kwame Nkrumah Primehouse · Primehouse'],
            [
                'role_title' => 'Defect Tracker crew 3 · Kwame Nkrumah Primehouse · Primehouse',
                'shift_name' => 'close',
                'hourly_rate' => 3294.00,
                'overtime_ok' => true,
                'badge_code' => 'Casablanca Badge 3',
                'language_name' => 'Kwame Nkrumah Primehouse'
            ]
        );
        DefectTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Defect Tracker crew 4 · Amina Mensah Primehouse · Primehouse'],
            [
                'role_title' => 'Defect Tracker crew 4 · Amina Mensah Primehouse · Primehouse',
                'shift_name' => 'night',
                'hourly_rate' => 3318.00,
                'overtime_ok' => false,
                'badge_code' => 'Casablanca Badge 4',
                'language_name' => 'Amina Mensah Primehouse'
            ]
        );
        DefectTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Defect Tracker supply 1 · Jelani Nkrumah Primehouse · Primehouse'],
            [
                'item_name' => 'Defect Tracker supply 1 · Jelani Nkrumah Primehouse · Primehouse',
                'sku_code' => 'Casablanca Supplier SKU 1',
                'last_cost' => 3257.00,
                'contact_name' => 'Jelani Nkrumah Primehouse',
                'quality_ok' => true,
                'currency_code' => 'Casablanca Currency 1'
            ]
        );
        DefectTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Defect Tracker supply 2 · Zuri Mensah Primehouse · Primehouse'],
            [
                'item_name' => 'Defect Tracker supply 2 · Zuri Mensah Primehouse · Primehouse',
                'sku_code' => 'Casablanca Supplier SKU 2',
                'last_cost' => 3281.00,
                'contact_name' => 'Zuri Mensah Primehouse',
                'quality_ok' => false,
                'currency_code' => 'Casablanca Currency 2'
            ]
        );
        DefectTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Defect Tracker supply 3 · Kofi Nkrumah Primehouse · Primehouse'],
            [
                'item_name' => 'Defect Tracker supply 3 · Kofi Nkrumah Primehouse · Primehouse',
                'sku_code' => 'Casablanca Supplier SKU 3',
                'last_cost' => 3305.00,
                'contact_name' => 'Kofi Nkrumah Primehouse',
                'quality_ok' => true,
                'currency_code' => 'Casablanca Currency 3'
            ]
        );
        DefectTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Defect Tracker supply 4 · Ayo Mensah Primehouse · Primehouse'],
            [
                'item_name' => 'Defect Tracker supply 4 · Ayo Mensah Primehouse · Primehouse',
                'sku_code' => 'Casablanca Supplier SKU 4',
                'last_cost' => 3329.00,
                'contact_name' => 'Ayo Mensah Primehouse',
                'quality_ok' => false,
                'currency_code' => 'Casablanca Currency 4'
            ]
        );
        DefectTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Defect Tracker diary 1 · Imani Nkrumah Primehouse · Primehouse'],
            [
                'witness_name' => 'Defect Tracker diary 1 · Imani Nkrumah Primehouse · Primehouse',
                'attachment_ref' => 'Casablanca File reference 1',
                'diary_note' => 'Defect Tracker diary 1 · Imani Nkrumah Primehouse · Primehouse is a manufacturing row for Primehouse in Casablanca, Morocco. The amount on this row is 3268.00 MAD. It belongs on the Diary · Primehouse book and is not reused by another application.',
                'happened_on' => '2026-12-06',
                'happened_at' => '2026-12-06 08:15:00',
                'follow_up_on' => '2026-12-06'
            ]
        );
        DefectTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Defect Tracker diary 2 · Thabo Mensah Primehouse · Primehouse'],
            [
                'witness_name' => 'Defect Tracker diary 2 · Thabo Mensah Primehouse · Primehouse',
                'attachment_ref' => 'Casablanca File reference 2',
                'diary_note' => 'Defect Tracker diary 2 · Thabo Mensah Primehouse · Primehouse is a manufacturing row for Primehouse in Casablanca, Morocco. The amount on this row is 3292.00 MAD. It belongs on the Diary · Primehouse book and is not reused by another application.',
                'happened_on' => '2026-12-07',
                'happened_at' => '2026-12-07 09:15:00',
                'follow_up_on' => '2026-12-07'
            ]
        );
        DefectTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Defect Tracker diary 3 · Nia Nkrumah Primehouse · Primehouse'],
            [
                'witness_name' => 'Defect Tracker diary 3 · Nia Nkrumah Primehouse · Primehouse',
                'attachment_ref' => 'Casablanca File reference 3',
                'diary_note' => 'Defect Tracker diary 3 · Nia Nkrumah Primehouse · Primehouse is a manufacturing row for Primehouse in Casablanca, Morocco. The amount on this row is 3316.00 MAD. It belongs on the Diary · Primehouse book and is not reused by another application.',
                'happened_on' => '2026-12-08',
                'happened_at' => '2026-12-08 10:15:00',
                'follow_up_on' => '2026-12-08'
            ]
        );
        DefectTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Defect Tracker diary 4 · Sefu Mensah Primehouse · Primehouse'],
            [
                'witness_name' => 'Defect Tracker diary 4 · Sefu Mensah Primehouse · Primehouse',
                'attachment_ref' => 'Casablanca File reference 4',
                'diary_note' => 'Defect Tracker diary 4 · Sefu Mensah Primehouse · Primehouse is a manufacturing row for Primehouse in Casablanca, Morocco. The amount on this row is 3340.00 MAD. It belongs on the Diary · Primehouse book and is not reused by another application.',
                'happened_on' => '2026-12-09',
                'happened_at' => '2026-12-09 11:15:00',
                'follow_up_on' => '2026-12-09'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'defect-tracker-open'],
            [
                'title' => 'How Primehouse opens Defect Tracker',
                'excerpt' => 'Primehouse\'s Defect Tracker is the manufacturing record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Primehouse in Casablanca runs Defect Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'defect-tracker-monday'],
            [
                'title' => 'Defect Tracker Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Defect Tracker, then Money · Primehouse, then Diary · Primehouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
