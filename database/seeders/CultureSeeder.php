<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Befana'],
            [
                'title' => 'Befana',
                'happened_on' => '6 January',
                'place' => 'Italy',
                'summary' => 'An old woman brings sweets to children on Epiphany.',
                'practice' => 'This is Italian. It is not Santa Claus with a new name.',
                'source' => 'Italian custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Día de Reyes'],
            [
                'title' => 'Día de Reyes',
                'happened_on' => '6 January',
                'place' => 'Spain and parts of Latin America',
                'summary' => 'The Three Kings bring the gifts. A rosca cake is shared.',
                'practice' => 'In Spain the parade is on the 5th in many cities.',
                'source' => 'Spanish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Fado, sean-nós, and a choir'],
            [
                'title' => 'Fado, sean-nós, and a choir',
                'happened_on' => 'Three rooms',
                'place' => 'Lisbon, Ireland, and a parish',
                'summary' => 'Fado is a Portuguese song with a guitarra. Sean-nós is unaccompanied Irish singing. A Lutheran hymn is neither.',
                'practice' => 'One card, one tradition.',
                'source' => 'Song traditions',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A parish church and a town hall'],
            [
                'title' => 'A parish church and a town hall',
                'happened_on' => 'The square',
                'place' => 'A named town',
                'summary' => 'Christmas markets in Nuremberg, Strasbourg, and Vienna are different towns with different biscuits.',
                'practice' => 'Name the square.',
                'source' => 'City custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Lace and wood'],
            [
                'title' => 'Lace and wood',
                'happened_on' => 'A town\'s hand',
                'place' => 'Bruges, Burano, Konjic',
                'summary' => 'Bobbin lace and wood carving are town skills. The pattern is local.',
                'practice' => 'Buy from the workshop, not a sticker that says Europe.',
                'source' => 'Craft towns',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Christmas is not one day'],
            [
                'title' => 'Christmas is not one day',
                'happened_on' => '24, 25, or 7 January',
                'place' => 'Europe',
                'summary' => 'Many Orthodox churches keep Christmas on 7 January. Western churches keep 25 December. Some families do both.',
                'practice' => 'Ask which morning the gifts are for.',
                'source' => 'Church calendars',
            ]
        );
    }
}
