<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Uploaded Invoices</title>
</head>
<body>
    <h2>Uploaded Invoices</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(count($pdfs))
        <ul>
            @foreach($pdfs as $pdf)
                <li>
                    {{ basename($pdf) }} 
                    <a href="{{ asset('storage/invoices/' . basename($pdf)) }}" target="_blank">View</a>

                </li>
            @endforeach
        </ul>
    @else
        <p>No invoices uploaded yet.</p>
    @endif

    <a href="{{ route('admin.upload') }}">← Back to Upload</a>
</body>
</html>
