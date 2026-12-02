<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CompareNote::query()->updateOrCreate(
            ['theme_name' => 'Theme 1'],
            [
                'theme_name' => 'Theme 1',
                'first_tradition' => 'First tradition 1',
                'second_tradition' => 'Second tradition 1',
                'studied_on' => '2026-12-02',
                'checked' => true,
                'source_pair' => 'Sources 1',
                'finding' => 'Notes for what each says on record 1.'
            ]
        );
        \App\Models\CompareNote::query()->updateOrCreate(
            ['theme_name' => 'Theme 2'],
            [
                'theme_name' => 'Theme 2',
                'first_tradition' => 'First tradition 2',
                'second_tradition' => 'Second tradition 2',
                'studied_on' => '2026-12-03',
                'checked' => false,
                'source_pair' => 'Sources 2',
                'finding' => 'Notes for what each says on record 2.'
            ]
        );
        \App\Models\CompareNote::query()->updateOrCreate(
            ['theme_name' => 'Theme 3'],
            [
                'theme_name' => 'Theme 3',
                'first_tradition' => 'First tradition 3',
                'second_tradition' => 'Second tradition 3',
                'studied_on' => '2026-12-04',
                'checked' => true,
                'source_pair' => 'Sources 3',
                'finding' => 'Notes for what each says on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Sidebyside Community',
                'reach' => 'desk1@comparative-religion-study.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'guide',
                'place_name' => 'Sidebyside Community',
                'reach' => 'desk2@comparative-religion-study.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'host',
                'place_name' => 'Sidebyside Community',
                'reach' => 'desk3@comparative-religion-study.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
    }
}
