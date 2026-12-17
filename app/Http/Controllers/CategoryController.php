<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    use ScopesInventory;

    public function index()
    {
        $categories = $this->products()
            ->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByRaw('category IS NULL, category')
            ->get();

        return view('inventory.categories', compact('categories'));
    }

    public function rename(Request $request)
    {
        $data = $request->validate(['from' => 'required|string', 'to' => 'required|string|max:100']);

        $count = $this->products()->where('category', $data['from'])->update(['category' => trim($data['to'])]);

        return back()->with('success', "{$count} product(s) moved to \"" . trim($data['to']) . '".');
    }

    public function delete(Request $request)
    {
        $data = $request->validate(['category' => 'required|string']);

        $count = $this->products()->where('category', $data['category'])->update(['category' => null]);

        return back()->with('success', "Category removed. {$count} product(s) are now Uncategorized.");
    }

    public function assign(Request $request)
    {
        $data = $request->validate(['to' => 'required|string|max:100']);

        $count = $this->products()
            ->where(fn ($q) => $q->whereNull('category')->orWhere('category', ''))
            ->update(['category' => trim($data['to'])]);

        return back()->with('success', "{$count} product(s) moved to \"" . trim($data['to']) . '".');
    }
}
