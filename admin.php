
<?php
require_once "auth.php";

checkSession();

if ($_SESSION["role"] !== "admin") {
    http_response_code(403);
    die("Access Denied. Admins only.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Page</title>
</head>
<body>

<h1>Admin Dashboard</h1>

<p>Welcome, Administrator!</p>

<p>You have permission to access this page.</p>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
