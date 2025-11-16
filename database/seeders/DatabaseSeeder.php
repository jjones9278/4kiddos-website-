<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);
        // Create admin user
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@4kiddos.com',
            'password' => Hash::make('123'),
            'function' => 'admin',
        ]);

        $admin->hostProfile()->create([
            'business_name' => 'Coders Clutch',
            'business_description' => 'Software Company',
            'phone_number' => 1234567,
            'approval_status' => 'approved',
        ]);

        $admin->assignRole('admin');

        // Create event categories
        $categories = [
            ['name' => 'Conference', 'slug' => 'conference'],
            ['name' => 'Workshop', 'slug' => 'workshop'],
            ['name' => 'Concert', 'slug' => 'concert'],
            ['name' => 'Meetup', 'slug' => 'meetup'],
            ['name' => 'Webinar', 'slug' => 'webinar'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create some sample events
        $events = [
            [
                'title' => 'Laravel Conference 2025',
                'description' => '<p>Join us for the largest Laravel Conference. Learn from the experts and connect with the community.</p><h3>What to expect</h3><ul><li>Workshops</li><li>Keynote sessions</li><li>Networking opportunities</li></ul>',
                'venue' => 'Tech Convention Center, New York',
                'start_date' => now()->addMonths(2),
                'end_date' => now()->addMonths(2)->addDays(2),
                'category_id' => 1,
                'status' => 'published',
                'organizer_id' => $admin->id,
                'max_attendees' => 500,
            ],
            [
                'title' => 'Web Development Workshop',
                'description' => '<p>A hands-on workshop for web developers. We\'ll cover the latest technologies and best practices.</p><h3>Topics</h3><ul><li>Modern JavaScript frameworks</li><li>CSS architecture</li><li>Performance optimization</li></ul>',
                'venue' => 'Digital Hub, San Francisco',
                'start_date' => now()->addMonth(),
                'end_date' => now()->addMonth()->addHours(6),
                'category_id' => 2,
                'status' => 'published',
                'organizer_id' => $admin->id,
                'max_attendees' => 100,
            ],
            [
                'title' => 'Local Developers Meetup',
                'description' => '<p>Meet other developers in your area. Share knowledge, ideas, and opportunities.</p><h3>Schedule</h3><p>6:00 PM - Arrival and networking</p><p>7:00 PM - Lightning talks</p><p>8:30 PM - Open discussions</p>',
                'venue' => 'Tech Brewery, Austin',
                'start_date' => now()->addWeeks(2),
                'end_date' => now()->addWeeks(2)->addHours(3),
                'category_id' => 4,
                'status' => 'published',
                'organizer_id' => $admin->id,
                'max_attendees' => 50,
            ],
        ];

        foreach ($events as $eventData) {
            $event = Event::create($eventData);

            // Create tickets for each event
            if ($event->id === 1) {
                Ticket::create([
                    'event_id' => $event->id,
                    'name' => 'Early Bird',
                    'description' => 'Limited availability early bird tickets',
                    'price' => 199.99,
                    'quantity' => 100,
                    'available_from' => now(),
                    'available_until' => now()->addMonth(),
                ]);

                Ticket::create([
                    'event_id' => $event->id,
                    'name' => 'Regular',
                    'description' => 'Standard conference ticket',
                    'price' => 299.99,
                    'quantity' => 300,
                    'available_from' => now()->addMonth(),
                    'available_until' => $event->start_date,
                ]);

                Ticket::create([
                    'event_id' => $event->id,
                    'name' => 'VIP',
                    'description' => 'VIP access with exclusive perks',
                    'price' => 499.99,
                    'quantity' => 50,
                    'available_from' => now(),
                    'available_until' => $event->start_date,
                ]);
            } elseif ($event->id === 2) {
                Ticket::create([
                    'event_id' => $event->id,
                    'name' => 'Workshop Pass',
                    'description' => 'Full day workshop access',
                    'price' => 149.99,
                    'quantity' => 100,
                    'available_from' => now(),
                    'available_until' => $event->start_date,
                ]);
            } elseif ($event->id === 3) {
                Ticket::create([
                    'event_id' => $event->id,
                    'name' => 'Meetup Entry',
                    'description' => 'Access to the meetup (includes 1 drink)',
                    'price' => 5.00,
                    'quantity' => 50,
                    'available_from' => now(),
                    'available_until' => $event->start_date,
                ]);
            }
        }

    }
}
