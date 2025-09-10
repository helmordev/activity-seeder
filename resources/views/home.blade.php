@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <nav class="bg-secondary shadow-slate-400 fixed top-0 left-0 right-0">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold text-white-900">Dashboard</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-white">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto my-10 py-6 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="card-dark rounded-lg p-6 text-center">
                <h3 class="text-primary text-2xl font-bold">{{ $posts->total() }}</h3>
                <p class="text-gray-400">Total Posts</p>
            </div>
            <div class="card-dark rounded-lg p-6 text-center">
                <h3 class="text-primary text-2xl font-bold">{{ $products->total() }}</h3>
                <p class="text-gray-400">Total Products</p>
            </div>
            <div class="card-dark rounded-lg p-6 text-center">
                <h3 class="text-primary text-2xl font-bold">{{ $users->total() }}</h3>
                <p class="text-gray-400">Total Users</p>
            </div>
        </div>

        <div id="users-section" class="mb-8">
            @include('components.users')
        </div>

        <div id="posts-section" class="mb-8">
            @include('components.posts')
        </div>

        <div id="products-section">
            @include('components.products')
        </div>
    </div>
@endsection
