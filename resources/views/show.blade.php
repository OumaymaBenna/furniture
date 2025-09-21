@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/2">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto">
            </div>
            <div class="p-6 md:w-1/2">
                <h1 class="text-2xl font-bold mb-2">{{ $product->name }}</h1>
                <div class="text-indigo-600 font-bold text-xl mb-4">{{ $product->formatted_price }}</div>
                
                <div class="mb-6">
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2">
                        {{ $product->category }}
                    </span>
                    @if($product->stock > 0)
                        <span class="inline-block bg-green-200 rounded-full px-3 py-1 text-sm font-semibold text-green-800">
                            En stock
                        </span>
                    @else
                        <span class="inline-block bg-red-200 rounded-full px-3 py-1 text-sm font-semibold text-red-800">
                            Rupture de stock
                        </span>
                    @endif
                </div>

                <p class="text-gray-700 mb-6">{{ $product->description }}</p>

                @if($product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="flex items-center">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                            <i class="fas fa-cart-plus mr-2"></i>Ajouter au panier
                        </button>
                    </form>
                @else
                    <button disabled class="bg-gray-400 text-white px-6 py-3 rounded-lg font-semibold cursor-not-allowed">
                        Produit indisponible
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Produits similaires -->
    @if($relatedProducts->count() > 0)
        <section class="mt-12">
            <h2 class="text-2xl font-bold mb-6">Vous pourriez aussi aimer</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $product)
                    @include('products.partials.card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif
@endsection