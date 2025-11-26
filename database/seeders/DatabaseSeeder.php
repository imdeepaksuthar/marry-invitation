<?php

namespace Database\Seeders;

use App\Models\Couple;
use App\Models\Footer;
use App\Models\Gallery;
use App\Models\HeroSection;
use App\Models\IntroSection;
use App\Models\Rsvp;
use App\Models\User;
use App\Models\WeddingEvent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@wedding.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Regular User
        User::create([
            'name' => 'Regular User',
            'email' => 'user@wedding.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Hero Section
        HeroSection::create([
            'couple_names' => 'Shivam & Priya',
            'wedding_date' => '2025-10-12',
            'banner_image' => null,
        ]);

        // Intro Section
        IntroSection::create([
            'title' => 'Until We Say "I Do"',
            'subtitle' => 'Happily Ever After!',
        ]);

        // Couples
        Couple::create([
            'name' => 'Olivia Parker',
            'role_title' => 'Daughter of Mr. & Mrs. Parker',
            'image' => null,
            'description' => null,
        ]);

        Couple::create([
            'name' => 'Liam Hayes',
            'role_title' => 'Son of Mr. & Mrs. Hayes',
            'image' => null,
            'description' => null,
        ]);

        // Wedding Events
        WeddingEvent::create([
            'title' => 'The Ceremony',
            'event_date' => '2025-10-12',
            'event_time' => '16:00:00',
            'venue_name' => 'The Grand Cathedral',
            'venue_address' => '123 Church Street, New York, NY',
        ]);

        WeddingEvent::create([
            'title' => 'The Reception',
            'event_date' => '2025-10-12',
            'event_time' => '19:00:00',
            'venue_name' => 'The Meadowview Ballroom',
            'venue_address' => '456 Garden Ave, New York, NY',
        ]);

        WeddingEvent::create([
            'title' => 'After Party',
            'event_date' => '2025-10-12',
            'event_time' => '23:00:00',
            'venue_name' => 'The Rooftop Lounge',
            'venue_address' => '789 Skyline Blvd, New York, NY',
        ]);

        // Footer
        Footer::create([
            'couple_names' => 'Shivam & Priya',
            'event_date' => '2025-10-12',
            'city' => 'New York, NY',
            'message' => 'With love, from our hearts to yours.',
        ]);

        // Sample RSVPs
        Rsvp::create([
            'full_name' => 'John Doe',
            'email' => 'john@example.com',
            'will_attend' => 'yes',
        ]);

        Rsvp::create([
            'full_name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'will_attend' => 'yes',
        ]);
    }
}
