<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Сторінка сезонної акції (Критерій 10: Курсори)
     */
    public function seasonalForm()
    {
        $categories = \App\Models\Category::all();
        return view('admin.seasonal', compact('categories'));
    }

    /**
     * Запуск процедури з курсором
     */
    public function applyDiscount(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'discount_percent' => 'required|integer|min:1|max:90'
        ]);

        // Викликаємо процедуру з курсором (Критерій 10)
        DB::statement("CALL sp_ApplyCategoryDiscount(?, ?)", [
            $validated['category_id'], 
            $validated['discount_percent']
        ]);

        return redirect()->back()->with('success', 'Ціни оновлено через SQL Cursor для всієї категорії!');
    }
}
