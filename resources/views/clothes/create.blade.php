<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Pakaian Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-xl bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('clothes.store') }}" class="space-y-6">
                    @csrf
                    
                    <div>
                        <x-input-label for="nama_pakaian" value="Nama Pakaian" />
                        <x-text-input id="nama_pakaian" name="nama_pakaian" type="text" class="mt-1 block w-full" :value="old('nama_pakaian')" required autofocus />
                        <x-input-error :messages="$errors->get('nama_pakaian')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="ukuran" value="Ukuran" />
                        <x-text-input id="ukuran" name="ukuran" type="text" class="mt-1 block w-full" :value="old('ukuran')" placeholder="Contoh: S, M, L, XL" required />
                        <x-input-error :messages="$errors->get('ukuran')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="stok" value="Stok Awal" />
                        <x-text-input id="stok" name="stok" type="number" class="mt-1 block w-full" :value="old('stok')" min="0" required />
                        <x-input-error :messages="$errors->get('stok')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="harga" value="Harga (Rp)" />
                        <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full" :value="old('harga')" min="0" required />
                        <x-input-error :messages="$errors->get('harga')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Simpan Pakaian</x-primary-button>
                        <a href="{{ route('clothes.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>