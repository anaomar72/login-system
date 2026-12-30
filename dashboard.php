
<?php

require_once "auth.php";


checkSession();

?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
</head>
<body>

    <h1>Welcome to Dashboard</h1>

    <h3>
        Hello, <?php
        echo htmlspecialchars($_SESSION["username"]);
        ?>!
    </h3>

    <p>You are successfully logged in.</p>

    <p>
        Your Role:
        <?php
        echo htmlspecialchars($_SESSION["role"]);
        ?>
    </p>

    <br>

    <a href="admin.php">Admin Page</a>

    <br><br>

   <button onclick="logout()">Logout</button>

<script>
async function logout() {
    try {
        const response = await fetch("auth.php?action=logout");
        const result = await response.json();

        if (result.success) {
            window.location.href = "login.html";
        } else {
            alert(result.message);
        }
    } catch (error) {
        alert("An error occurred during logout.");
    }
}
</script>

</body>
</html>
