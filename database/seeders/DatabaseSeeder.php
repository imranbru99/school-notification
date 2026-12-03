<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolNotificationRecord;
use App\Models\SchoolNotificationParty;
use App\Models\SchoolNotificationCash;
use App\Models\SchoolNotificationCrew;
use App\Models\SchoolNotificationSupply;
use App\Models\SchoolNotificationDiary;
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
                'name' => 'Primeroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6100000367',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@school-notification.test'],
            [
                'name' => 'Elena Vogel Primeroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+61000003671',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@school-notification.test'],
            [
                'name' => 'Jonas Novak Primeroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+61000003672',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primeroom',
            'legal_name' => 'Primeroom School Notification',
            'tagline' => 'School Notification in Sydney',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Australia',
            'city' => 'Sydney',
            'currency' => 'AUD',
            'address' => '467 George Street, Sydney, Australia',
            'timezone' => 'Australia/Sydney',
            'locale' => 'en_AU',
            'company_phone' => '+6100000367',
            'company_email' => 'hello@school-notification.test',
            'whatsapp' => '6100000367',
            'service_area' => 'Sydney, Australia',
            'tax_name' => 'GST',
            'tax_rate' => '10',
            'invoice_prefix' => 'PRIM-0367',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SchoolNotificationRecord::query()->updateOrCreate(
            ['student_code' => 'School Notification record 1 · Elena Vogel Primeroom · Primeroom'],
            [
                'student_code' => 'School Notification record 1 · Elena Vogel Primeroom · Primeroom',
                'course_name' => 'Elena Vogel Primeroom',
                'session_on' => '2026-12-17',
                'present_flag' => true,
                'location_name' => 'Elena Vogel Primeroom',
                'external_ref' => 'Sydney External reference 1'
            ]
        );
        SchoolNotificationRecord::query()->updateOrCreate(
            ['student_code' => 'School Notification record 2 · Jonas Novak Primeroom · Primeroom'],
            [
                'student_code' => 'School Notification record 2 · Jonas Novak Primeroom · Primeroom',
                'course_name' => 'Jonas Novak Primeroom',
                'session_on' => '2026-12-18',
                'present_flag' => false,
                'location_name' => 'Jonas Novak Primeroom',
                'external_ref' => 'Sydney External reference 2'
            ]
        );
        SchoolNotificationRecord::query()->updateOrCreate(
            ['student_code' => 'School Notification record 3 · Ines Vogel Primeroom · Primeroom'],
            [
                'student_code' => 'School Notification record 3 · Ines Vogel Primeroom · Primeroom',
                'course_name' => 'Ines Vogel Primeroom',
                'session_on' => '2026-12-19',
                'present_flag' => true,
                'location_name' => 'Ines Vogel Primeroom',
                'external_ref' => 'Sydney External reference 3'
            ]
        );
        SchoolNotificationRecord::query()->updateOrCreate(
            ['student_code' => 'School Notification record 4 · Hugo Novak Primeroom · Primeroom'],
            [
                'student_code' => 'School Notification record 4 · Hugo Novak Primeroom · Primeroom',
                'course_name' => 'Hugo Novak Primeroom',
                'session_on' => '2026-12-20',
                'present_flag' => false,
                'location_name' => 'Hugo Novak Primeroom',
                'external_ref' => 'Sydney External reference 4'
            ]
        );
        SchoolNotificationParty::query()->updateOrCreate(
            ['learner_name' => 'School Notification party 1 · Greta Vogel Primeroom · Primeroom'],
            [
                'learner_name' => 'School Notification party 1 · Greta Vogel Primeroom · Primeroom',
                'guardian_name' => 'Greta Vogel Primeroom',
                'attendance_pct' => 9,
                'enrolled_on' => '2026-12-17',
                'renewal_on' => '2026-12-17',
                'source_name' => 'Greta Vogel Primeroom'
            ]
        );
        SchoolNotificationParty::query()->updateOrCreate(
            ['learner_name' => 'School Notification party 2 · Luca Novak Primeroom · Primeroom'],
            [
                'learner_name' => 'School Notification party 2 · Luca Novak Primeroom · Primeroom',
                'guardian_name' => 'Luca Novak Primeroom',
                'attendance_pct' => 14,
                'enrolled_on' => '2026-12-18',
                'renewal_on' => '2026-12-18',
                'source_name' => 'Luca Novak Primeroom'
            ]
        );
        SchoolNotificationParty::query()->updateOrCreate(
            ['learner_name' => 'School Notification party 3 · Freya Vogel Primeroom · Primeroom'],
            [
                'learner_name' => 'School Notification party 3 · Freya Vogel Primeroom · Primeroom',
                'guardian_name' => 'Freya Vogel Primeroom',
                'attendance_pct' => 19,
                'enrolled_on' => '2026-12-19',
                'renewal_on' => '2026-12-19',
                'source_name' => 'Freya Vogel Primeroom'
            ]
        );
        SchoolNotificationParty::query()->updateOrCreate(
            ['learner_name' => 'School Notification party 4 · Mateo Novak Primeroom · Primeroom'],
            [
                'learner_name' => 'School Notification party 4 · Mateo Novak Primeroom · Primeroom',
                'guardian_name' => 'Mateo Novak Primeroom',
                'attendance_pct' => 24,
                'enrolled_on' => '2026-12-20',
                'renewal_on' => '2026-12-20',
                'source_name' => 'Mateo Novak Primeroom'
            ]
        );
        SchoolNotificationCash::query()->updateOrCreate(
            ['reference_code' => 'School Notification cash 1 · Clara Vogel Primeroom · Primeroom'],
            [
                'reference_code' => 'School Notification cash 1 · Clara Vogel Primeroom · Primeroom',
                'currency_code' => 'Sydney Currency 1',
                'due_on' => '2026-12-17',
                'net_amount' => 2235.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        SchoolNotificationCash::query()->updateOrCreate(
            ['reference_code' => 'School Notification cash 2 · Soren Novak Primeroom · Primeroom'],
            [
                'reference_code' => 'School Notification cash 2 · Soren Novak Primeroom · Primeroom',
                'currency_code' => 'Sydney Currency 2',
                'due_on' => '2026-12-18',
                'net_amount' => 2259.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        SchoolNotificationCash::query()->updateOrCreate(
            ['reference_code' => 'School Notification cash 3 · Petra Vogel Primeroom · Primeroom'],
            [
                'reference_code' => 'School Notification cash 3 · Petra Vogel Primeroom · Primeroom',
                'currency_code' => 'Sydney Currency 3',
                'due_on' => '2026-12-19',
                'net_amount' => 2283.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        SchoolNotificationCash::query()->updateOrCreate(
            ['reference_code' => 'School Notification cash 4 · Nolan Novak Primeroom · Primeroom'],
            [
                'reference_code' => 'School Notification cash 4 · Nolan Novak Primeroom · Primeroom',
                'currency_code' => 'Sydney Currency 4',
                'due_on' => '2026-12-20',
                'net_amount' => 2307.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        SchoolNotificationCrew::query()->updateOrCreate(
            ['phone_no' => 'School Notification crew 1 · Elena Vogel Primeroom · Primeroom'],
            [
                'phone_no' => 'School Notification crew 1 · Elena Vogel Primeroom · Primeroom',
                'review_on' => '2026-12-17',
                'badge_code' => 'Sydney Badge 1',
                'emergency_name' => 'Elena Vogel Primeroom',
                'language_name' => 'Elena Vogel Primeroom',
                'hourly_rate' => 2246.00
            ]
        );
        SchoolNotificationCrew::query()->updateOrCreate(
            ['phone_no' => 'School Notification crew 2 · Jonas Novak Primeroom · Primeroom'],
            [
                'phone_no' => 'School Notification crew 2 · Jonas Novak Primeroom · Primeroom',
                'review_on' => '2026-12-18',
                'badge_code' => 'Sydney Badge 2',
                'emergency_name' => 'Jonas Novak Primeroom',
                'language_name' => 'Jonas Novak Primeroom',
                'hourly_rate' => 2270.00
            ]
        );
        SchoolNotificationCrew::query()->updateOrCreate(
            ['phone_no' => 'School Notification crew 3 · Ines Vogel Primeroom · Primeroom'],
            [
                'phone_no' => 'School Notification crew 3 · Ines Vogel Primeroom · Primeroom',
                'review_on' => '2026-12-19',
                'badge_code' => 'Sydney Badge 3',
                'emergency_name' => 'Ines Vogel Primeroom',
                'language_name' => 'Ines Vogel Primeroom',
                'hourly_rate' => 2294.00
            ]
        );
        SchoolNotificationCrew::query()->updateOrCreate(
            ['phone_no' => 'School Notification crew 4 · Hugo Novak Primeroom · Primeroom'],
            [
                'phone_no' => 'School Notification crew 4 · Hugo Novak Primeroom · Primeroom',
                'review_on' => '2026-12-20',
                'badge_code' => 'Sydney Badge 4',
                'emergency_name' => 'Hugo Novak Primeroom',
                'language_name' => 'Hugo Novak Primeroom',
                'hourly_rate' => 2318.00
            ]
        );
        SchoolNotificationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'School Notification supply 1 · Greta Vogel Primeroom · Primeroom'],
            [
                'warehouse_name' => 'School Notification supply 1 · Greta Vogel Primeroom · Primeroom',
                'supply_note' => 'School Notification supply 1 · Greta Vogel Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2257.00 AUD. It belongs on the Suppliers · School Notification book and is not reused by another application.',
                'pack_qty' => 9,
                'lead_days' => 9,
                'preferred' => true,
                'contract_until' => '2026-12-17'
            ]
        );
        SchoolNotificationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'School Notification supply 2 · Luca Novak Primeroom · Primeroom'],
            [
                'warehouse_name' => 'School Notification supply 2 · Luca Novak Primeroom · Primeroom',
                'supply_note' => 'School Notification supply 2 · Luca Novak Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2281.00 AUD. It belongs on the Suppliers · School Notification book and is not reused by another application.',
                'pack_qty' => 14,
                'lead_days' => 14,
                'preferred' => false,
                'contract_until' => '2026-12-18'
            ]
        );
        SchoolNotificationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'School Notification supply 3 · Freya Vogel Primeroom · Primeroom'],
            [
                'warehouse_name' => 'School Notification supply 3 · Freya Vogel Primeroom · Primeroom',
                'supply_note' => 'School Notification supply 3 · Freya Vogel Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2305.00 AUD. It belongs on the Suppliers · School Notification book and is not reused by another application.',
                'pack_qty' => 19,
                'lead_days' => 19,
                'preferred' => true,
                'contract_until' => '2026-12-19'
            ]
        );
        SchoolNotificationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'School Notification supply 4 · Mateo Novak Primeroom · Primeroom'],
            [
                'warehouse_name' => 'School Notification supply 4 · Mateo Novak Primeroom · Primeroom',
                'supply_note' => 'School Notification supply 4 · Mateo Novak Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2329.00 AUD. It belongs on the Suppliers · School Notification book and is not reused by another application.',
                'pack_qty' => 24,
                'lead_days' => 24,
                'preferred' => false,
                'contract_until' => '2026-12-20'
            ]
        );
        SchoolNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'School Notification diary 1 · Clara Vogel Primeroom · Primeroom'],
            [
                'owner_name' => 'School Notification diary 1 · Clara Vogel Primeroom · Primeroom',
                'closed_flag' => true,
                'entry_body' => 'School Notification diary 1 · Clara Vogel Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2268.00 AUD. It belongs on the Diary · Primeroom book and is not reused by another application.',
                'attachment_ref' => 'Sydney File reference 1',
                'next_step' => 'Sydney Next step 1',
                'diary_note' => 'School Notification diary 1 · Clara Vogel Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2268.00 AUD. It belongs on the Diary · Primeroom book and is not reused by another application.'
            ]
        );
        SchoolNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'School Notification diary 2 · Soren Novak Primeroom · Primeroom'],
            [
                'owner_name' => 'School Notification diary 2 · Soren Novak Primeroom · Primeroom',
                'closed_flag' => false,
                'entry_body' => 'School Notification diary 2 · Soren Novak Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2292.00 AUD. It belongs on the Diary · Primeroom book and is not reused by another application.',
                'attachment_ref' => 'Sydney File reference 2',
                'next_step' => 'Sydney Next step 2',
                'diary_note' => 'School Notification diary 2 · Soren Novak Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2292.00 AUD. It belongs on the Diary · Primeroom book and is not reused by another application.'
            ]
        );
        SchoolNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'School Notification diary 3 · Petra Vogel Primeroom · Primeroom'],
            [
                'owner_name' => 'School Notification diary 3 · Petra Vogel Primeroom · Primeroom',
                'closed_flag' => true,
                'entry_body' => 'School Notification diary 3 · Petra Vogel Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2316.00 AUD. It belongs on the Diary · Primeroom book and is not reused by another application.',
                'attachment_ref' => 'Sydney File reference 3',
                'next_step' => 'Sydney Next step 3',
                'diary_note' => 'School Notification diary 3 · Petra Vogel Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2316.00 AUD. It belongs on the Diary · Primeroom book and is not reused by another application.'
            ]
        );
        SchoolNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'School Notification diary 4 · Nolan Novak Primeroom · Primeroom'],
            [
                'owner_name' => 'School Notification diary 4 · Nolan Novak Primeroom · Primeroom',
                'closed_flag' => false,
                'entry_body' => 'School Notification diary 4 · Nolan Novak Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2340.00 AUD. It belongs on the Diary · Primeroom book and is not reused by another application.',
                'attachment_ref' => 'Sydney File reference 4',
                'next_step' => 'Sydney Next step 4',
                'diary_note' => 'School Notification diary 4 · Nolan Novak Primeroom · Primeroom is a education row for Primeroom in Sydney, Australia. The amount on this row is 2340.00 AUD. It belongs on the Diary · Primeroom book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'school-notification-open'],
            [
                'title' => 'How Primeroom opens School Notification',
                'excerpt' => 'Primeroom\'s School Notification is the education record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Primeroom in Sydney runs School Notification from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'school-notification-monday'],
            [
                'title' => 'School Notification Monday checklist',
                'category' => 'education',
                'body' => 'Open School Notification, then Money · Primeroom, then Diary · Primeroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
