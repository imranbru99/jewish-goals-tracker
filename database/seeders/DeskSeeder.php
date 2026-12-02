<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\KavannahAim::query()->updateOrCreate(
            ['aim_name' => 'Aim 1'],
            [
                'aim_name' => 'Aim 1',
                'review_on' => '2026-12-02',
                'proof' => 'Proof 1',
                'chavruta' => 'Chavruta 1',
                'seen' => true,
                'weeks' => 3,
                'review' => 'Notes for review on record 1.'
            ]
        );
        \App\Models\KavannahAim::query()->updateOrCreate(
            ['aim_name' => 'Aim 2'],
            [
                'aim_name' => 'Aim 2',
                'review_on' => '2026-12-03',
                'proof' => 'Proof 2',
                'chavruta' => 'Chavruta 2',
                'seen' => false,
                'weeks' => 7,
                'review' => 'Notes for review on record 2.'
            ]
        );
        \App\Models\KavannahAim::query()->updateOrCreate(
            ['aim_name' => 'Aim 3'],
            [
                'aim_name' => 'Aim 3',
                'review_on' => '2026-12-04',
                'proof' => 'Proof 3',
                'chavruta' => 'Chavruta 3',
                'seen' => true,
                'weeks' => 11,
                'review' => 'Notes for review on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Kavannahgoal Shul',
                'reach' => 'desk1@jewish-goals-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Kavannahgoal Shul',
                'reach' => 'desk2@jewish-goals-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Kavannahgoal Shul',
                'reach' => 'desk3@jewish-goals-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
