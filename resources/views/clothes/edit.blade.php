@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Pakaian: {{ $cloth->nama_pakaian }}</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">

                    {{-- Peringatan jika yang login adalah Staff menggunakan Alert AdminLTE --}}
                    @if(request()->user()->hasRole('staff'))
                        <div class="alert alert-warning alert-dismissible">
                            <h5><i class="icon fas fa-exclamation-triangle"></i> Mode Staff!</h5>
                            Anda hanya diizinkan untuk mengubah jumlah Stok.
                        </div>
                    @endif

                    <div class="card card-warning">
                        <div class="card-header">
                            <h3 class="card-title">Form Edit Pakaian</h3>
                        </div>
                        
                        <form method="POST" action="{{ route('clothes.update', $cloth->id) }}">
                            @csrf
                            @method('PUT')

                            @php
                                // Cek apakah user yang login adalah staff
                                $isStaff = request()->user()->hasRole('staff');
                            @endphp
                            
                            <div class="card-body">
                                
                                <div class="form-group">
                                    <label for="nama_pakaian">Nama Pakaian</label>
                                    <input type="text" name="nama_pakaian" id="nama_pakaian" class="form-control @error('nama_pakaian') is-invalid @enderror" value="{{ old('nama_pakaian', $cloth->nama_pakaian) }}" {{ $isStaff ? 'readonly' : '' }} required>
                                    @error('nama_pakaian')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="ukuran">Ukuran</label>
                                    <input type="text" name="ukuran" id="ukuran" class="form-control @error('ukuran') is-invalid @enderror" value="{{ old('ukuran', $cloth->ukuran) }}" {{ $isStaff ? 'readonly' : '' }} required>
                                    @error('ukuran')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="stok">Stok</label>
                                    {{-- Kolom stok BEBAS diubah oleh siapa saja --}}
                                    <input type="number" name="stok" id="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $cloth->stok) }}" required>
                                    @error('stok')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="harga">Harga</label>
                                    <input type="number" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $cloth->harga) }}" {{ $isStaff ? 'readonly' : '' }} required>
                                    @error('harga')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning">Perbarui Pakaian</button>
                                <a href="{{ route('clothes.index') }}" class="btn btn-default float-right">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection