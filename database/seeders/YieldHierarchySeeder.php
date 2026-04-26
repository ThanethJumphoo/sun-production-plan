<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Process;
use App\Models\ItemYield;

class YieldHierarchySeeder extends Seeder
{
    public function run(): void
    {
        // Clear old data
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        ItemYield::truncate();
        Process::truncate();
        Item::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // 1. Create Processes
        $process1 = Process::create(['code' => 'P-1', 'name' => 'Process: 1']);
        $process2 = Process::create(['code' => 'P-2', 'name' => 'Process: 2']);
        $process3 = Process::create(['code' => 'P-3', 'name' => 'Process: 3']);

        // 2. Create Items
        // Root
        $root = Item::create(['code' => 'RM-01', 'name' => 'ไก่เป็น', 'type' => 'raw_material']);

        // Level 1 parts
        $partsLevel1 = [
            'ขนไก่' => 7.5,
            'หัวไก่' => 2.5,
            'เลือด' => 5,
            'ขาไก่' => 2.3,
            'สันใน' => 4,
            'สะโพก' => 25,
            'อกไก่' => 22.5,
            'ปีก' => 7.6,
            'เครื่องในไก่' => 5.8,
            'โครงไก่' => 18,
        ];

        $itemsL1 = [];
        foreach ($partsLevel1 as $name => $pct) {
            $item = Item::create(['code' => 'PT-'.uniqid(), 'name' => $name, 'type' => 'part']);
            $itemsL1[$name] = $item;
            
            ItemYield::create([
                'parent_item_id' => $root->id,
                'child_item_id' => $item->id,
                'process_id' => $process1->id,
                'percentage' => $pct
            ]);
        }

        // Level 2 (สันใน breakdowns)
        $tenderloin = $itemsL1['สันใน'];

        // Process 1 breakdowns
        $p1Items = [
            'สันใน unsize' => 98,
            'ลูกสันใน' => 0.8,
            'เศษสันใน' => 1.2,
        ];
        foreach ($p1Items as $name => $pct) {
            $item = Item::firstOrCreate(['name' => $name], ['code' => 'PT-'.uniqid(), 'type' => 'part']);
            ItemYield::create([
                'parent_item_id' => $tenderloin->id,
                'child_item_id' => $item->id,
                'process_id' => $process1->id,
                'percentage' => $pct
            ]);
        }

        // Process 2 breakdowns
        $p2Items = [
            'สันใน T/C' => 92,
            'เศษสันในติดเอ็น' => 8,
        ];
        foreach ($p2Items as $name => $pct) {
            $item = Item::firstOrCreate(['name' => $name], ['code' => 'PT-'.uniqid(), 'type' => 'part']);
            ItemYield::create([
                'parent_item_id' => $tenderloin->id,
                'child_item_id' => $item->id,
                'process_id' => $process2->id,
                'percentage' => $pct
            ]);
        }

        // Process 3 breakdowns
        $p3Items = [
            'สันใน w/o tendon' => 85,
            'เศษสันในติดเอ็น' => 10,
            'เศษสันใน' => 5, // Note: already created in P1, will be reused by firstOrCreate
        ];
        foreach ($p3Items as $name => $pct) {
            $item = Item::firstOrCreate(['name' => $name], ['code' => 'PT-'.uniqid(), 'type' => 'part']);
            ItemYield::create([
                'parent_item_id' => $tenderloin->id,
                'child_item_id' => $item->id,
                'process_id' => $process3->id,
                'percentage' => $pct
            ]);
        }
    }
}
