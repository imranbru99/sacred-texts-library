<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SacredBook::query()->updateOrCreate(
            ['book_title' => 'Title 1'],
            [
                'book_title' => 'Title 1',
                'tradition' => 'Tradition 1',
                'translation' => 'Translation 1',
                'borrowed_on' => '2026-12-02',
                'borrower' => 'Borrower 1',
                'returned' => true,
                'care_note' => 'Notes for how the copy is handled on record 1.'
            ]
        );
        \App\Models\SacredBook::query()->updateOrCreate(
            ['book_title' => 'Title 2'],
            [
                'book_title' => 'Title 2',
                'tradition' => 'Tradition 2',
                'translation' => 'Translation 2',
                'borrowed_on' => '2026-12-03',
                'borrower' => 'Borrower 2',
                'returned' => false,
                'care_note' => 'Notes for how the copy is handled on record 2.'
            ]
        );
        \App\Models\SacredBook::query()->updateOrCreate(
            ['book_title' => 'Title 3'],
            [
                'book_title' => 'Title 3',
                'tradition' => 'Tradition 3',
                'translation' => 'Translation 3',
                'borrowed_on' => '2026-12-04',
                'borrower' => 'Borrower 3',
                'returned' => true,
                'care_note' => 'Notes for how the copy is handled on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Sacredstacks Community',
                'reach' => 'desk1@sacred-texts-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'guide',
                'place_name' => 'Sacredstacks Community',
                'reach' => 'desk2@sacred-texts-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'host',
                'place_name' => 'Sacredstacks Community',
                'reach' => 'desk3@sacred-texts-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
    }
}
