@extends('layouts.app')

@section('content')
<div class="space-y-12">
    <!-- НОВИЙ ГОРИЗОНТАЛЬНИЙ ФІЛЬТР -->
    <section class="bg-white p-6 rounded-full shadow-sm border-2 border-orange-100 flex flex-wrap items-center justify-between gap-4">
        <form action="/" method="GET" class="flex flex-wrap items-center gap-4 w-full">
            <div class="flex-1 min-w-[200px] relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Пошук іграшки..." 
                       class="w-full bg-orange-50 border-none rounded-full py-3 pl-12 pr-6 focus:ring-2 focus:ring-orange-400 outline-none font-bold">
            </div>

            <div class="min-w-[180px]">
                <select name="category_id" class="w-full bg-orange-50 border-none rounded-full py-3 px-6 focus:ring-2 focus:ring-orange-400 outline-none font-bold cursor-pointer">
                    <option value="">Всі категорії</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-full font-black hover:bg-indigo-700 transition shadow-md">
                ЗАСТОСУВАТИ
            </button>
            
            @if(request()->anyFilled(['search', 'category_id']))
                <a href="/" class="text-gray-400 hover:text-red-500 font-bold px-4">Скинути</a>
            @endif
        </form>
    </section>

    <!-- Список іграшок -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @forelse($products as $product)
            <div class="joy-card bg-white rounded-3xl shadow-md border-2 border-transparent hover:border-orange-300 overflow-hidden flex flex-col relative">
                <!-- Кнопка Редагувати (зверху справа) -->
                <a href="{{ route('products.edit', $product) }}" class="absolute top-4 right-4 bg-white/80 backdrop-blur-sm p-2 rounded-xl shadow-sm hover:bg-indigo-600 hover:text-white transition z-20">
                    ✏️
                </a>

                <div class="p-8 flex-grow">
                    <div class="mb-4">
                        <span class="text-[10px] font-black uppercase tracking-widest text-orange-500 bg-orange-50 px-3 py-1.5 rounded-full border border-orange-100">
                            {{ $product->age_group }}
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-500 text-sm mb-6 leading-relaxed">{{ Str::limit($product->description, 60) }}</p>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-black text-indigo-600">{{ number_format($product->price, 2) }} ₴</span>
                    </div>
                </div>
                
                <div class="p-6 bg-indigo-50/50 mt-auto">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold text-indigo-400 uppercase">К-сть:</span>
                                <input type="number" name="cart[{{ $product->id }}]" value="3" min="1" class="w-12 p-1.5 rounded-lg border-2 border-indigo-100 text-center font-bold text-sm">
                            </div>
                            <span class="text-[9px] text-indigo-400 font-black uppercase italic">Знижка 10% на опт!</span>
                        </div>
                        <button type="submit" class="w-full bg-orange-500 text-white py-3.5 rounded-2xl font-black hover:bg-orange-600 shadow-lg shadow-orange-100 transition text-sm">
                            В КОШИК 🛒
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20">
                <div class="text-6xl mb-4">🧸</div>
                <p class="text-gray-400 font-bold">На жаль, нічого не знайдено...</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
