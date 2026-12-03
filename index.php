<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP & HTML Starter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px;
        }
        .card {
            max-width: 500px;
            margin: auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        input, button {
            padding: 10px;
            margin-top: 8px;
            width: 100%;
            box-sizing: border-box;
        }
        button {
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 12px;
        }
        .greeting {
            margin-top: 16px;
            padding: 12px;
            background: #eef2ff;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>PHP + HTML Greeting</h2>

        <?php
            $name = "";
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                $name = htmlspecialchars(trim($_POST["username"] ?? ""));
            }
        ?>

        <form method="POST" action="">
            <label for="username">Enter your name:</label>
            <input type="text" id="username" name="username" placeholder="e.g. Tonmoy" required>
            <button type="submit">Submit</button>
        </form>

        <?php if (!empty($name)): ?>
            <div class="greeting">
                Hello, <strong><?php echo $name; ?></strong>! Current time: <?php echo date("d M Y, h:i A"); ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>