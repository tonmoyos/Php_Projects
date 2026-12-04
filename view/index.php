
<!DOCTYPE html>
<html>
<head>
    <title>Simple PHP Form</title>
</head>
<body>

    <h2>PHP Registration Form</h2>

    <form method="POST">
        Enter Your Name:
        <input type="text" name="username" required>

        <button type="submit" name="submit">Submit</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['username'];

        echo "<h3>Welcome, " . htmlspecialchars($name) . "!</h3>";
    }
    ?>

</body>
</html>
