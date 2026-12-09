<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Organization;
use App\Models\Conference;
use App\Models\Room;
use App\Models\Presentation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create organizations
        $vilniusUniversity = Organization::create([
            'name' => 'Vilniaus universitetas',
            'description' => 'Seniausias ir didžiausias Lietuvos universitetas',
        ]);

        $kaunasTech = Organization::create([
            'name' => 'Kauno technologijos universitetas',
            'description' => 'Didžiausias technikos universitetas Baltijos šalyse',
        ]);

        // Create users for Vilnius University
        $adminVU = User::create([
            'name' => 'Jonas Jonaitis',
            'email' => 'admin@vu.lt',
            'password' => Hash::make('password'),
            'organization_id' => $vilniusUniversity->id,
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petras Petraitis',
            'email' => 'guest@vu.lt',
            'password' => Hash::make('password'),
            'organization_id' => $vilniusUniversity->id,
            'role' => 'guest',
        ]);

        // Create users for Kaunas Tech
        $adminKTU = User::create([
            'name' => 'Ona Onaitė',
            'email' => 'admin@ktu.lt',
            'password' => Hash::make('password'),
            'organization_id' => $kaunasTech->id,
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Jurgis Jurgaitis',
            'email' => 'guest@ktu.lt',
            'password' => Hash::make('password'),
            'organization_id' => $kaunasTech->id,
            'role' => 'guest',
        ]);

        // Create rooms for Vilnius University
        $roomVU101 = Room::create([
            'organization_id' => $vilniusUniversity->id,
            'name' => 'Auditorija 101',
            'capacity' => 50,
            'description' => 'Pagrindinė auditorija su projektoriumi',
        ]);

        $roomVU102 = Room::create([
            'organization_id' => $vilniusUniversity->id,
            'name' => 'Auditorija 102',
            'capacity' => 100,
            'description' => 'Didelė auditorija konferencijoms',
        ]);

        $roomVU103 = Room::create([
            'organization_id' => $vilniusUniversity->id,
            'name' => 'Auditorija 103',
            'capacity' => 30,
            'description' => 'Mažesnė auditorija seminarams',
        ]);

        // Create rooms for Kaunas Tech
        $roomKTU201 = Room::create([
            'organization_id' => $kaunasTech->id,
            'name' => 'Auditorija 201',
            'capacity' => 80,
            'description' => 'Moderniai įrengta auditorija',
        ]);

        $roomKTU202 = Room::create([
            'organization_id' => $kaunasTech->id,
            'name' => 'Auditorija 202',
            'capacity' => 60,
            'description' => 'Auditorija su interaktyviais ekranais',
        ]);

        // Create conferences
        $confVU = Conference::create([
            'organization_id' => $vilniusUniversity->id,
            'name' => 'Tarptautinė informatikos konferencija 2026',
            'description' => 'Metinė informatikos mokslo konferencija',
            'start_date' => '2026-06-15',
            'end_date' => '2026-06-17',
        ]);

        $confKTU = Conference::create([
            'organization_id' => $kaunasTech->id,
            'name' => 'Inžinerijos ir technologijų forumas 2026',
            'description' => 'Naujausi inžinerijos pasiekimai',
            'start_date' => '2026-07-10',
            'end_date' => '2026-07-12',
        ]);

        // Create presentations for Vilnius University conference
        Presentation::create([
            'conference_id' => $confVU->id,
            'room_id' => $roomVU102->id,
            'title' => 'Dirbtinio intelekto ateitis',
            'description' => 'Apžvalga apie DI tendencijas ir iššūkius',
            'presenter_name' => 'Prof. Mindaugas Mindaugaitis',
            'presenter_email' => 'mindaugas@vu.lt',
            'start_time' => '2026-06-15 09:00:00',
            'end_time' => '2026-06-15 10:30:00',
            'expected_attendees' => 85,
        ]);

        Presentation::create([
            'conference_id' => $confVU->id,
            'room_id' => $roomVU101->id,
            'title' => 'Kibernetinis saugumas šiuolaikiniame pasaulyje',
            'description' => 'Pagrindiniai kibernetinio saugumo principai',
            'presenter_name' => 'Dr. Rasa Rasaitė',
            'presenter_email' => 'rasa@vu.lt',
            'start_time' => '2026-06-15 09:00:00',
            'end_time' => '2026-06-15 10:00:00',
            'expected_attendees' => 45,
        ]);

        Presentation::create([
            'conference_id' => $confVU->id,
            'room_id' => $roomVU101->id,
            'title' => 'Duomenų analizė su Python',
            'description' => 'Praktinis įvadas į duomenų analizę',
            'presenter_name' => 'Dr. Rasa Rasaitė',
            'presenter_email' => 'rasa@vu.lt',
            'start_time' => '2026-06-15 11:00:00',
            'end_time' => '2026-06-15 12:30:00',
            'expected_attendees' => 40,
        ]);

        // Create presentations for Kaunas Tech conference
        Presentation::create([
            'conference_id' => $confKTU->id,
            'room_id' => $roomKTU201->id,
            'title' => 'Atsinaujinančios energijos technologijos',
            'description' => 'Naujausi atsinaujinančios energijos sprendimai',
            'presenter_name' => 'Prof. Antanas Antanaitis',
            'presenter_email' => 'antanas@ktu.lt',
            'start_time' => '2026-07-10 10:00:00',
            'end_time' => '2026-07-10 11:30:00',
            'expected_attendees' => 70,
        ]);

        Presentation::create([
            'conference_id' => $confKTU->id,
            'room_id' => $roomKTU202->id,
            'title' => 'Robotika pramonėje',
            'description' => 'Robotų taikymas gamyboje',
            'presenter_name' => 'Dr. Gintarė Gintaraitė',
            'presenter_email' => 'gintare@ktu.lt',
            'start_time' => '2026-07-10 10:00:00',
            'end_time' => '2026-07-10 11:00:00',
            'expected_attendees' => 55,
        ]);
    }
}
