@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <img src="{{ $product->image ?? 'https://via.placeholder.com/600' }}" alt="{{ $product->name }}" class="w-full rounded-lg">
            </div>
            <div>
                <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
                <p class="text-2xl my-4">{{ $product->price }} €</p>
                <p class="text-gray-700"><strong>Matériau:</strong> {{ $product->material }}</p>
                <p class="mt-4">{{ $product->description }}</p>
                <button class="mt-6 bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Ajouter au panier</button>
            </div>
        </div>
    </div>
@endsection