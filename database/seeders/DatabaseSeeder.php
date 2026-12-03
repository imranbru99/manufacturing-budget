<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ManufacturingBudgetRecord;
use App\Models\ManufacturingBudgetParty;
use App\Models\ManufacturingBudgetCash;
use App\Models\ManufacturingBudgetCrew;
use App\Models\ManufacturingBudgetSupply;
use App\Models\ManufacturingBudgetDiary;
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
                'name' => 'Swifthouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000175',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@manufacturing-budget.test'],
            [
                'name' => 'Hana Tan Swifthouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000001751',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@manufacturing-budget.test'],
            [
                'name' => 'Kenji Pham Swifthouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000001752',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swifthouse',
            'legal_name' => 'Swifthouse Manufacturing Budget',
            'tagline' => 'Manufacturing Budget in Shanghai',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '275 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000175',
            'company_email' => 'hello@manufacturing-budget.test',
            'whatsapp' => '8600000175',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'SWIF-0175',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ManufacturingBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Manufacturing Budget record 1 · Hana Tan Swifthouse · Swifthouse'],
            [
                'budget_name' => 'Manufacturing Budget record 1 · Hana Tan Swifthouse · Swifthouse',
                'period_label' => 'Shanghai Period 1',
                'planned_amt' => 3365.00,
                'qty_good' => 87,
                'unit_cost' => 3365.00,
                'released' => true
            ]
        );
        ManufacturingBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Manufacturing Budget record 2 · Kenji Pham Swifthouse · Swifthouse'],
            [
                'budget_name' => 'Manufacturing Budget record 2 · Kenji Pham Swifthouse · Swifthouse',
                'period_label' => 'Shanghai Period 2',
                'planned_amt' => 3389.00,
                'qty_good' => 2,
                'unit_cost' => 3389.00,
                'released' => false
            ]
        );
        ManufacturingBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Manufacturing Budget record 3 · Mei Tan Swifthouse · Swifthouse'],
            [
                'budget_name' => 'Manufacturing Budget record 3 · Mei Tan Swifthouse · Swifthouse',
                'period_label' => 'Shanghai Period 3',
                'planned_amt' => 3413.00,
                'qty_good' => 7,
                'unit_cost' => 3413.00,
                'released' => true
            ]
        );
        ManufacturingBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Manufacturing Budget record 4 · Sora Pham Swifthouse · Swifthouse'],
            [
                'budget_name' => 'Manufacturing Budget record 4 · Sora Pham Swifthouse · Swifthouse',
                'period_label' => 'Shanghai Period 4',
                'planned_amt' => 3437.00,
                'qty_good' => 12,
                'unit_cost' => 3437.00,
                'released' => false
            ]
        );
        ManufacturingBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Budget party 1 · Minh Tan Swifthouse · Swifthouse'],
            [
                'account_name' => 'Manufacturing Budget party 1 · Minh Tan Swifthouse · Swifthouse',
                'contact_name' => 'Minh Tan Swifthouse',
                'city_name' => 'Minh Tan Swifthouse',
                'account_note' => 'Manufacturing Budget party 1 · Minh Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3376.00 CNY. It belongs on the Accounts · Manufacturing Budget book and is not reused by another application.',
                'channel_name' => 'Minh Tan Swifthouse',
                'condition_note' => 'Manufacturing Budget party 1 · Minh Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3376.00 CNY. It belongs on the Accounts · Manufacturing Budget book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Budget party 2 · Aya Pham Swifthouse · Swifthouse'],
            [
                'account_name' => 'Manufacturing Budget party 2 · Aya Pham Swifthouse · Swifthouse',
                'contact_name' => 'Aya Pham Swifthouse',
                'city_name' => 'Aya Pham Swifthouse',
                'account_note' => 'Manufacturing Budget party 2 · Aya Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3400.00 CNY. It belongs on the Accounts · Manufacturing Budget book and is not reused by another application.',
                'channel_name' => 'Aya Pham Swifthouse',
                'condition_note' => 'Manufacturing Budget party 2 · Aya Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3400.00 CNY. It belongs on the Accounts · Manufacturing Budget book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Budget party 3 · Wei Tan Swifthouse · Swifthouse'],
            [
                'account_name' => 'Manufacturing Budget party 3 · Wei Tan Swifthouse · Swifthouse',
                'contact_name' => 'Wei Tan Swifthouse',
                'city_name' => 'Wei Tan Swifthouse',
                'account_note' => 'Manufacturing Budget party 3 · Wei Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3424.00 CNY. It belongs on the Accounts · Manufacturing Budget book and is not reused by another application.',
                'channel_name' => 'Wei Tan Swifthouse',
                'condition_note' => 'Manufacturing Budget party 3 · Wei Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3424.00 CNY. It belongs on the Accounts · Manufacturing Budget book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Budget party 4 · Haruto Pham Swifthouse · Swifthouse'],
            [
                'account_name' => 'Manufacturing Budget party 4 · Haruto Pham Swifthouse · Swifthouse',
                'contact_name' => 'Haruto Pham Swifthouse',
                'city_name' => 'Haruto Pham Swifthouse',
                'account_note' => 'Manufacturing Budget party 4 · Haruto Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3448.00 CNY. It belongs on the Accounts · Manufacturing Budget book and is not reused by another application.',
                'channel_name' => 'Haruto Pham Swifthouse',
                'condition_note' => 'Manufacturing Budget party 4 · Haruto Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3448.00 CNY. It belongs on the Accounts · Manufacturing Budget book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Budget cash 1 · Linh Tan Swifthouse · Swifthouse'],
            [
                'payer_name' => 'Manufacturing Budget cash 1 · Linh Tan Swifthouse · Swifthouse',
                'issued_on' => '2026-12-14',
                'due_on' => '2026-12-14',
                'currency_code' => 'Shanghai Currency 1',
                'late_fee' => 3387.00,
                'money_note' => 'Manufacturing Budget cash 1 · Linh Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3387.00 CNY. It belongs on the Money · Swifthouse book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Budget cash 2 · Jiwoo Pham Swifthouse · Swifthouse'],
            [
                'payer_name' => 'Manufacturing Budget cash 2 · Jiwoo Pham Swifthouse · Swifthouse',
                'issued_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'currency_code' => 'Shanghai Currency 2',
                'late_fee' => 3411.00,
                'money_note' => 'Manufacturing Budget cash 2 · Jiwoo Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3411.00 CNY. It belongs on the Money · Swifthouse book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Budget cash 3 · An Tan Swifthouse · Swifthouse'],
            [
                'payer_name' => 'Manufacturing Budget cash 3 · An Tan Swifthouse · Swifthouse',
                'issued_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'currency_code' => 'Shanghai Currency 3',
                'late_fee' => 3435.00,
                'money_note' => 'Manufacturing Budget cash 3 · An Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3435.00 CNY. It belongs on the Money · Swifthouse book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Budget cash 4 · Riku Pham Swifthouse · Swifthouse'],
            [
                'payer_name' => 'Manufacturing Budget cash 4 · Riku Pham Swifthouse · Swifthouse',
                'issued_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'currency_code' => 'Shanghai Currency 4',
                'late_fee' => 3459.00,
                'money_note' => 'Manufacturing Budget cash 4 · Riku Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3459.00 CNY. It belongs on the Money · Swifthouse book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Budget crew 1 · Hana Tan Swifthouse · Swifthouse'],
            [
                'role_title' => 'Manufacturing Budget crew 1 · Hana Tan Swifthouse · Swifthouse',
                'shift_name' => 'open',
                'phone_no' => 'Shanghai Phone 1',
                'station_name' => 'Hana Tan Swifthouse',
                'crew_note' => 'Manufacturing Budget crew 1 · Hana Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3398.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'language_name' => 'Hana Tan Swifthouse'
            ]
        );
        ManufacturingBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Budget crew 2 · Kenji Pham Swifthouse · Swifthouse'],
            [
                'role_title' => 'Manufacturing Budget crew 2 · Kenji Pham Swifthouse · Swifthouse',
                'shift_name' => 'mid',
                'phone_no' => 'Shanghai Phone 2',
                'station_name' => 'Kenji Pham Swifthouse',
                'crew_note' => 'Manufacturing Budget crew 2 · Kenji Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3422.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'language_name' => 'Kenji Pham Swifthouse'
            ]
        );
        ManufacturingBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Budget crew 3 · Mei Tan Swifthouse · Swifthouse'],
            [
                'role_title' => 'Manufacturing Budget crew 3 · Mei Tan Swifthouse · Swifthouse',
                'shift_name' => 'close',
                'phone_no' => 'Shanghai Phone 3',
                'station_name' => 'Mei Tan Swifthouse',
                'crew_note' => 'Manufacturing Budget crew 3 · Mei Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3446.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'language_name' => 'Mei Tan Swifthouse'
            ]
        );
        ManufacturingBudgetCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Budget crew 4 · Sora Pham Swifthouse · Swifthouse'],
            [
                'role_title' => 'Manufacturing Budget crew 4 · Sora Pham Swifthouse · Swifthouse',
                'shift_name' => 'night',
                'phone_no' => 'Shanghai Phone 4',
                'station_name' => 'Sora Pham Swifthouse',
                'crew_note' => 'Manufacturing Budget crew 4 · Sora Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3470.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.',
                'language_name' => 'Sora Pham Swifthouse'
            ]
        );
        ManufacturingBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Budget supply 1 · Minh Tan Swifthouse · Swifthouse'],
            [
                'item_name' => 'Manufacturing Budget supply 1 · Minh Tan Swifthouse · Swifthouse',
                'sku_code' => 'Shanghai Supplier SKU 1',
                'lead_days' => 87,
                'min_order' => 87,
                'warehouse_name' => 'Minh Tan Swifthouse',
                'supply_note' => 'Manufacturing Budget supply 1 · Minh Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3409.00 CNY. It belongs on the Suppliers · Manufacturing Budget book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Budget supply 2 · Aya Pham Swifthouse · Swifthouse'],
            [
                'item_name' => 'Manufacturing Budget supply 2 · Aya Pham Swifthouse · Swifthouse',
                'sku_code' => 'Shanghai Supplier SKU 2',
                'lead_days' => 2,
                'min_order' => 2,
                'warehouse_name' => 'Aya Pham Swifthouse',
                'supply_note' => 'Manufacturing Budget supply 2 · Aya Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3433.00 CNY. It belongs on the Suppliers · Manufacturing Budget book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Budget supply 3 · Wei Tan Swifthouse · Swifthouse'],
            [
                'item_name' => 'Manufacturing Budget supply 3 · Wei Tan Swifthouse · Swifthouse',
                'sku_code' => 'Shanghai Supplier SKU 3',
                'lead_days' => 7,
                'min_order' => 7,
                'warehouse_name' => 'Wei Tan Swifthouse',
                'supply_note' => 'Manufacturing Budget supply 3 · Wei Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3457.00 CNY. It belongs on the Suppliers · Manufacturing Budget book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Budget supply 4 · Haruto Pham Swifthouse · Swifthouse'],
            [
                'item_name' => 'Manufacturing Budget supply 4 · Haruto Pham Swifthouse · Swifthouse',
                'sku_code' => 'Shanghai Supplier SKU 4',
                'lead_days' => 12,
                'min_order' => 12,
                'warehouse_name' => 'Haruto Pham Swifthouse',
                'supply_note' => 'Manufacturing Budget supply 4 · Haruto Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3481.00 CNY. It belongs on the Suppliers · Manufacturing Budget book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetDiary::query()->updateOrCreate(
            ['witness_name' => 'Manufacturing Budget diary 1 · Linh Tan Swifthouse · Swifthouse'],
            [
                'witness_name' => 'Manufacturing Budget diary 1 · Linh Tan Swifthouse · Swifthouse',
                'attachment_ref' => 'Shanghai File reference 1',
                'minutes_spent' => 87,
                'happened_on' => '2026-12-14',
                'happened_at' => '2026-12-14 08:15:00',
                'entry_body' => 'Manufacturing Budget diary 1 · Linh Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3420.00 CNY. It belongs on the Diary · Swifthouse book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetDiary::query()->updateOrCreate(
            ['witness_name' => 'Manufacturing Budget diary 2 · Jiwoo Pham Swifthouse · Swifthouse'],
            [
                'witness_name' => 'Manufacturing Budget diary 2 · Jiwoo Pham Swifthouse · Swifthouse',
                'attachment_ref' => 'Shanghai File reference 2',
                'minutes_spent' => 2,
                'happened_on' => '2026-12-15',
                'happened_at' => '2026-12-15 09:15:00',
                'entry_body' => 'Manufacturing Budget diary 2 · Jiwoo Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3444.00 CNY. It belongs on the Diary · Swifthouse book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetDiary::query()->updateOrCreate(
            ['witness_name' => 'Manufacturing Budget diary 3 · An Tan Swifthouse · Swifthouse'],
            [
                'witness_name' => 'Manufacturing Budget diary 3 · An Tan Swifthouse · Swifthouse',
                'attachment_ref' => 'Shanghai File reference 3',
                'minutes_spent' => 7,
                'happened_on' => '2026-12-16',
                'happened_at' => '2026-12-16 10:15:00',
                'entry_body' => 'Manufacturing Budget diary 3 · An Tan Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3468.00 CNY. It belongs on the Diary · Swifthouse book and is not reused by another application.'
            ]
        );
        ManufacturingBudgetDiary::query()->updateOrCreate(
            ['witness_name' => 'Manufacturing Budget diary 4 · Riku Pham Swifthouse · Swifthouse'],
            [
                'witness_name' => 'Manufacturing Budget diary 4 · Riku Pham Swifthouse · Swifthouse',
                'attachment_ref' => 'Shanghai File reference 4',
                'minutes_spent' => 12,
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 11:15:00',
                'entry_body' => 'Manufacturing Budget diary 4 · Riku Pham Swifthouse · Swifthouse is a manufacturing row for Swifthouse in Shanghai, China. The amount on this row is 3492.00 CNY. It belongs on the Diary · Swifthouse book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'manufacturing-budget-open'],
            [
                'title' => 'How Swifthouse opens Manufacturing Budget',
                'excerpt' => 'Swifthouse\'s Manufacturing Budget is the manufacturing record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Swifthouse in Shanghai runs Manufacturing Budget from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'manufacturing-budget-monday'],
            [
                'title' => 'Manufacturing Budget Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Manufacturing Budget, then Money · Swifthouse, then Diary · Swifthouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
