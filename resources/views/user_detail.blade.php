@extends('template')

@section('content')
<h1>{{ $nama }}</h1>

<div>
    <text>{{ 'nama: ' . $nama }}</text>
    <br>
    <text>{{ 'umur: ' . $umur }}</text>
    <br>
    <text>{{ 'kota: ' . $kota }}</text>
    <br>

    <br>
</div>

<div>
    <a href="{{ route('user-list') }}" style="text-decoration: none; margin-right: 10px;">
        <button>Lihat user lainnya</button>
    </a>
     <a href="{{ route('home') }}" style="text-decoration: none;">
        <button>Kembali ke Home</button>
    </a>
    <a href = "{{ route('edit-user-form', ['id' => $id])  }}" style="text-decoration: none;">
        <button>Edit</button>
    </a>
    <a href ="{{ route('delete.user',   ['id' => $id]) }}" style="text-decoration: none">
        <button>Hapus</button>
    </a>
</div>
@endsection
