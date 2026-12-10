
<x-layout title="Price Filter - BlogWebsite">

    <h2 class="mb-4">Products Between ₹100 - ₹500</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Price</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>₹{{ $product->price }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No products found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="text-muted">
        Total Products Found: {{ $products->count() }}
    </p>

</x-layout>
