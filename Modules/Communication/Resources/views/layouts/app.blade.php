<!DOCTYPE html>
<html>
<head>
    <title>Recordings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Meeting Recordings</h2>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @if (!empty($recordings))
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Meeting Name</th>
                    <th>Recording URL</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recordings as $rec)
                    <tr>
                        <td>{{ $rec['name'] }}</td>
                        <td>
                            @if ($rec['url'])
                                <a href="{{ $rec['url'] }}" target="_blank">View Recording</a>
                            @else
                                Not available
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No recordings found for this meeting.</p>
    @endif
</div>
</body>
</html>
