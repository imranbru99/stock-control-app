<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StockControlAppRecord;
use App\Models\StockControlAppParty;
use App\Models\StockControlAppCash;
use App\Models\StockControlAppCrew;
use App\Models\StockControlAppSupply;
use App\Models\StockControlAppDiary;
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
                'name' => 'Cedarlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000003',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@stock-control-app.test'],
            [
                'name' => 'Amina Chowdhury Cedarlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000000031',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@stock-control-app.test'],
            [
                'name' => 'Yusuf Ahmed Cedarlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000000032',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedarlane',
            'legal_name' => 'Cedarlane Stock Control App',
            'tagline' => 'Stock Control App in Karachi',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '103 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000003',
            'company_email' => 'hello@stock-control-app.test',
            'whatsapp' => '9200000003',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'CEDA-0003',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StockControlAppRecord::query()->updateOrCreate(
            ['counter_name' => 'Stock Control App record 1 · Amina Chowdhury · Cedarlane'],
            [
                'counter_name' => 'Stock Control App record 1 · Amina Chowdhury · Cedarlane',
                'sku_code' => 'Karachi SKU 1',
                'aisle_code' => 'Karachi Aisle 1',
                'on_hand' => 5,
                'sold_on' => '2026-12-04',
                'handler_name' => 'Amina Chowdhury'
            ]
        );
        StockControlAppRecord::query()->updateOrCreate(
            ['counter_name' => 'Stock Control App record 2 · Yusuf Ahmed · Cedarlane'],
            [
                'counter_name' => 'Stock Control App record 2 · Yusuf Ahmed · Cedarlane',
                'sku_code' => 'Karachi SKU 2',
                'aisle_code' => 'Karachi Aisle 2',
                'on_hand' => 10,
                'sold_on' => '2026-12-05',
                'handler_name' => 'Yusuf Ahmed'
            ]
        );
        StockControlAppRecord::query()->updateOrCreate(
            ['counter_name' => 'Stock Control App record 3 · Noor Chowdhury · Cedarlane'],
            [
                'counter_name' => 'Stock Control App record 3 · Noor Chowdhury · Cedarlane',
                'sku_code' => 'Karachi SKU 3',
                'aisle_code' => 'Karachi Aisle 3',
                'on_hand' => 15,
                'sold_on' => '2026-12-06',
                'handler_name' => 'Noor Chowdhury'
            ]
        );
        StockControlAppRecord::query()->updateOrCreate(
            ['counter_name' => 'Stock Control App record 4 · Farid Ahmed · Cedarlane'],
            [
                'counter_name' => 'Stock Control App record 4 · Farid Ahmed · Cedarlane',
                'sku_code' => 'Karachi SKU 4',
                'aisle_code' => 'Karachi Aisle 4',
                'on_hand' => 20,
                'sold_on' => '2026-12-07',
                'handler_name' => 'Farid Ahmed'
            ]
        );
        StockControlAppParty::query()->updateOrCreate(
            ['shopper_name' => 'Stock Control App party 1 · Hana Chowdhury · Cedarlane'],
            [
                'shopper_name' => 'Stock Control App party 1 · Hana Chowdhury · Cedarlane',
                'loyalty_code' => 'Karachi Loyalty code 1',
                'visit_count' => 5,
                'lifetime_spend' => 108.00,
                'contact_name' => 'Hana Chowdhury',
                'approved_flag' => true
            ]
        );
        StockControlAppParty::query()->updateOrCreate(
            ['shopper_name' => 'Stock Control App party 2 · Imran Ahmed · Cedarlane'],
            [
                'shopper_name' => 'Stock Control App party 2 · Imran Ahmed · Cedarlane',
                'loyalty_code' => 'Karachi Loyalty code 2',
                'visit_count' => 10,
                'lifetime_spend' => 132.00,
                'contact_name' => 'Imran Ahmed',
                'approved_flag' => false
            ]
        );
        StockControlAppParty::query()->updateOrCreate(
            ['shopper_name' => 'Stock Control App party 3 · Sadia Chowdhury · Cedarlane'],
            [
                'shopper_name' => 'Stock Control App party 3 · Sadia Chowdhury · Cedarlane',
                'loyalty_code' => 'Karachi Loyalty code 3',
                'visit_count' => 15,
                'lifetime_spend' => 156.00,
                'contact_name' => 'Sadia Chowdhury',
                'approved_flag' => true
            ]
        );
        StockControlAppParty::query()->updateOrCreate(
            ['shopper_name' => 'Stock Control App party 4 · Rahim Ahmed · Cedarlane'],
            [
                'shopper_name' => 'Stock Control App party 4 · Rahim Ahmed · Cedarlane',
                'loyalty_code' => 'Karachi Loyalty code 4',
                'visit_count' => 20,
                'lifetime_spend' => 180.00,
                'contact_name' => 'Rahim Ahmed',
                'approved_flag' => false
            ]
        );
        StockControlAppCash::query()->updateOrCreate(
            ['money_title' => 'Stock Control App cash 1 · Lamia Chowdhury · Cedarlane'],
            [
                'money_title' => 'Stock Control App cash 1 · Lamia Chowdhury · Cedarlane',
                'payer_name' => 'Lamia Chowdhury',
                'due_on' => '2026-12-04',
                'net_amount' => 119.00,
                'paid_amount' => 119.00,
                'method_name' => 'cash'
            ]
        );
        StockControlAppCash::query()->updateOrCreate(
            ['money_title' => 'Stock Control App cash 2 · Kabir Ahmed · Cedarlane'],
            [
                'money_title' => 'Stock Control App cash 2 · Kabir Ahmed · Cedarlane',
                'payer_name' => 'Kabir Ahmed',
                'due_on' => '2026-12-05',
                'net_amount' => 143.00,
                'paid_amount' => 143.00,
                'method_name' => 'card'
            ]
        );
        StockControlAppCash::query()->updateOrCreate(
            ['money_title' => 'Stock Control App cash 3 · Nusrat Chowdhury · Cedarlane'],
            [
                'money_title' => 'Stock Control App cash 3 · Nusrat Chowdhury · Cedarlane',
                'payer_name' => 'Nusrat Chowdhury',
                'due_on' => '2026-12-06',
                'net_amount' => 167.00,
                'paid_amount' => 167.00,
                'method_name' => 'transfer'
            ]
        );
        StockControlAppCash::query()->updateOrCreate(
            ['money_title' => 'Stock Control App cash 4 · Tariq Ahmed · Cedarlane'],
            [
                'money_title' => 'Stock Control App cash 4 · Tariq Ahmed · Cedarlane',
                'payer_name' => 'Tariq Ahmed',
                'due_on' => '2026-12-07',
                'net_amount' => 191.00,
                'paid_amount' => 191.00,
                'method_name' => 'credit'
            ]
        );
        StockControlAppCrew::query()->updateOrCreate(
            ['crew_name' => 'Stock Control App crew 1 · Amina Chowdhury Cedarlane · Cedarlane'],
            [
                'crew_name' => 'Stock Control App crew 1 · Amina Chowdhury Cedarlane · Cedarlane',
                'role_title' => 'Karachi Role title 1',
                'hourly_rate' => 130.00,
                'active_crew' => true,
                'station_name' => 'Amina Chowdhury Cedarlane',
                'emergency_name' => 'Amina Chowdhury Cedarlane'
            ]
        );
        StockControlAppCrew::query()->updateOrCreate(
            ['crew_name' => 'Stock Control App crew 2 · Yusuf Ahmed Cedarlane · Cedarlane'],
            [
                'crew_name' => 'Stock Control App crew 2 · Yusuf Ahmed Cedarlane · Cedarlane',
                'role_title' => 'Karachi Role title 2',
                'hourly_rate' => 154.00,
                'active_crew' => false,
                'station_name' => 'Yusuf Ahmed Cedarlane',
                'emergency_name' => 'Yusuf Ahmed Cedarlane'
            ]
        );
        StockControlAppCrew::query()->updateOrCreate(
            ['crew_name' => 'Stock Control App crew 3 · Noor Chowdhury Cedarlane · Cedarlane'],
            [
                'crew_name' => 'Stock Control App crew 3 · Noor Chowdhury Cedarlane · Cedarlane',
                'role_title' => 'Karachi Role title 3',
                'hourly_rate' => 178.00,
                'active_crew' => true,
                'station_name' => 'Noor Chowdhury Cedarlane',
                'emergency_name' => 'Noor Chowdhury Cedarlane'
            ]
        );
        StockControlAppCrew::query()->updateOrCreate(
            ['crew_name' => 'Stock Control App crew 4 · Farid Ahmed Cedarlane · Cedarlane'],
            [
                'crew_name' => 'Stock Control App crew 4 · Farid Ahmed Cedarlane · Cedarlane',
                'role_title' => 'Karachi Role title 4',
                'hourly_rate' => 202.00,
                'active_crew' => false,
                'station_name' => 'Farid Ahmed Cedarlane',
                'emergency_name' => 'Farid Ahmed Cedarlane'
            ]
        );
        StockControlAppSupply::query()->updateOrCreate(
            ['supplier_name' => 'Stock Control App supply 1 · Hana Chowdhury Cedarlane · Cedarlane'],
            [
                'supplier_name' => 'Stock Control App supply 1 · Hana Chowdhury Cedarlane · Cedarlane',
                'item_name' => 'Hana Chowdhury Cedarlane',
                'last_cost' => 141.00,
                'next_delivery' => '2026-12-04',
                'preferred' => true,
                'currency_code' => 'Karachi Currency 1'
            ]
        );
        StockControlAppSupply::query()->updateOrCreate(
            ['supplier_name' => 'Stock Control App supply 2 · Imran Ahmed Cedarlane · Cedarlane'],
            [
                'supplier_name' => 'Stock Control App supply 2 · Imran Ahmed Cedarlane · Cedarlane',
                'item_name' => 'Imran Ahmed Cedarlane',
                'last_cost' => 165.00,
                'next_delivery' => '2026-12-05',
                'preferred' => false,
                'currency_code' => 'Karachi Currency 2'
            ]
        );
        StockControlAppSupply::query()->updateOrCreate(
            ['supplier_name' => 'Stock Control App supply 3 · Sadia Chowdhury Cedarlane · Cedarlane'],
            [
                'supplier_name' => 'Stock Control App supply 3 · Sadia Chowdhury Cedarlane · Cedarlane',
                'item_name' => 'Sadia Chowdhury Cedarlane',
                'last_cost' => 189.00,
                'next_delivery' => '2026-12-06',
                'preferred' => true,
                'currency_code' => 'Karachi Currency 3'
            ]
        );
        StockControlAppSupply::query()->updateOrCreate(
            ['supplier_name' => 'Stock Control App supply 4 · Rahim Ahmed Cedarlane · Cedarlane'],
            [
                'supplier_name' => 'Stock Control App supply 4 · Rahim Ahmed Cedarlane · Cedarlane',
                'item_name' => 'Rahim Ahmed Cedarlane',
                'last_cost' => 213.00,
                'next_delivery' => '2026-12-07',
                'preferred' => false,
                'currency_code' => 'Karachi Currency 4'
            ]
        );
        StockControlAppDiary::query()->updateOrCreate(
            ['entry_title' => 'Stock Control App diary 1 · Lamia Chowdhury Cedarlane · Cedarlane'],
            [
                'entry_title' => 'Stock Control App diary 1 · Lamia Chowdhury Cedarlane · Cedarlane',
                'happened_on' => '2026-12-04',
                'follow_up_on' => '2026-12-04',
                'closed_flag' => true,
                'witness_name' => 'Lamia Chowdhury Cedarlane',
                'public_flag' => true
            ]
        );
        StockControlAppDiary::query()->updateOrCreate(
            ['entry_title' => 'Stock Control App diary 2 · Kabir Ahmed Cedarlane · Cedarlane'],
            [
                'entry_title' => 'Stock Control App diary 2 · Kabir Ahmed Cedarlane · Cedarlane',
                'happened_on' => '2026-12-05',
                'follow_up_on' => '2026-12-05',
                'closed_flag' => false,
                'witness_name' => 'Kabir Ahmed Cedarlane',
                'public_flag' => false
            ]
        );
        StockControlAppDiary::query()->updateOrCreate(
            ['entry_title' => 'Stock Control App diary 3 · Nusrat Chowdhury Cedarlane · Cedarlane'],
            [
                'entry_title' => 'Stock Control App diary 3 · Nusrat Chowdhury Cedarlane · Cedarlane',
                'happened_on' => '2026-12-06',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => true,
                'witness_name' => 'Nusrat Chowdhury Cedarlane',
                'public_flag' => true
            ]
        );
        StockControlAppDiary::query()->updateOrCreate(
            ['entry_title' => 'Stock Control App diary 4 · Tariq Ahmed Cedarlane · Cedarlane'],
            [
                'entry_title' => 'Stock Control App diary 4 · Tariq Ahmed Cedarlane · Cedarlane',
                'happened_on' => '2026-12-07',
                'follow_up_on' => '2026-12-07',
                'closed_flag' => false,
                'witness_name' => 'Tariq Ahmed Cedarlane',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'stock-control-app-open'],
            [
                'title' => 'How Cedarlane opens Stock Control App',
                'excerpt' => 'Cedarlane keeps Stock Control App on one screen so a retail team in Karachi can see jobs, stock, and cash together.',
                'body' => 'Cedarlane in Karachi runs Stock Control App from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'stock-control-app-monday'],
            [
                'title' => 'Stock Control App Monday checklist',
                'category' => 'retail',
                'body' => 'Open Stock Control App, then Money · Cedarlane, then Diary · Cedarlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
