<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Remove any accidental output that may have been emitted
     * before the controller runs.
     */
    protected function cleanOutput(): void
    {
        // Clear all output buffers
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
    }

    public function index(Request $request)
    {
        $this->cleanOutput();

        $query = Item::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $this->cleanOutput();

        $validated = $request->validate([
            'name'        => 'required',
            'description' => 'nullable',
            'code'        => 'required|unique:items,code',
            'status'      => 'required|in:active,inactive',
        ]);

        $item = Item::create($validated);

        return response()->json($item, 201);
    }

    public function show(Item $item)
    {
        $this->cleanOutput();

        return response()->json($item);
    }

    /**
     * Render a server-side detail page for an item (lookup by UUID)
     */
    public function webShow(string $uuid)
    {
        $this->cleanOutput();

        $item = Item::where('uuid', $uuid)->first();

        if (! $item) {
            return view('items.notfound', ['uuid' => $uuid]);
        }

        return view('items.show', ['item' => $item]);
    }

    /**
     * Render server-side edit page
     */
    public function webEdit(string $uuid)
    {
        $this->cleanOutput();

        $item = Item::where('uuid', $uuid)->first();

        if (! $item) {
            return view('items.notfound', ['uuid' => $uuid]);
        }

        return view('items.edit', ['item' => $item]);
    }

    public function update(Request $request, Item $item)
    {
        $this->cleanOutput();

        $validated = $request->validate([
            'name'        => 'required',
            'description' => 'nullable',
            'code'        => 'required|unique:items,code,' . $item->id,
            'status'      => 'required|in:active,inactive',
        ]);

        $item->update($validated);

        return response()->json($item);
    }

    public function destroy(Item $item)
    {
        $this->cleanOutput();

        $item->delete();

        return response()->noContent();
    }

    /**
     * Web delete with redirect
     */
    public function webDestroy(string $uuid)
    {
        $this->cleanOutput();

        $item = Item::where('uuid', $uuid)->first();

        if (! $item) {
            return redirect('/')
                ->with('status', 'Item not found');
        }

        $item->delete();

        return redirect('/')
            ->with('status', 'Item deleted');
    }

    /**
     * Handle web update from server-rendered form
     */
    public function webUpdate(Request $request, string $uuid)
    {
        $this->cleanOutput();

        $item = Item::where('uuid', $uuid)->first();

        if (! $item) {
            return redirect('/')
                ->with('status', 'Item not found');
        }

        $validated = $request->validate([
            'name'        => 'required',
            'description' => 'nullable',
            'code'        => 'required|unique:items,code,' . $item->id,
            'status'      => 'required|in:active,inactive',
        ]);

        $item->update($validated);

        return redirect()->route('items.show', ['item' => $item->uuid])->with('status', 'Item updated');
    }
}
