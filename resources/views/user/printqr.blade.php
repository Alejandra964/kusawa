<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Codes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .qr-container {
            margin-bottom: 20px;
            page-break-inside: avoid;
            /* Prevent page breaks inside a QR container */
        }

        .qr-container p {
            margin: 0;
        }

        .qr-code {
            display: block;
            margin: 10px auto;
        }
    </style>
</head>

<body>
    <h2>Forklift QR Codes</h2>
    @foreach($forklifts as $forklift)
        <div class="qr-container">
            <p><strong>Reg No:</strong> {{ $forklift->reg_no }}</p>
            <img class="qr-code" src="{{ $forklift->qr_code }}" alt="QR Code for {{ $forklift->reg_no }}">
        </div>
        <hr>
    @endforeach
</body>

</html>