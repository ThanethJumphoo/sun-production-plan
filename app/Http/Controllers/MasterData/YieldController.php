<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\YieldPart;
use App\Models\YieldProcess;
use App\Models\YieldItem;

class YieldController extends Controller
{
    public function index()
    {
        $parts = YieldPart::with('processes.items')->get();

        $mainParts = $parts->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'yield' => $p->yield_percent,
                'hasProcesses' => $p->processes->count() > 0
            ];
        });

        $processesData = $parts->mapWithKeys(function ($p) {
            return [$p->name => $p->processes->map(function ($proc) {
                return [
                    'id' => $proc->id,
                    'process_number' => $proc->process_number,
                    'items' => $proc->items->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'name' => $item->name,
                            'yield' => $item->yield_percent,
                            'type' => $item->type
                        ];
                    })
                ];
            })];
        });

        return view('master-data.yields', compact('mainParts', 'processesData'));
    }

    public function storePart(Request $request)
    {
        $part = YieldPart::create($request->only('name', 'yield_percent'));
        return response()->json($part);
    }

    public function updatePart(Request $request, $id)
    {
        $part = YieldPart::findOrFail($id);
        $part->update($request->only('name', 'yield_percent'));
        return response()->json($part);
    }

    public function deletePart($id)
    {
        YieldPart::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function storeProcess(Request $request)
    {
        $process = YieldProcess::create($request->only('yield_part_id', 'process_number'));
        // Automatically create a main output item if name is provided
        if ($request->name) {
            $process->items()->create([
                'name' => $request->name,
                'yield_percent' => $request->yield_percent ?? 100,
                'type' => 'main'
            ]);
        }
        return response()->json($process->load('items'));
    }

    public function deleteProcess($id)
    {
        YieldProcess::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function storeItem(Request $request)
    {
        $item = YieldItem::create($request->only('yield_process_id', 'name', 'yield_percent', 'type'));
        return response()->json($item);
    }

    public function deleteItem($id)
    {
        YieldItem::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
