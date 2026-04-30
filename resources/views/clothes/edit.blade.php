<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Pakaian: {{ $cloth->nama_pakaian }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl bg-white p-6 shadow sm:rounded-lg">
                
                {{-- Peringatan jika yang login adalah Staff --}}
                @if(request()->user()->hasRole('staff'))
                    <div class="mb-4 p-4 bg-yellow-100 text-yellow-800 rounded-md text-sm">
                        <strong>Mode Staff:</strong> Anda hanya diizinkan untuk mengubah jumlah Stok.
                    </div>
                @endif

                <form method="POST" action="{{ route('clothes.update', $cloth) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @php
                        // Cek apakah user yang login adalah staff
                        $isStaff = request()->user()->hasRole('staff');
                    @endphp

                    <div>
                        <x-input-label for="nama_pakaian" value="Nama Pakaian" />
                        <x-text-input id="nama_pakaian" name="nama_pakaian" type="text" class="mt-1 block w-full {{ $isStaff ? 'bg-gray-100' : '' }}" :value="old('nama_pakaian', $cloth->nama_pakaian)" :readonly="$isStaff" required />
                    </div>

                    <div>
                        <x-input-label for="ukuran" value="Ukuran" />
                        <x-text-input id="ukuran" name="ukuran" type="text" class="mt-1 block w-full {{ $isStaff ? 'bg-gray-100' : '' }}" :value="old('ukuran', $cloth->ukuran)" :readonly="$isStaff" required />
                    </div>

                    <div>
                        <x-input-label for="stok" value="Stok" />
                        {{-- Kolom stok BEBAS diubah oleh siapa saja --}}
                        <x-text-input id="stok" name="stok" type="number" class="mt-1 block w-full" :value="old('stok', $cloth->stok)" required />
                    </div>

                    <div>
                        <x-input-label for="harga" value="Harga" />
                        <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full {{ $isStaff ? 'bg-gray-100' : '' }}" :value="old('harga', $cloth->harga)" :readonly="$isStaff" required />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Perbarui Pakaian</x-primary-button>
                        <a href="{{ route('clothes.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>