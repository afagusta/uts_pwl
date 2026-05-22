@extends('layouts.app')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Daftar Pakaian</h1>
                </div>
                <div class="col-sm-6 text-right">
                    @can('create clothes')
                    <a href="{{ route('clothes.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Pakaian
                    </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            
            @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <div class="card">
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Nama Pakaian</th>
                                <th class="text-center">Ukuran</th>
                                <th class="text-center">Stok</th>
                                <th>Harga</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clothes as $cloth)
                            <tr>
                                <td class="align-middle">{{ $cloth->nama_pakaian }}</td>
                                <td class="align-middle text-center">{{ $cloth->ukuran }}</td>
                                <td class="align-middle text-center">{{ $cloth->stok }}</td>
                                <td class="align-middle">Rp {{ number_format($cloth->harga, 0, ',', '.') }}</td>
                                <td class="text-right">
                                    
                                    @can('edit clothes')
                                    <a href="{{ route('clothes.edit', $cloth) }}" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>
                                    @endcan

                                    @can('delete clothes')
                                    <form action="{{ route('clothes.destroy', $cloth) }}" method="POST" class="d-inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Hapus
                                        </button>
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
    </section>
@endsection