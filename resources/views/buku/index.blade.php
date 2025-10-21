<x-guest-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                @if (session('status'))
                    <div class="alert alert-success mb-4" role="alert">
                        {{ session('status') }}
                    </div>
                @endif
            </div>
            <h2 class="text-center mb-4">Selamat Datang di Website Manajemen Buku</h2>
        </div>
    </div>
</x-guest-layout>