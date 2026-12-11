
<form action="{{ $product->exists
    ? route('products.update', $product)
    : route('products.store') }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    @if($product->exists)
        @method('PUT')
    @endif

    {{-- Product Name --}}
    <div class="mb-3">
        <label class="form-label">Product Name</label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="{{ old('name', $product->name) }}"
        >

        @error('name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label class="form-label">Description</label>

        <textarea
            name="description"
            class="form-control"
            rows="4"
        >{{ old('description', $product->description) }}</textarea>

        @error('description')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    {{-- Price --}}
    <div class="mb-3">
        <label class="form-label">Price</label>

        <input
            type="number"
            name="price"
            class="form-control"
            value="{{ old('price', $product->price) }}"
        >

        @error('price')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    {{-- Category --}}
    <div class="mb-3">
        <label class="form-label">Category</label>

        <select name="category_id" class="form-select">

            <option value="">Select Category</option>

            @foreach($categories as $category)

                <option
                    value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>

            @endforeach

        </select>

        @error('category_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    {{-- Status --}}
    <div class="mb-3">
        <label class="form-label">Status</label>

        <select name="is_active" class="form-select">

            <option value="1"
                {{ old('is_active', $product->is_active ?? 1) == 1 ? 'selected' : '' }}>
                Active
            </option>

            <option value="0"
                {{ old('is_active', $product->is_active ?? 1) == 0 ? 'selected' : '' }}>
                Inactive
            </option>

        </select>

        @error('is_active')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    
{{-- Product Image --}}
<div class="mb-3">

    <label for="image" class="form-label">
        Product Image
    </label>

    {{-- Current Image Preview --}}
    @if($product->image)

        <div class="mb-3">

            <p class="text-muted small mb-2">
                Current Image
            </p>

            <img
                src="{{ asset('storage/' . $product->image) }}"
                id="currentImage"
                width="120"
                height="120"
                class="rounded border object-fit-cover"
                alt="Current product image"
            >

        </div>

    @endif

    {{-- New Image Preview --}}
    <div class="mb-3" id="previewContainer" style="display: none;">

        <p class="text-muted small mb-2">
            Selected Image Preview
        </p>

        <img
            id="imagePreview"
            width="120"
            height="120"
            class="rounded border object-fit-cover"
            alt="Selected product image"
        >

    </div>

    {{-- Image Input --}}
    <input
        type="file"
        name="image"
        id="image"
        class="form-control @error('image') is-invalid @enderror"
        accept=".jpg,.jpeg,.png,.webp"
    >

    @error('image')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

    <div class="form-text">
        Allowed formats: JPG, JPEG, PNG, WEBP. Maximum size: 2 MB.
    </div>

</div>



    <button type="submit" class="btn btn-primary">
        {{ $product->exists ? 'Update Product' : 'Save Product' }}
    </button>

    <a href="{{ route('products.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

</form>
