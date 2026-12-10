
<x-layout title="Contact Us - BlogWebsite">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <h2 class="mb-4">Contact Us</h2>

                        @if(session('success'))
                            <x-alert
                                type="success"
                                :message="session('success')"
                            />
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST">

                            @csrf
    
                            <div class="mb-3">
                                <label class="form-label">Name</label>

                                <input type="text" name="name"
                                    class="form-control" value="{{ old('name') }}"
                                    placeholder="Enter your name">

                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone</label>

                                <input type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone') }}"
                                    placeholder="Enter your phone number">

                                @error('phone')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="form-control"
                                    placeholder="Enter your email">

                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea name="message" 
                                    class="form-control"
                                    rows="4"
                                    placeholder="Enter your message">{{ old('message') }}</textarea>

                                    @error('message')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Submit
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</x-layout>
