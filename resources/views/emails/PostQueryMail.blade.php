<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>New Post Query</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .email-container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
        }

        .description {
            font-size: 16px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="email-container">
        <h1>New Post Query: {{ $title }}</h1>
        <p class="description"><strong>Description:</strong><br> {{ $description }}</p>
        
        <h2>Operator: </h2><h3>{{ $operator{'name'} }}</h3>
        <h2>Forklift Details</h2>
        <table>
            <tr>
                <th>Make</th>
                <td>{{ $forklift['make'] }}</td>
            </tr>
            <tr>
                <th>Model</th>
                <td>{{ $forklift['model'] }}</td>
            </tr>
            <tr>
                <th>Registration Date</th>
                <td>{{ $forklift['reg_date'] }}</td>
            </tr>
            <tr>
                <th>Registration No</th>
                <td>{{ $forklift['reg_no'] }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $forklift['status'] }}</td>
            </tr>
            <tr>
                <th>Created At</th>
                <td>{{ $forklift['created_at'] }}</td>
            </tr>
        </table>

        <p class="footer">This is an automated email. Please do not reply.</p>
    </div>

</body>

</html>