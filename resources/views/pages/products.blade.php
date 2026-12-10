
<x-layout title="Products - BlogWebsite">

    <h2 class="mb-4">Our Products</h2>

    <div class="row">

        @forelse($products as $product)

            <div class="col-md-3 mb-4">

                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $product['name'] }}
                        </h5>

                        <p class="card-text">
                            {{ $product['description'] }}
                        </p>

                        <h6 class="text-success">
                            ₹{{ $product['price'] }}
                        </h6>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-warning">
                    No Products Available!
                </div>
            </div>

        @endforelse

    </div>

</x-layout>
