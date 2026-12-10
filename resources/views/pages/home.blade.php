<x-layout title="Home - BlogWebsite">

    <h1>Welcome to BlogWebsite</h1>

    <x-alert
        type="success"
        message="Welcome! Your website is working."
    />

    <x-alert
        type="warning"
        message="Please check your details."
    />

    <x-alert
        type="danger"
        message="Something went wrong."
    />

    <div class="row mt-4">

    <div class="col-md-4">
        <x-card
            title="Test Course"
            description="Test Laravel from basics."
            price="999"
        />
    </div>

    <div class="col-md-4">
        <x-card
            title="PHP Course"
            description="Learn PHP programming."
            price="599"
        />
    </div>

    <div class="col-md-4">
        <x-card
            title="MySQL Course"
            description="Learn database management."
            price="499"
        />
    </div>

</div>

</x-layout>