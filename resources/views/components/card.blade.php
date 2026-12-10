
@props([
    'title' => 'Default Title',
    'description' => 'No description available',
    'price' => 0
])

<div class="card shadow-sm h-100">

    <div class="card-body">

        <h5 class="card-title">
            {{ $title }}
        </h5>

        <p class="card-text">
            {{ $description }}
        </p>

        <h6 class="text-success">
            Price: ₹{{ $price }}
        </h6>

    </div>

</div>
