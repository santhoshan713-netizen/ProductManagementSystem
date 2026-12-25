@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Dashboard</h2>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-body">Products <h3>{{ $productCount }}</h3></div>
        </div>
        <div class="col-md-4">
            <div class="card card-body">Categories <h3>{{ $categoryCount }}</h3></div>
        </div>
        <div class="col-md-4">
            <div class="card card-body">Low stock (under 5) <h3>{{ $lowStockCount }}</h3></div>
        </div>
    </div>

    <h4>Latest products</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($latestProducts as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->quantity }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No products yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection