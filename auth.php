
<?php

session_start();

require_once "db.php";


// ==================================
// 1. REGISTER FUNCTION
// ==================================

function registerUser($username, $password) {

    global $pdo;

    $username = trim($username);

    if (empty($username) || empty($password)) {
        return [
            "success" => false,
            "message" => "All fields are required."
        ];
    }

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    try {

        $stmt = $pdo->prepare(
            "INSERT INTO users (username, password)
             VALUES (?, ?)"
        );

        $stmt->execute([
            $username,
            $hashedPassword
        ]);

        return [
            "success" => true,
            "message" => "Registration successful!"
        ];

    } catch (PDOException $e) {

        return [
            "success" => false,
            "message" => "Username already exists or registration failed."
        ];
    }
}


// ==================================
// 2. LOGIN FUNCTION
// ==================================

function loginUser($username, $password) {

    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE username = ?"
    );

    $stmt->execute([trim($username)]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify(
        $password,
        $user["password"]
    )) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        // Record last activity
        $_SESSION["last_activity"] = time();

        return [
            "success" => true,
            "message" => "Login successful!"
        ];
    }

    return [
        "success" => false,
        "message" => "Invalid username or password."
    ];
}


// ==================================
// 3. LOGOUT FUNCTION
// ==================================

function logoutUser() {

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    return [
        "success" => true,
        "message" => "Logout successful!"
    ];
}


// ==================================
// 4. SESSION CHECK FUNCTION
// ==================================

function checkSession() {

    if (!isset($_SESSION["user_id"])) {

        header("Location: login.html");
        exit;
    }

    // 15 minutes = 900 seconds
    if (
        !isset($_SESSION["last_activity"]) ||
        time() - $_SESSION["last_activity"] > 900
    ) {

        logoutUser();

        header("Location: login.html?timeout=1");
        exit;
    }

    // Update last activity
    $_SESSION["last_activity"] = time();
}


// ==================================
// 5. AJAX REQUEST HANDLERS
// ==================================

if (isset($_GET["action"])) {

    header("Content-Type: application/json");

    $action = $_GET["action"];


    // REGISTER REQUEST
    if ($action === "register") {

        $username = $_POST["username"] ?? "";
        $password = $_POST["password"] ?? "";

        $result = registerUser(
            $username,
            $password
        );

    }


    // LOGIN REQUEST
    elseif ($action === "login") {

        $username = $_POST["username"] ?? "";
        $password = $_POST["password"] ?? "";

        $result = loginUser(
            $username,
            $password
        );

        if ($result["success"]) {

            if (
                isset($_POST["remember"]) &&
                $_POST["remember"] === "true"
            ) {

                setcookie(
                    "remembered_username",
                    rawurlencode(trim($username)),
                    time() + (86400 * 30),
                    "/",
                    "",
                    false,
                    false
                );

            } else {

                setcookie(
                    "remembered_username",
                    "",
                    time() - 3600,
                    "/"
                );
            }
        }

    }


    // LOGOUT REQUEST
    elseif ($action === "logout") {

        $result = logoutUser();

    }


    // INVALID ACTION
    else {

        $result = [
            "success" => false,
            "message" => "Invalid action."
        ];
    }


    echo json_encode($result);

    exit;
}

?>
