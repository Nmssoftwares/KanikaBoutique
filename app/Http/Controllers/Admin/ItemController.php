<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::orderBy('sort_order')->orderBy('id')->get()->groupBy('section');

        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        return view('admin.items.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = $this->saveImage($request->file('image'));
        Item::create($data);

        return redirect()->route('admin.items.index')->with('status', 'Item added.');
    }

    public function edit(Item $item)
    {
        return view('admin.items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $this->validated($request, false);

        if ($request->hasFile('image')) {
            $this->deleteImage($item->image);
            $data['image'] = $this->saveImage($request->file('image'));
        }

        $item->update($data);

        return redirect()->route('admin.items.index')->with('status', 'Item updated.');
    }

    public function destroy(Item $item)
    {
        $this->deleteImage($item->image);
        $item->delete();

        return redirect()->route('admin.items.index')->with('status', 'Item deleted.');
    }
        public function toggle(Item $item)
    {
        $item->update(['is_active' => ! $item->is_active]);

        return back()->with('status', $item->is_active ? 'Item is now visible on the website.' : 'Item hidden from the website.');
    }
    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'section'    => 'required|in:collection,kurti',
            'title'      => 'required|string|max:120',
            'subtitle'   => 'nullable|string|max:120',
            'sort_order' => 'nullable|integer|min:0',
            'image'      => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        unset($data['image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active']  = $request->boolean('is_active');

        return $data;
    }

    private function saveImage($file): string
    {
        $name = Str::uuid() . '.' . $file->extension();
        $file->move(public_path('uploads'), $name);

        return 'uploads/' . $name;
    }

    private function deleteImage(?string $path): void
    {
        // only delete files uploaded from the admin, never the original images/ folder
        if ($path && Str::startsWith($path, 'uploads/')) {
            File::delete(public_path($path));
        }
    }
}