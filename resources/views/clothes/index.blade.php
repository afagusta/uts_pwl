<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Pakaian</h2>
            
            @can('create clothes')
            <a href="{{ route('clothes.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Tambah Pakaian
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-3 rounded">
                {{ session('status') }}
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">Nama Pakaian</th>
                                <th class="px-6 py-3 text-center">Ukuran</th>
                                <th class="px-6 py-3 text-center">Stok</th>
                                <th class="px-6 py-3">Harga</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clothes as $cloth)
                            <tr class="bg-white border-b">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $cloth->nama_pakaian }}</td>
                                <td class="px-6 py-4 text-center">{{ $cloth->ukuran }}</td>
                                <td class="px-6 py-4 text-center">{{ $cloth->stok }}</td>
                                <td class="px-6 py-4">Rp {{ number_format($cloth->harga, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    
                                    @can('edit clothes')
                                    <a href="{{ route('clothes.edit', $cloth) }}" class="text-blue-600 hover:underline">Edit</a>
                                    @endcan

                                    @can('delete clothes')
                                    <form action="{{ route('clothes.destroy', $cloth) }}" method="POST" class="inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                                    </form>
                                    @endcan

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>