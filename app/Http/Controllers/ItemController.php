<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemStock;
use App\Models\Category;
use App\Models\Unit;
use App\Models\Section;
use App\Models\TaxGroup;
use App\Models\Color;
use App\Models\Size;
use App\Models\Place;
use App\Models\RateType;
use App\Models\ItemRate;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category', 'unit', 'taxGroup');

        if ($request->filled('category_id')) $query->where('category_id', $request->category_id);
        if ($request->filled('section_id')) $query->where('section_id', $request->section_id);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%")
                  ->orWhere('hsn_code', 'like', "%{$request->search}%");
            });
        }

        $items = $query->orderBy('name')->paginate(25);
        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('items.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $sections = Section::where('active', true)->get();
        $taxGroups = TaxGroup::where('active', true)->get();
        $colors = Color::orderBy('name')->get();
        $sizes = Size::orderBy('name')->get();
        $places = Place::where('active', true)->get();
        $rateTypes = RateType::where('active', true)->get();

        $nextCode = 'ITEM-' . str_pad((Item::count() + 1), 5, '0', STR_PAD_LEFT);

        return view('items.create', compact(
            'categories', 'units', 'sections', 'taxGroups', 'colors', 'sizes', 'places', 'rateTypes', 'nextCode'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:items,code',
            'name' => 'required|string|max:200',
        ]);

        $item = Item::create($request->only([
            'code', 'name', 'alias', 'description', 'category_id', 'unit_id', 'section_id',
            'tax_group_id', 'hsn_code', 'mrp', 'retail_rate', 'wholesale_rate', 'special_rate',
            'purchase_rate', 'min_stock', 'max_stock', 'reorder_level',
            'discount_pct', 'opening_stock', 'opening_value',
        ]) + [
            'track_color' => $request->boolean('track_color'),
            'track_size' => $request->boolean('track_size'),
        ]);

        // Set opening stock
        if ($item->opening_stock > 0) {
            $placeId = $request->place_id ?: Place::first()?->id;
            ItemStock::create([
                'item_id' => $item->id,
                'place_id' => $placeId,
                'quantity' => $item->opening_stock,
                'value' => $item->opening_value,
            ]);
        }

        return redirect()->route('items.show', $item)->with('success', 'Item created successfully.');
    }

    public function show(Item $item)
    {
        $item->load('category', 'unit', 'section', 'taxGroup', 'stocks.place', 'stocks.color', 'stocks.size', 'rates.rateType');
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $categories = Category::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $sections = Section::where('active', true)->get();
        $taxGroups = TaxGroup::where('active', true)->get();

        return view('items.edit', compact('item', 'categories', 'units', 'sections', 'taxGroups'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'code' => 'required|string|unique:items,code,' . $item->id,
            'name' => 'required|string|max:200',
        ]);

        $item->update($request->only([
            'code', 'name', 'alias', 'description', 'category_id', 'unit_id', 'section_id',
            'tax_group_id', 'hsn_code', 'mrp', 'retail_rate', 'wholesale_rate', 'special_rate',
            'purchase_rate', 'min_stock', 'max_stock', 'reorder_level', 'discount_pct', 'active',
        ]) + [
            'track_color' => $request->boolean('track_color'),
            'track_size' => $request->boolean('track_size'),
        ]);

        return redirect()->route('items.show', $item)->with('success', 'Item updated successfully.');
    }

    public function stockReport(Request $request)
    {
        $query = ItemStock::with('item', 'place', 'color', 'size')->where('quantity', '>', 0);

        if ($request->filled('place_id')) $query->where('place_id', $request->place_id);
        if ($request->filled('item_id')) $query->where('item_id', $request->item_id);

        $stocks = $query->get();
        $places = Place::where('active', true)->get();

        return view('items.stock_report', compact('stocks', 'places'));
    }
}
