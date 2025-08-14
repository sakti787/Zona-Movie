<x-app-layout>
    <div class="py-12 text-center">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 p-8 rounded-lg shadow-lg">
                <h1 class="text-3xl font-bold text-white">Pilih Paket Anda</h1>
                <p class="text-gray-400 mt-2">Hanya satu langkah lagi untuk menikmati ribuan film.</p>
                <div class="mt-6 border-2 border-gray-700 rounded-lg p-4 inline-block">
                    <p class="text-lg text-white">Langganan 1 Bulan</p>
                    <p class="text-2xl font-bold text-red-500">Rp 15.000</p>
                </div>
                <a href="{{ route('subscription.payment') }}" class="mt-8 block w-full max-w-xs mx-auto bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-full transition duration-300">
                    Lanjut ke Pembayaran
                </a>
            </div>
        </div>
    </div>
</x-app-layout>