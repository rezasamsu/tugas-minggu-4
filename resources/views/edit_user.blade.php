    @extends('template')

    @section('content')
        <form action={{ route('user.edit', ['id' => $id]) }} method="POST">
            @csrf
            @method('PUT')
            <div>
                <label for="nama">Nama: </label>
                <input type="text" id="nama" name="nama" value={{ $nama }} required>
            </div>
            <div>
                <label for="umur">Umur: </label>
                <input type="number" id="umur" name="umur" value={{ $umur }} required>
            </div>
            <div>
                <label for="kota">Kota: </label>
                <input type="text" id="kota" name="kota" value={{ $kota }} required>
            </div>

            <button type="submit">Edit</button> </form>
    @endsection
