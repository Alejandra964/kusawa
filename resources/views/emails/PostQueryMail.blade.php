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
    </div>

</body>

</html>