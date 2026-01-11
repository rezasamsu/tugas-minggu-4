@extends('template')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nama Orang</title>
</head>
<body>
    <h1>Berikut nama mahasiswa baru tahun ini</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach($data as $item) {
                 echo "<tr>";
                 echo "<td>{$item->nama}</td>";
                 echo '<td>
                    <a href="' . route('user-detail', ['id' => $item->id]) . '"><button>Lihat Detail</button></a>
                </td>';
                 echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
@endsection
