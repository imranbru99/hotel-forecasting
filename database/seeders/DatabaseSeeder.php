<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelForecastingRecord;
use App\Models\HotelForecastingParty;
use App\Models\HotelForecastingCash;
use App\Models\HotelForecastingCrew;
use App\Models\HotelForecastingSupply;
use App\Models\HotelForecastingDiary;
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
                'name' => 'Quarrymill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6200000593',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-forecasting.test'],
            [
                'name' => 'Hana Park Quarrymill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+62000005931',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-forecasting.test'],
            [
                'name' => 'Kenji Kim Quarrymill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+62000005932',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarrymill',
            'legal_name' => 'Quarrymill Hotel Forecasting',
            'tagline' => 'Hotel Forecasting in Jakarta',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Indonesia',
            'city' => 'Jakarta',
            'currency' => 'IDR',
            'address' => '693 Jalan Sudirman, Jakarta, Indonesia',
            'timezone' => 'Asia/Jakarta',
            'locale' => 'id_ID',
            'company_phone' => '+6200000593',
            'company_email' => 'hello@hotel-forecasting.test',
            'whatsapp' => '6200000593',
            'service_area' => 'Jakarta, Indonesia',
            'tax_name' => 'PPN',
            'tax_rate' => '11',
            'invoice_prefix' => 'QUAR-0593',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelForecastingRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Forecasting record 1 · Hana Park Quarrymill · Quarrymill'],
            [
                'folio_no' => 'Hotel Forecasting record 1 · Hana Park Quarrymill · Quarrymill',
                'room_code' => 'Jakarta Room 1',
                'checked_in' => true,
                'money_amount' => 1707.00,
                'condition_note' => 'Hotel Forecasting record 1 · Hana Park Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1707.00 IDR. It belongs on the Hotel Forecasting book and is not reused by another application.',
                'renewal_on' => '2026-12-27'
            ]
        );
        HotelForecastingRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Forecasting record 2 · Kenji Kim Quarrymill · Quarrymill'],
            [
                'folio_no' => 'Hotel Forecasting record 2 · Kenji Kim Quarrymill · Quarrymill',
                'room_code' => 'Jakarta Room 2',
                'checked_in' => false,
                'money_amount' => 1731.00,
                'condition_note' => 'Hotel Forecasting record 2 · Kenji Kim Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1731.00 IDR. It belongs on the Hotel Forecasting book and is not reused by another application.',
                'renewal_on' => '2026-12-01'
            ]
        );
        HotelForecastingRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Forecasting record 3 · Mei Park Quarrymill · Quarrymill'],
            [
                'folio_no' => 'Hotel Forecasting record 3 · Mei Park Quarrymill · Quarrymill',
                'room_code' => 'Jakarta Room 3',
                'checked_in' => true,
                'money_amount' => 1755.00,
                'condition_note' => 'Hotel Forecasting record 3 · Mei Park Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1755.00 IDR. It belongs on the Hotel Forecasting book and is not reused by another application.',
                'renewal_on' => '2026-12-02'
            ]
        );
        HotelForecastingRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Forecasting record 4 · Sora Kim Quarrymill · Quarrymill'],
            [
                'folio_no' => 'Hotel Forecasting record 4 · Sora Kim Quarrymill · Quarrymill',
                'room_code' => 'Jakarta Room 4',
                'checked_in' => false,
                'money_amount' => 1779.00,
                'condition_note' => 'Hotel Forecasting record 4 · Sora Kim Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1779.00 IDR. It belongs on the Hotel Forecasting book and is not reused by another application.',
                'renewal_on' => '2026-12-03'
            ]
        );
        HotelForecastingParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Forecasting party 1 · Minh Park Quarrymill · Quarrymill'],
            [
                'guest_name' => 'Hotel Forecasting party 1 · Minh Park Quarrymill · Quarrymill',
                'folio_no' => 'Jakarta Folio 1',
                'nights' => 55,
                'quantity_count' => 55,
                'source_name' => 'Minh Park Quarrymill',
                'sequence_no' => 55
            ]
        );
        HotelForecastingParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Forecasting party 2 · Aya Kim Quarrymill · Quarrymill'],
            [
                'guest_name' => 'Hotel Forecasting party 2 · Aya Kim Quarrymill · Quarrymill',
                'folio_no' => 'Jakarta Folio 2',
                'nights' => 60,
                'quantity_count' => 60,
                'source_name' => 'Aya Kim Quarrymill',
                'sequence_no' => 60
            ]
        );
        HotelForecastingParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Forecasting party 3 · Wei Park Quarrymill · Quarrymill'],
            [
                'guest_name' => 'Hotel Forecasting party 3 · Wei Park Quarrymill · Quarrymill',
                'folio_no' => 'Jakarta Folio 3',
                'nights' => 65,
                'quantity_count' => 65,
                'source_name' => 'Wei Park Quarrymill',
                'sequence_no' => 65
            ]
        );
        HotelForecastingParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Forecasting party 4 · Haruto Kim Quarrymill · Quarrymill'],
            [
                'guest_name' => 'Hotel Forecasting party 4 · Haruto Kim Quarrymill · Quarrymill',
                'folio_no' => 'Jakarta Folio 4',
                'nights' => 70,
                'quantity_count' => 70,
                'source_name' => 'Haruto Kim Quarrymill',
                'sequence_no' => 70
            ]
        );
        HotelForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Forecasting cash 1 · Linh Park Quarrymill · Quarrymill'],
            [
                'money_title' => 'Hotel Forecasting cash 1 · Linh Park Quarrymill · Quarrymill',
                'net_amount' => 1729.00,
                'tax_amount' => 1729.00,
                'chase_on' => '2026-12-27',
                'late_fee' => 1729.00,
                'approved_flag' => true
            ]
        );
        HotelForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Forecasting cash 2 · Jiwoo Kim Quarrymill · Quarrymill'],
            [
                'money_title' => 'Hotel Forecasting cash 2 · Jiwoo Kim Quarrymill · Quarrymill',
                'net_amount' => 1753.00,
                'tax_amount' => 1753.00,
                'chase_on' => '2026-12-01',
                'late_fee' => 1753.00,
                'approved_flag' => false
            ]
        );
        HotelForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Forecasting cash 3 · An Park Quarrymill · Quarrymill'],
            [
                'money_title' => 'Hotel Forecasting cash 3 · An Park Quarrymill · Quarrymill',
                'net_amount' => 1777.00,
                'tax_amount' => 1777.00,
                'chase_on' => '2026-12-02',
                'late_fee' => 1777.00,
                'approved_flag' => true
            ]
        );
        HotelForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Forecasting cash 4 · Riku Kim Quarrymill · Quarrymill'],
            [
                'money_title' => 'Hotel Forecasting cash 4 · Riku Kim Quarrymill · Quarrymill',
                'net_amount' => 1801.00,
                'tax_amount' => 1801.00,
                'chase_on' => '2026-12-03',
                'late_fee' => 1801.00,
                'approved_flag' => false
            ]
        );
        HotelForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Forecasting crew 1 · Hana Park Quarrymill · Quarrymill'],
            [
                'crew_name' => 'Hotel Forecasting crew 1 · Hana Park Quarrymill · Quarrymill',
                'phone_no' => 'Jakarta Phone 1',
                'active_crew' => true,
                'skill_name' => 'Hana Park Quarrymill',
                'crew_note' => 'Hotel Forecasting crew 1 · Hana Park Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1740.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'language_name' => 'Hana Park Quarrymill'
            ]
        );
        HotelForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Forecasting crew 2 · Kenji Kim Quarrymill · Quarrymill'],
            [
                'crew_name' => 'Hotel Forecasting crew 2 · Kenji Kim Quarrymill · Quarrymill',
                'phone_no' => 'Jakarta Phone 2',
                'active_crew' => false,
                'skill_name' => 'Kenji Kim Quarrymill',
                'crew_note' => 'Hotel Forecasting crew 2 · Kenji Kim Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1764.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'language_name' => 'Kenji Kim Quarrymill'
            ]
        );
        HotelForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Forecasting crew 3 · Mei Park Quarrymill · Quarrymill'],
            [
                'crew_name' => 'Hotel Forecasting crew 3 · Mei Park Quarrymill · Quarrymill',
                'phone_no' => 'Jakarta Phone 3',
                'active_crew' => true,
                'skill_name' => 'Mei Park Quarrymill',
                'crew_note' => 'Hotel Forecasting crew 3 · Mei Park Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1788.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'language_name' => 'Mei Park Quarrymill'
            ]
        );
        HotelForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Forecasting crew 4 · Sora Kim Quarrymill · Quarrymill'],
            [
                'crew_name' => 'Hotel Forecasting crew 4 · Sora Kim Quarrymill · Quarrymill',
                'phone_no' => 'Jakarta Phone 4',
                'active_crew' => false,
                'skill_name' => 'Sora Kim Quarrymill',
                'crew_note' => 'Hotel Forecasting crew 4 · Sora Kim Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1812.00 IDR. It belongs on the Crew · Jakarta book and is not reused by another application.',
                'language_name' => 'Sora Kim Quarrymill'
            ]
        );
        HotelForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Forecasting supply 1 · Minh Park Quarrymill · Quarrymill'],
            [
                'supplier_name' => 'Hotel Forecasting supply 1 · Minh Park Quarrymill · Quarrymill',
                'lead_days' => 55,
                'next_delivery' => '2026-12-27',
                'contact_name' => 'Minh Park Quarrymill',
                'quality_ok' => true,
                'warehouse_name' => 'Minh Park Quarrymill'
            ]
        );
        HotelForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Forecasting supply 2 · Aya Kim Quarrymill · Quarrymill'],
            [
                'supplier_name' => 'Hotel Forecasting supply 2 · Aya Kim Quarrymill · Quarrymill',
                'lead_days' => 60,
                'next_delivery' => '2026-12-01',
                'contact_name' => 'Aya Kim Quarrymill',
                'quality_ok' => false,
                'warehouse_name' => 'Aya Kim Quarrymill'
            ]
        );
        HotelForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Forecasting supply 3 · Wei Park Quarrymill · Quarrymill'],
            [
                'supplier_name' => 'Hotel Forecasting supply 3 · Wei Park Quarrymill · Quarrymill',
                'lead_days' => 65,
                'next_delivery' => '2026-12-02',
                'contact_name' => 'Wei Park Quarrymill',
                'quality_ok' => true,
                'warehouse_name' => 'Wei Park Quarrymill'
            ]
        );
        HotelForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Forecasting supply 4 · Haruto Kim Quarrymill · Quarrymill'],
            [
                'supplier_name' => 'Hotel Forecasting supply 4 · Haruto Kim Quarrymill · Quarrymill',
                'lead_days' => 70,
                'next_delivery' => '2026-12-03',
                'contact_name' => 'Haruto Kim Quarrymill',
                'quality_ok' => false,
                'warehouse_name' => 'Haruto Kim Quarrymill'
            ]
        );
        HotelForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Forecasting diary 1 · Linh Park Quarrymill · Quarrymill'],
            [
                'entry_title' => 'Hotel Forecasting diary 1 · Linh Park Quarrymill · Quarrymill',
                'follow_up_on' => '2026-12-27',
                'severity' => 'info',
                'minutes_spent' => 55,
                'next_step' => 'Jakarta Next step 1',
                'diary_note' => 'Hotel Forecasting diary 1 · Linh Park Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1762.00 IDR. It belongs on the Diary · Quarrymill book and is not reused by another application.'
            ]
        );
        HotelForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Forecasting diary 2 · Jiwoo Kim Quarrymill · Quarrymill'],
            [
                'entry_title' => 'Hotel Forecasting diary 2 · Jiwoo Kim Quarrymill · Quarrymill',
                'follow_up_on' => '2026-12-01',
                'severity' => 'watch',
                'minutes_spent' => 60,
                'next_step' => 'Jakarta Next step 2',
                'diary_note' => 'Hotel Forecasting diary 2 · Jiwoo Kim Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1786.00 IDR. It belongs on the Diary · Quarrymill book and is not reused by another application.'
            ]
        );
        HotelForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Forecasting diary 3 · An Park Quarrymill · Quarrymill'],
            [
                'entry_title' => 'Hotel Forecasting diary 3 · An Park Quarrymill · Quarrymill',
                'follow_up_on' => '2026-12-02',
                'severity' => 'act',
                'minutes_spent' => 65,
                'next_step' => 'Jakarta Next step 3',
                'diary_note' => 'Hotel Forecasting diary 3 · An Park Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1810.00 IDR. It belongs on the Diary · Quarrymill book and is not reused by another application.'
            ]
        );
        HotelForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Forecasting diary 4 · Riku Kim Quarrymill · Quarrymill'],
            [
                'entry_title' => 'Hotel Forecasting diary 4 · Riku Kim Quarrymill · Quarrymill',
                'follow_up_on' => '2026-12-03',
                'severity' => 'stop',
                'minutes_spent' => 70,
                'next_step' => 'Jakarta Next step 4',
                'diary_note' => 'Hotel Forecasting diary 4 · Riku Kim Quarrymill · Quarrymill is a hospitality row for Quarrymill in Jakarta, Indonesia. The amount on this row is 1834.00 IDR. It belongs on the Diary · Quarrymill book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-forecasting-open'],
            [
                'title' => 'How Quarrymill opens Hotel Forecasting',
                'excerpt' => 'Hotel Forecasting is the operating desk Quarrymill uses in Jakarta for hospitality work: customers, stock, money, and the people on the hotel.',
                'body' => 'Quarrymill in Jakarta runs Hotel Forecasting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-forecasting-monday'],
            [
                'title' => 'Hotel Forecasting Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Hotel Forecasting, then Money · Quarrymill, then Diary · Quarrymill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
