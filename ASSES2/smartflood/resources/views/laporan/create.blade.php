<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Laporan Banjir</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-bold text-gray-700">Lokasi Sensor (Ketik Nama Lokasi)</label>
                        <input list="lokasi-list" name="nama_lokasi" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: Jembatan Dayeuhkolot" required>
                        <datalist id="lokasi-list">
                            @foreach($lokasis as $lokasi)
                                <option value="{{ $lokasi->nama_lokasi }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-gray-700">Ketinggian Air (cm)</label>
                        <input type="number" name="ketinggian_air" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-gray-700">Deskripsi</label>
                        <textarea name="deskripsi" class="w-full border-gray-300 rounded-md shadow-sm" required></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold text-gray-700">Foto Bukti</label>
                        <input type="file" name="foto_bukti" class="w-full" required>
                    </div>

                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md font-bold">Kirim Laporan</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>