@extends('pelanggan.layout')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="pull-left">
                <h2>HALAMAN DATA PELANGGAN</h2>
            </div>
            <div class="pull-right mb-2">
                <a class="btn btn-success" href="{{ route('pelanggan.create') }}"> Tambah</a>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>HP</th>
            <th width="280px">Aksi</th>
        </tr>
        @foreach ($dataPelanggan as $pl)
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $pl->nama }}</td>
            <td>{{ $pl->email }}</td>
            <td>{{ $pl->hp }}</td>
            <td>
                <form action="{{ route('pelanggan.destroy',$pl->id) }}" method="POST">
                    <a class="btn btn-info btn-sm" href="{{ route('pelanggan.show',$pl->id) }}">Detail</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('pelanggan.edit',$pl->id) }}">Ubah</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    {{-- Jika menggunakan paginate --}}
    {!! $dataPelanggan->links() !!}
@endsection