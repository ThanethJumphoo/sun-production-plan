<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\YieldPart;

class YieldSeeder extends Seeder
{
    public function run(): void
    {
        $parts = [
            ['name' => 'ขนไก่', 'yield' => 7.5],
            ['name' => 'หัวไก่', 'yield' => 2.3],
            ['name' => 'เลือดไก่', 'yield' => 5],
            ['name' => 'ขาไก่', 'yield' => 2.3],
            ['name' => 'สันในไก่', 'yield' => 4],
            ['name' => 'สะโพกไก่', 'yield' => 25],
            ['name' => 'อกไก่', 'yield' => 22.5],
            ['name' => 'ปีกไก่', 'yield' => 7.6],
            ['name' => 'เครื่องในไก่', 'yield' => 5.8],
            ['name' => 'โครงไก่', 'yield' => 18]
        ];

        foreach($parts as $p) {
            $part = YieldPart::create(['name' => $p['name'], 'yield_percent' => $p['yield']]);
            if ($p['name'] === 'สันในไก่') {
                $proc1 = $part->processes()->create(['process_number' => 1]);
                $proc1->items()->createMany([
                    ['name' => 'สันใน unsize', 'yield_percent' => 98, 'type' => 'main'],
                    ['name' => 'ลูกสันใน', 'yield_percent' => 0.8, 'type' => 'by-product'],
                    ['name' => 'เศษสันใน', 'yield_percent' => 1.2, 'type' => 'by-product'],
                ]);
                $proc2 = $part->processes()->create(['process_number' => 2]);
                $proc2->items()->createMany([
                    ['name' => 'สันใน T/C', 'yield_percent' => 92, 'type' => 'main'],
                    ['name' => 'เศษสันในติดเอ็น', 'yield_percent' => 8, 'type' => 'by-product'],
                ]);
                $proc3 = $part->processes()->create(['process_number' => 3]);
                $proc3->items()->createMany([
                    ['name' => 'สันใน W/O tendon', 'yield_percent' => 85, 'type' => 'main'],
                    ['name' => 'เศษสันในติดเอ็น', 'yield_percent' => 10, 'type' => 'by-product'],
                    ['name' => 'เศษสันใน', 'yield_percent' => 5, 'type' => 'by-product'],
                ]);
            }
        }
    }
}
