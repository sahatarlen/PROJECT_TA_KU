<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cetak Log Aktivitas</title>
  <style>
    body{font-family: Arial, Helvetica, sans-serif; font-size:14px}
    table{width:100%;border-collapse:collapse}
    th,td{border:1px solid #ccc;padding:8px;text-align:left}
    th{background:#f4f4f4}
    .center{text-align:center}
  </style>
</head>
<body>
  <h2>Cetak Log Aktivitas</h2>
  <p>Dicetak: {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->toDateTimeString() }}</p>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Finger ID</th>
        <th>Status</th>
        <th>Waktu</th>
      </tr>
    </thead>
    <tbody>
      @foreach($logs as $i => $log)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $log->finger_id > 0 ? 'Sidik Jari '.$log->finger_id : 'UNKNOWN' }}</td>
        <td>{{ $log->status }}</td>
        <td>{{ \Carbon\Carbon::parse($log->created_at)->timezone('Asia/Jakarta')->isoFormat('LLL') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <script>window.print();</script>
</body>
</html>
