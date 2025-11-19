@include('template.header')

<div class="container mt-5 p-5 text-center">
    <h1>Login</h1>
    <div class="card">
        <form method="POST">
            @csrf
            <input type="text">
        </form>
    </div>
</div>

@include('template.footer')

