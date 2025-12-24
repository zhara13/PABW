<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Laporan Banjir') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Data Terkini</h3>
                    <a href="{{ route('laporan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition">
                        + Buat Laporan Baru
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 border-b text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                                <th class="px-6 py-3 border-b text-left text-xs font-medium text-gray-500 uppercase">Ketinggian</th>
                                <th class="px-6 py-3 border-b text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 border-b text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($laporans as $laporan)
                            <tr>
                                <td class="px-6 py-4 border-b">{{ $laporan->lokasiSensor->nama_lokasi }}</td>
                                <td class="px-6 py-4 border-b">{{ $laporan->ketinggian_air }} cm</td>
                                <td class="px-6 py-4 border-b">
                                    <span class="px-2 py-1 rounded text-xs {{ $laporan->status_risiko == 'Bahaya' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $laporan->status_risiko }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 border-b text-blue-600">
                                    <a href="{{ route('laporan.edit', $laporan->id) }}">Edit</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada data laporan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>