    @extends('template')

    @section('content')
        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            <div>
                <label for="nama">Nama: </label>
                <input type="text" id="nama" name="nama" required>
            </div>
            <div>
                <label for="umur">Umur: </label>
                <input type="number" id="umur" name="umur" required>
            </div>
            <div>
                <label for="kota">Kota: </label>
                <input type="text" id="kota" name="kota" required>
            </div>

            <button type="submit">Simpan</button> </form>
    @endsection
