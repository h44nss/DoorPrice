<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Draw;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Sample Events
        $events = [
            [
                'name' => 'Workshop Laravel 2024',
                'description' => 'Workshop pengembangan web dengan Laravel untuk developer Indonesia',
                'event_date' => '2024-12-15',
                'organizer_name' => 'Tech Community Indonesia',
                'organizer_email' => 'admin@techcommunity.id'
            ],
            [
                'name' => 'Conference Digital Marketing',
                'description' => 'Konferensi strategi pemasaran digital terbaru',
                'event_date' => '2024-12-20',
                'organizer_name' => 'Marketing Guild',
                'organizer_email' => 'info@marketingguild.com'
            ]
        ];

        foreach ($events as $eventData) {
            $event = Event::create($eventData);

            // Sample Participants
            $participants = [
                ['name' => 'Ahmad Rizki', 'email' => 'ahmad@example.com', 'company' => 'PT Tech Inovasi', 'phone' => '081234567890'],
                ['name' => 'Siti Nurhaliza', 'email' => 'siti@example.com', 'company' => 'CV Digital Media', 'phone' => '081234567891'],
                ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'company' => 'Startup Indonesia', 'phone' => '081234567892'],
                ['name' => 'Maya Sari', 'email' => 'maya@example.com', 'company' => 'PT Kreative Solution', 'phone' => '081234567893'],
                ['name' => 'Dedi Kurniawan', 'email' => 'dedi@example.com', 'company' => 'Freelancer', 'phone' => '081234567894'],
                ['name' => 'Rika Wijaya', 'email' => 'rika@example.com', 'company' => 'PT Digital Agency', 'phone' => '081234567895'],
                ['name' => 'Hendra Gunawan', 'email' => 'hendra@example.com', 'company' => 'Software House', 'phone' => '081234567896'],
                ['name' => 'Lisa Permata', 'email' => 'lisa@example.com', 'company' => 'E-commerce Startup', 'phone' => '081234567897'],
            ];

            foreach ($participants as $participantData) {
                $event->participants()->create($participantData);
            }

            // Sample Draws
            $draws = [
                [
                    'name' => 'Hadiah Utama',
                    'description' => 'Laptop Gaming ASUS ROG + Mouse Gaming + Keyboard Mechanical',
                    'winner_count' => 1,
                ],
                [
                    'name' => 'Door Prize',
                    'description' => 'Voucher Belanja Rp 500.000 + Merchandise Eksklusif',
                    'winner_count' => 3,
                ],
                [
                    'name' => 'Hadiah Hiburan',
                    'description' => 'Tumbler Premium + Tote Bag + Sticker Pack',
                    'winner_count' => 5,
                ]
            ];

            foreach ($draws as $drawData) {
                $drawData['event_id'] = $event->id;
                Draw::create($drawData);
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Events created: ' . Event::count());
        $this->command->info('Participants created: ' . Participant::count());
        $this->command->info('Draws created: ' . Draw::count());
    }
}
