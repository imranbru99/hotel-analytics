<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelAnalyticsRecord;
use App\Models\HotelAnalyticsParty;
use App\Models\HotelAnalyticsCash;
use App\Models\HotelAnalyticsCrew;
use App\Models\HotelAnalyticsSupply;
use App\Models\HotelAnalyticsDiary;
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
                'name' => 'Ambermill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000563',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-analytics.test'],
            [
                'name' => 'Mateo Ibarra Ambermill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000005631',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-analytics.test'],
            [
                'name' => 'Sofia Fernandes Ambermill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000005632',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ambermill',
            'legal_name' => 'Ambermill Hotel Analytics',
            'tagline' => 'Hotel Analytics in Buenos Aires',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '663 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000563',
            'company_email' => 'hello@hotel-analytics.test',
            'whatsapp' => '5400000563',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'AMBE-0563',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelAnalyticsRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Analytics record 1 · Mateo Ibarra Ambermill · Ambermill'],
            [
                'folio_no' => 'Hotel Analytics record 1 · Mateo Ibarra Ambermill · Ambermill',
                'room_code' => 'Buenos Aires Room 1',
                'checked_in' => true,
                'opened_on' => '2026-12-24',
                'source_name' => 'Mateo Ibarra Ambermill',
                'sequence_no' => 25
            ]
        );
        HotelAnalyticsRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Analytics record 2 · Sofia Fernandes Ambermill · Ambermill'],
            [
                'folio_no' => 'Hotel Analytics record 2 · Sofia Fernandes Ambermill · Ambermill',
                'room_code' => 'Buenos Aires Room 2',
                'checked_in' => false,
                'opened_on' => '2026-12-25',
                'source_name' => 'Sofia Fernandes Ambermill',
                'sequence_no' => 30
            ]
        );
        HotelAnalyticsRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Analytics record 3 · Camila Ibarra Ambermill · Ambermill'],
            [
                'folio_no' => 'Hotel Analytics record 3 · Camila Ibarra Ambermill · Ambermill',
                'room_code' => 'Buenos Aires Room 3',
                'checked_in' => true,
                'opened_on' => '2026-12-26',
                'source_name' => 'Camila Ibarra Ambermill',
                'sequence_no' => 35
            ]
        );
        HotelAnalyticsRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Analytics record 4 · Andre Fernandes Ambermill · Ambermill'],
            [
                'folio_no' => 'Hotel Analytics record 4 · Andre Fernandes Ambermill · Ambermill',
                'room_code' => 'Buenos Aires Room 4',
                'checked_in' => false,
                'opened_on' => '2026-12-27',
                'source_name' => 'Andre Fernandes Ambermill',
                'sequence_no' => 40
            ]
        );
        HotelAnalyticsParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Analytics party 1 · Lucia Ibarra Ambermill · Ambermill'],
            [
                'guest_name' => 'Hotel Analytics party 1 · Lucia Ibarra Ambermill · Ambermill',
                'folio_no' => 'Buenos Aires Folio 1',
                'nights' => 25,
                'opened_on' => '2026-12-24',
                'handler_name' => 'Lucia Ibarra Ambermill',
                'approved_flag' => true
            ]
        );
        HotelAnalyticsParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Analytics party 2 · Diego Fernandes Ambermill · Ambermill'],
            [
                'guest_name' => 'Hotel Analytics party 2 · Diego Fernandes Ambermill · Ambermill',
                'folio_no' => 'Buenos Aires Folio 2',
                'nights' => 30,
                'opened_on' => '2026-12-25',
                'handler_name' => 'Diego Fernandes Ambermill',
                'approved_flag' => false
            ]
        );
        HotelAnalyticsParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Analytics party 3 · Valentina Ibarra Ambermill · Ambermill'],
            [
                'guest_name' => 'Hotel Analytics party 3 · Valentina Ibarra Ambermill · Ambermill',
                'folio_no' => 'Buenos Aires Folio 3',
                'nights' => 35,
                'opened_on' => '2026-12-26',
                'handler_name' => 'Valentina Ibarra Ambermill',
                'approved_flag' => true
            ]
        );
        HotelAnalyticsParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Analytics party 4 · Noah Fernandes Ambermill · Ambermill'],
            [
                'guest_name' => 'Hotel Analytics party 4 · Noah Fernandes Ambermill · Ambermill',
                'folio_no' => 'Buenos Aires Folio 4',
                'nights' => 40,
                'opened_on' => '2026-12-27',
                'handler_name' => 'Noah Fernandes Ambermill',
                'approved_flag' => false
            ]
        );
        HotelAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Analytics cash 1 · Isabella Ibarra Ambermill · Ambermill'],
            [
                'money_title' => 'Hotel Analytics cash 1 · Isabella Ibarra Ambermill · Ambermill',
                'due_on' => '2026-12-24',
                'net_amount' => 1159.00,
                'method_name' => 'cash',
                'reference_code' => 'Buenos Aires Reference 1',
                'approved_flag' => true
            ]
        );
        HotelAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Analytics cash 2 · Leo Fernandes Ambermill · Ambermill'],
            [
                'money_title' => 'Hotel Analytics cash 2 · Leo Fernandes Ambermill · Ambermill',
                'due_on' => '2026-12-25',
                'net_amount' => 1183.00,
                'method_name' => 'card',
                'reference_code' => 'Buenos Aires Reference 2',
                'approved_flag' => false
            ]
        );
        HotelAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Analytics cash 3 · Maya Ibarra Ambermill · Ambermill'],
            [
                'money_title' => 'Hotel Analytics cash 3 · Maya Ibarra Ambermill · Ambermill',
                'due_on' => '2026-12-26',
                'net_amount' => 1207.00,
                'method_name' => 'transfer',
                'reference_code' => 'Buenos Aires Reference 3',
                'approved_flag' => true
            ]
        );
        HotelAnalyticsCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Analytics cash 4 · Owen Fernandes Ambermill · Ambermill'],
            [
                'money_title' => 'Hotel Analytics cash 4 · Owen Fernandes Ambermill · Ambermill',
                'due_on' => '2026-12-27',
                'net_amount' => 1231.00,
                'method_name' => 'credit',
                'reference_code' => 'Buenos Aires Reference 4',
                'approved_flag' => false
            ]
        );
        HotelAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Analytics crew 1 · Mateo Ibarra Ambermill · Ambermill'],
            [
                'crew_name' => 'Hotel Analytics crew 1 · Mateo Ibarra Ambermill · Ambermill',
                'hourly_rate' => 1170.00,
                'hired_on' => '2026-12-24',
                'active_crew' => true,
                'badge_code' => 'Buenos Aires Badge 1',
                'crew_note' => 'Hotel Analytics crew 1 · Mateo Ibarra Ambermill · Ambermill is a hospitality row for Ambermill in Buenos Aires, Argentina. The amount on this row is 1170.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        HotelAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Analytics crew 2 · Sofia Fernandes Ambermill · Ambermill'],
            [
                'crew_name' => 'Hotel Analytics crew 2 · Sofia Fernandes Ambermill · Ambermill',
                'hourly_rate' => 1194.00,
                'hired_on' => '2026-12-25',
                'active_crew' => false,
                'badge_code' => 'Buenos Aires Badge 2',
                'crew_note' => 'Hotel Analytics crew 2 · Sofia Fernandes Ambermill · Ambermill is a hospitality row for Ambermill in Buenos Aires, Argentina. The amount on this row is 1194.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        HotelAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Analytics crew 3 · Camila Ibarra Ambermill · Ambermill'],
            [
                'crew_name' => 'Hotel Analytics crew 3 · Camila Ibarra Ambermill · Ambermill',
                'hourly_rate' => 1218.00,
                'hired_on' => '2026-12-26',
                'active_crew' => true,
                'badge_code' => 'Buenos Aires Badge 3',
                'crew_note' => 'Hotel Analytics crew 3 · Camila Ibarra Ambermill · Ambermill is a hospitality row for Ambermill in Buenos Aires, Argentina. The amount on this row is 1218.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        HotelAnalyticsCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Analytics crew 4 · Andre Fernandes Ambermill · Ambermill'],
            [
                'crew_name' => 'Hotel Analytics crew 4 · Andre Fernandes Ambermill · Ambermill',
                'hourly_rate' => 1242.00,
                'hired_on' => '2026-12-27',
                'active_crew' => false,
                'badge_code' => 'Buenos Aires Badge 4',
                'crew_note' => 'Hotel Analytics crew 4 · Andre Fernandes Ambermill · Ambermill is a hospitality row for Ambermill in Buenos Aires, Argentina. The amount on this row is 1242.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        HotelAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Analytics supply 1 · Lucia Ibarra Ambermill · Ambermill'],
            [
                'supplier_name' => 'Hotel Analytics supply 1 · Lucia Ibarra Ambermill · Ambermill',
                'pack_qty' => 25,
                'next_delivery' => '2026-12-24',
                'contract_until' => '2026-12-24',
                'warehouse_name' => 'Lucia Ibarra Ambermill',
                'tax_number' => 'Buenos Aires Tax number 1'
            ]
        );
        HotelAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Analytics supply 2 · Diego Fernandes Ambermill · Ambermill'],
            [
                'supplier_name' => 'Hotel Analytics supply 2 · Diego Fernandes Ambermill · Ambermill',
                'pack_qty' => 30,
                'next_delivery' => '2026-12-25',
                'contract_until' => '2026-12-25',
                'warehouse_name' => 'Diego Fernandes Ambermill',
                'tax_number' => 'Buenos Aires Tax number 2'
            ]
        );
        HotelAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Analytics supply 3 · Valentina Ibarra Ambermill · Ambermill'],
            [
                'supplier_name' => 'Hotel Analytics supply 3 · Valentina Ibarra Ambermill · Ambermill',
                'pack_qty' => 35,
                'next_delivery' => '2026-12-26',
                'contract_until' => '2026-12-26',
                'warehouse_name' => 'Valentina Ibarra Ambermill',
                'tax_number' => 'Buenos Aires Tax number 3'
            ]
        );
        HotelAnalyticsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Analytics supply 4 · Noah Fernandes Ambermill · Ambermill'],
            [
                'supplier_name' => 'Hotel Analytics supply 4 · Noah Fernandes Ambermill · Ambermill',
                'pack_qty' => 40,
                'next_delivery' => '2026-12-27',
                'contract_until' => '2026-12-27',
                'warehouse_name' => 'Noah Fernandes Ambermill',
                'tax_number' => 'Buenos Aires Tax number 4'
            ]
        );
        HotelAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Analytics diary 1 · Isabella Ibarra Ambermill · Ambermill'],
            [
                'entry_title' => 'Hotel Analytics diary 1 · Isabella Ibarra Ambermill · Ambermill',
                'owner_name' => 'Isabella Ibarra Ambermill',
                'attachment_ref' => 'Buenos Aires File reference 1',
                'minutes_spent' => 25,
                'next_step' => 'Buenos Aires Next step 1',
                'diary_note' => 'Hotel Analytics diary 1 · Isabella Ibarra Ambermill · Ambermill is a hospitality row for Ambermill in Buenos Aires, Argentina. The amount on this row is 1192.00 ARS. It belongs on the Diary · Ambermill book and is not reused by another application.'
            ]
        );
        HotelAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Analytics diary 2 · Leo Fernandes Ambermill · Ambermill'],
            [
                'entry_title' => 'Hotel Analytics diary 2 · Leo Fernandes Ambermill · Ambermill',
                'owner_name' => 'Leo Fernandes Ambermill',
                'attachment_ref' => 'Buenos Aires File reference 2',
                'minutes_spent' => 30,
                'next_step' => 'Buenos Aires Next step 2',
                'diary_note' => 'Hotel Analytics diary 2 · Leo Fernandes Ambermill · Ambermill is a hospitality row for Ambermill in Buenos Aires, Argentina. The amount on this row is 1216.00 ARS. It belongs on the Diary · Ambermill book and is not reused by another application.'
            ]
        );
        HotelAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Analytics diary 3 · Maya Ibarra Ambermill · Ambermill'],
            [
                'entry_title' => 'Hotel Analytics diary 3 · Maya Ibarra Ambermill · Ambermill',
                'owner_name' => 'Maya Ibarra Ambermill',
                'attachment_ref' => 'Buenos Aires File reference 3',
                'minutes_spent' => 35,
                'next_step' => 'Buenos Aires Next step 3',
                'diary_note' => 'Hotel Analytics diary 3 · Maya Ibarra Ambermill · Ambermill is a hospitality row for Ambermill in Buenos Aires, Argentina. The amount on this row is 1240.00 ARS. It belongs on the Diary · Ambermill book and is not reused by another application.'
            ]
        );
        HotelAnalyticsDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Analytics diary 4 · Owen Fernandes Ambermill · Ambermill'],
            [
                'entry_title' => 'Hotel Analytics diary 4 · Owen Fernandes Ambermill · Ambermill',
                'owner_name' => 'Owen Fernandes Ambermill',
                'attachment_ref' => 'Buenos Aires File reference 4',
                'minutes_spent' => 40,
                'next_step' => 'Buenos Aires Next step 4',
                'diary_note' => 'Hotel Analytics diary 4 · Owen Fernandes Ambermill · Ambermill is a hospitality row for Ambermill in Buenos Aires, Argentina. The amount on this row is 1264.00 ARS. It belongs on the Diary · Ambermill book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-analytics-open'],
            [
                'title' => 'How Ambermill opens Hotel Analytics',
                'excerpt' => 'Ambermill keeps Hotel Analytics on one screen so a hospitality team in Buenos Aires can see jobs, stock, and cash together.',
                'body' => 'Ambermill in Buenos Aires runs Hotel Analytics from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-analytics-monday'],
            [
                'title' => 'Hotel Analytics Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Hotel Analytics, then Money · Ambermill, then Diary · Ambermill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
