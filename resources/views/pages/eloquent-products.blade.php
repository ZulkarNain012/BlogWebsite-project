<x-layout title="Eloquent Products - BlogWebsite">

    <div class="container mt-4">

        <h2 class="mb-4">Eloquent Product Listing</h2>

        <table class="table table-bordered table-striped table-hover">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Tags</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>

                        <td>{{ $product->name }}</td>

                        <td>₹{{ $product->price }}</td>

                        <td>
                            {{ $product->category->name ?? 'No Category' }}
                        </td>

                        <td>
                            @forelse($product->tags as $tag)
                                <span class="badge bg-primary">
                                    {{ $tag->name }}
                                </span>
                            @empty
                                <span class="text-muted">No Tags</span>
                            @endforelse
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No Products Found
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

        <div class="mt-4">
            {{ $products->links() }}
        </div>

    </div>

</x-layout>