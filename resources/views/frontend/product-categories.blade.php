@extends('layouts.main')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-10">

    <h1 class="text-3xl font-bold text-center mb-10">
        {{ $isAllSales ? 'All Categories' : $parent->name . ' Categories' }}
    </h1>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
@php
    $bottomOrder = [
        'All Crossbody',
        'All Shoulder Bags',
        'All Bumbags',
        'All Beach Bags',
        'All Backpack',
        'All Duffel Bag',
        'All Messager Bags',
        'Shop All',
    ];

    $bottomCategories = $children->filter(function ($child) use ($bottomOrder) {
        return in_array(trim($child->name), $bottomOrder);
    })->sortBy(function ($child) use ($bottomOrder) {
        return array_search(trim($child->name), $bottomOrder);
    });

    $otherCategories = $children->filter(function ($child) use ($bottomOrder) {
        return !in_array(trim($child->name), $bottomOrder);
    });

    $children = $otherCategories->concat($bottomCategories)->values();
@endphp
        @foreach ($children as $child)

    <a href="{{ $isAllSales 
        ? route('product.categories', $child->slug)
        : route('products.by.category', [$parent->slug, $child->slug]) }}"
       class="text-center cursor-pointer group">

        <div class="overflow-hidden rounded-xl">
            <img src="{{ $child->image_url }}"
                 alt="{{ $child->name }}"
                 class="w-full h-[200px] object-cover transition-transform duration-300 group-hover:scale-105 border-4 border-[#D4AF37]">
        </div>

        <h3 class="mt-3 text-lg font-semibold">
            {{ $child->name }}
        </h3>

        @if($isAllSales)
            <p class="text-sm text-gray-500">
                {{ $child->children_count }}
                {{ Str::plural('Category', $child->children_count) }}
            </p>
        @else
            <p class="text-sm text-gray-500">
                {{ $child->products_count }}
                {{ Str::plural('Product', $child->products_count) }}
            </p>
        @endif

    </a>

@endforeach

    </div>

</div>

@endsection