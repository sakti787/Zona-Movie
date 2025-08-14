<x-app-layout>
    <div class="py-12 text-center">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 p-8 rounded-lg shadow-lg">
                <h1 class="text-3xl font-bold text-white">Lakukan Pembayaran</h1>
                <p class="text-gray-400 mt-2">Pindai QR Code di bawah ini untuk membayar Rp 15.000</p>

                {{-- Gambar QR Code Palsu Ditampilkan di Sini --}}
                <div class="my-6 flex justify-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=https://example.com/payment-success" alt="QR Code Pembayaran" class="bg-white p-2 rounded-lg">
                </div>
                
                <p class="text-gray-500 text-sm mb-6">Setelah "membayar", klik tombol di bawah ini untuk mengaktifkan akun Anda.</p>
                
                <a href="{{ route('subscription.activate') }}" class="block w-full max-w-xs mx-auto bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-full transition duration-300">
                    Saya Sudah Bayar, Aktifkan Akun
                </a>
            </div>
        </div>
    </div>
</x-app-layout>