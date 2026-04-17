<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: google-login.php'); // Redirect to Google sign-in if not authenticated
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Signup</title>
</head>
<body>
    <h2>Complete Your Signup</h2>
    <form action="process-signup.php" method="post">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br>
        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone" required><br>
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
