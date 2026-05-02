@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-indigo-600 rounded-3xl p-10 text-white shadow-2xl relative overflow-hidden mb-12">
        <div class="relative z-10">
            <h1 class="text-4xl font-black mb-4">🍭 Сезонна розпродаж!</h1>
            <p class="text-indigo-100 text-lg">Оберіть категорію іграшок та встановіть знижку. Наш SQL-курсор миттєво оновить ціни для всіх товарів обраної групи.</p>
        </div>
        <!-- Декоративний елемент -->
        <div class="absolute -right-10 -bottom-10 text-9xl opacity-20 transform rotate-12">🎁</div>
    </div>

    <div class="bg-white p-10 rounded-3xl shadow-sm border-2 border-indigo-50">
        <form action="/admin/seasonal" method="POST" class="space-y-8">
            @csrf
            <div>
                <label class="block text-sm font-black text-gray-500 uppercase mb-3">Яку категорію оновлюємо?</label>
                <select name="category_id" required class="w-full border-2 border-indigo-50 rounded-2xl p-4 text-lg font-bold outline-none focus:border-indigo-400">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-black text-gray-500 uppercase mb-3">Відсоток знижки (%)</label>
                <input type="number" name="discount_percent" value="15" min="1" max="90" required class="w-full border-2 border-indigo-50 rounded-2xl p-4 text-lg font-bold outline-none focus:border-indigo-400">
                <p class="mt-2 text-sm text-gray-400 italic">Наприклад: 20 — це знижка 20% від поточної ціни.</p>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black text-xl hover:bg-indigo-700 shadow-xl shadow-indigo-100 transition">
                ЗАПУСТИТИ SQL CURSOR 🚀
            </button>
        </form>
    </div>
</div>
@endsection
