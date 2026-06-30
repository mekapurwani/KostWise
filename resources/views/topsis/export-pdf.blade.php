<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Hasil TOPSIS - KostWise</title>
  <style>
    body { font-family: sans-serif; font-size: 12px; }
    h2 { color: #1a237e; margin-bottom: 4px; }
    p.sub { color: #666; margin-top: 0; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #1a237e; color: white; padding: 8px; text-align: left; }
    td { padding: 8px; border-bottom: 1px solid #ddd; }
    tr:nth-child(even) { background: #f8f9fa; }
    .terbaik { background: #e8f5e9 !important; font-weight: bold; }
  </style>
</head>
<body>
  <h2>Hasil Perangkingan TOPSIS – KostWise</h2>
  <p class="sub">SPK Pemilihan Kost Terbaik di Singaraja · Universitas Pendidikan Ganesha · {{ date('d F Y') }}</p>

  <table>
    <thead>
      <tr>
        <th>Ranking</th>
        <th>Kode</th>
        <th>Nama Kost</th>
        <th>Nilai Preferensi (V)</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($data as $row)
      <tr class="{{ $row[0] == 1 ? 'terbaik' : '' }}">
        <td>{{ $row[0] }}</td>
        <td>{{ $row[1] }}</td>
        <td>{{ $row[2] }}</td>
        <td>{{ number_format($row[3], 4) }}</td>
        <td>{{ $row[4] }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>