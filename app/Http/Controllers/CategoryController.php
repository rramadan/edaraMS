<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        // توجيه المستخدم إلى صفحة المخزون بدلاً من عرض قائمة التصنيفات منفصلة حالياً
        return redirect()->route('inventories.index');
    }

    public function create()
    {
        $categories = Category::where('shop_id', Auth::user()->shop_id)->orderBy('name')->get();
        return view('categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = [
            'name' => $request->name,
            'shop_id' => Auth::user()->shop_id,
        ];

        if ($request->filled('description')) {
            $data['description'] = $request->description;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        if ($request->filled('sort_order')) {
            $data['sort_order'] = $request->sort_order;
        }

        Category::create($data);

        return redirect()->route('categories.create')->with('success', 'تم إضافة التصنيف بنجاح');
    }

    public function update(Request $request, $id)
    {
        // Find the category
        $category = Category::findOrFail($id);
        
        // Check authorization
        if ($category->shop_id !== Auth::user()->shop_id) {
            return response()->json(['success' => false, 'message' => 'غير مصرح'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $updateData = [
            'name' => $request->name,
        ];

        if ($request->filled('description')) {
            $updateData['description'] = $request->description;
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $updateData['image'] = $request->file('image')->store('categories', 'public');
        }

        if ($request->filled('sort_order')) {
            $updateData['sort_order'] = $request->sort_order;
        }

        $category->update($updateData);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث التصنيف بنجاح',
                'category' => $category
            ]);
        }

        return redirect()->route('categories.create')->with('success', 'تم تحديث التصنيف بنجاح');
    }

    public function destroy($id)
    {
        // Find the category
        $category = Category::findOrFail($id);
        
        // Check authorization
        if ($category->shop_id !== Auth::user()->shop_id) {
            return response()->json(['success' => false, 'message' => 'غير مصرح'], 403);
        }

        $category->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم حذف التصنيف بنجاح'
            ]);
        }

        return redirect()->route('categories.create')->with('success', 'تم حذف التصنيف بنجاح');
    }
}