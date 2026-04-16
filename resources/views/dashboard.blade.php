<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WA Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0f1117; color: #fff; font-family: sans-serif; padding: 24px; }
        h1 { margin-bottom: 24px; color: #25D366; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e2130; padding: 12px; text-align: left; color: #b0b8cc; }
        td { padding: 12px; border-bottom: 1px solid #2a2f45; }
        tr:hover td { background: #1e2130; }
        .badge { background: #25D366; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>
    <h1>WA Notification Dashboard</h1>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Pengirim</th>
                <th>Pesan</th>
                <th>Sumber</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $msg)
            <tr>
                <td>{{ $msg->id }}</td>
                <td>{{ $msg->title }}</td>
                <td>{{ $msg->message }}</td>
                <td>
                    <span class="badge">
                        {{ $msg->source === 'com.whatsapp' ? 'WA' : 'WA Business' }}
                    </span>
                </td>
                <td>{{ $msg->created_at->format('d M Y, H:i:s') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; color:#606880; padding: 40px;">
                    Belum ada pesan masuk
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px; color: #606880;">
        {{ $messages->links() }}
    </div>
</body>
</html>