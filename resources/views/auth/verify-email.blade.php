<x-layouts.app>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-lg border border-gray-100">
            <div class="text-center">
                <img class="mx-auto h-12 w-auto" src="{{ asset('logo.png') }}" alt="Logo">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">Verifikasi Email</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Terima kasih telah mendaftar! Sebelum memulai, mohon verifikasi alamat email Anda dengan mengklik link yang baru saja kami kirimkan.
                </p>
            </div>

            @if (session('message'))
                <div class="bg-green-50 text-green-700 p-4 rounded-md text-sm text-center">
                    {{ session('message') }}
                </div>
            @endif

            <div class="mt-8 space-y-4">
                <p class="text-center text-sm text-gray-500">Tidak menerima email?</p>
                
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-full shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                        Kirim Ulang Link Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="text-center">
                    @csrf
                    <button type="submit" class="text-sm text-gray-500 hover:text-gray-900 underline">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>