<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\JapjiPlay::query()->updateOrCreate(
            ['reciter_name' => 'Reciter 1'],
            [
                'reciter_name' => 'Reciter 1',
                'heard_on' => '2026-12-02',
                'paused_pauri' => 3,
                'finished' => true,
                'at_amrit_vela' => true,
                'source_name' => 'Source 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\JapjiPlay::query()->updateOrCreate(
            ['reciter_name' => 'Reciter 2'],
            [
                'reciter_name' => 'Reciter 2',
                'heard_on' => '2026-12-03',
                'paused_pauri' => 7,
                'finished' => false,
                'at_amrit_vela' => false,
                'source_name' => 'Source 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\JapjiPlay::query()->updateOrCreate(
            ['reciter_name' => 'Reciter 3'],
            [
                'reciter_name' => 'Reciter 3',
                'heard_on' => '2026-12-04',
                'paused_pauri' => 11,
                'finished' => true,
                'at_amrit_vela' => true,
                'source_name' => 'Source 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Japjiplay Gurdwara',
                'reach' => 'desk1@japji-sahib-player.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Japjiplay Gurdwara',
                'reach' => 'desk2@japji-sahib-player.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Japjiplay Gurdwara',
                'reach' => 'desk3@japji-sahib-player.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
