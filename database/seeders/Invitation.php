<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Invitation extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('invitations')->insert([
            'slug' => 'sample-invitation',
            'title' => 'Sample Invitation',
            'data' => json_encode([
                'groom' => [
                    'name' => 'John Doe',
                    'father_name' => 'Mr. Doe',
                    'mother_name' => 'Mrs. Doe',
                ],
                'bride' => [
                    'name' => 'Jane Smith',
                    'father_name' => 'Mr. Smith',
                    'mother_name' => 'Mrs. Smith',
                ],
                'wedding_ceremony' => [
                    'date' => '2025-12-31',
                    'start_time' => '10:00 AM',
                    'location' => '123 Wedding St, City, Country',
                ],
                'wedding_reception' => [
                    'date' => '2025-12-31',
                    'start_time' => '6:00 PM',
                    'location' => '456 Reception Ave, City, Country',
                ],
                'media' => [
                    'photos' => [
                        'photo1.jpg',
                        'photo2.jpg',
                    ],
                    'videos' => [
                        'video1.mp4',
                    ],
                ],
                'gift_details' => [
                    'bank_account' => '1234567890',
                    'bank_name' => 'Bank Name',
                    'account_holder' => 'John and Jane',
                ],
            ]),
            'template_id' => 1,
            'user_id' => 1,
            'is_published' => true,
            'published_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
