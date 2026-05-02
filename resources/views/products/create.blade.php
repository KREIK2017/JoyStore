@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white p-10 rounded-3xl shadow-sm border-2 border-orange-100">
        <h1 class="text-3xl font-black text-gray-800 mb-8 flex items-center">
            <span class="bg-orange-100 p-3 rounded-2xl mr-4">🧸</span>
            Додати нову іграшку
        </h1>

        <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-black text-gray-500 uppercase mb-2">Назва іграшки</label>
                <input type="text" name="name" required class="w-full border-2 border-gray-100 rounded-2xl p-4 focus:border-orange-400 outline-none transition font-bold">
            </div>

            <div>
                <label class="block text-sm font-black text-gray-500 uppercase mb-2">Категорія</label>
                <select name="category_id" required class="w-full border-2 border-gray-100 rounded-2xl p-4 focus:border-orange-400 outline-none transition font-bold">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-black text-gray-500 uppercase mb-2">Ціна (₴)</label>
                    <input type="number" step="0.01" name="price" required class="w-full border-2 border-gray-100 rounded-2xl p-4 focus:border-orange-400 outline-none transition font-bold">
                </div>
                <div>
                    <label class="block text-sm font-black text-gray-500 uppercase mb-2">Мін. вік (років)</label>
                    <input type="number" name="min_age" value="3" min="0" required class="w-full border-2 border-gray-100 rounded-2xl p-4 focus:border-orange-400 outline-none transition font-bold">
                </div>
            </div>

            <div>
                <label class="block text-sm font-black text-gray-500 uppercase mb-2">Кількість на складі</label>
                <input type="number" name="stock" value="10" required class="w-full border-2 border-gray-100 rounded-2xl p-4 focus:border-orange-400 outline-none transition font-bold">
            </div>

            <div>
                <label class="block text-sm font-black text-gray-500 uppercase mb-2">Опис іграшки</label>
                <textarea name="description" rows="4" class="w-full border-2 border-gray-100 rounded-2xl p-4 focus:border-orange-400 outline-none transition leading-relaxed"></textarea>
            </div>

            <div class="pt-6 flex gap-4">
                <button type="submit" class="flex-2 bg-orange-500 text-white py-5 px-8 rounded-2xl font-black text-xl hover:bg-orange-600 shadow-xl shadow-orange-100 transition">
                    ЗБЕРЕГТИ 🚀
                </button>
                <a href="/" class="flex-1 text-center py-5 text-gray-400 font-bold hover:text-gray-600">Скасувати</a>
            </div>
        </form>
    </div>
</div>
@endsection
