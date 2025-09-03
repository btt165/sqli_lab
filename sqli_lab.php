<?php
session_start();

if (!isset($_SESSION['level'])) {
    $_SESSION['level'] = 1;
}

function make_connection($dbname) {
    $conn = new mysqli("localhost", "root", "", $dbname);
    if ($conn->connect_error) {
        die("DB connection failed: " . $conn->connect_error);
    }
    return $conn;
}

function check_login($username, $password, $level) {
    $db = make_connection("sqli_lab");

    switch ($level) {
        case 1:
            $sql = "SELECT username FROM users WHERE username='$username' AND password='$password'";
            break;

        case 2:
            $sql = "SELECT username FROM users WHERE username=\"$username\" AND password=\"$password\"";
            break;

        case 3:
            $sql = "SELECT username FROM users WHERE username=(\"$username\") AND password=(\"$password\")";
            break;

        case 4:
            $sql = "SELECT username FROM users WHERE username=\"$username\" AND password=\"$password\"";
            if (stripos($username, "or") !== false) {
                return "<div class='alert alert-danger'>Blocked input!</div>";
            }
            break;

        case 5:
            $sql = "SELECT username FROM users WHERE username=\"$username\" AND password=\"$password\"";
            if (stripos($username, "admin") !== false) {
                return "<div class='alert alert-danger'>Blocked input!</div>";
            }
            break;

        default:
            return "<div class='alert alert-success'>🎉 Chúc mừng, bạn đã vượt qua tất cả levels!</div>";
    }

    try {
        $res = $db->query($sql);
        if ($res && $row = $res->fetch_assoc()) {
            $user = $row['username'];
            if ($user === "admin") {
                $_SESSION['level']++;
                if ($_SESSION['level'] > 5) {
                    return "<div class='alert alert-success'>🎉 Chúc mừng, bạn đã vượt qua tất cả levels!</div>";
                } else {
                    return "<div class='alert alert-success'>Chào mừng admin.</div>";
                }
            } else {
                return "<div class='alert alert-warning'>Bạn đăng nhập bằng user <b>$user</b>, nhưng chưa phải admin.<br><code>$sql</code></div>";
            }
        } else {
            return "<div class='alert alert-danger'><code>$sql</code></div>";
        }
    } catch (Exception $e) {
        return "<div class='alert alert-danger'>SQL Error: " . $e->getMessage() . "</div>";
    }
}

$message = "";
if (isset($_POST["username"]) && isset($_POST["password"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $message = check_login($username, $password, $_SESSION['level']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SQLi Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4" style="max-width: 400px; width:100%;">
            <h4 class="text-center mb-3">SQLi Lab</h4>
            <h6 class="text-center text-muted">Round <?php echo $_SESSION['level']; ?> / 5</h6>
            <form method="POST" class="mt-4">
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">SIGN IN</button>
            </form>
            <div class="mt-4">
                <?php echo $message; ?>
            </div>
        </div>
    </div>
</body>
</html>
