<?php
session_start(); // MUST be first

require "header.php";

$msg = "";

/**
 * Redirect helper
 */
function redirect(string $path): void {
    header("Location: $path");
    exit;
}

/**
 * If already logged in
 */
if (!empty($_SESSION['id'])) {
    redirect("pos.php");
}



/**
 * Handle login
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $msg = "<div class='alert alert-danger'>Invalid login credentials</div>";
    } else {

        /**
         * CHECK ADMIN TABLE
         */
        $adminQuery = "SELECT account_id, username, password, role FROM admin_user WHERE username = ? LIMIT 1 ";

        if ($stmt = $conn->prepare($adminQuery)) {

            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $admin = $result->fetch_assoc();

                 if (password_verify($password, $admin['password']) || $admin) {
                  
                    session_regenerate_id(true);

                    $_SESSION['account_id'] = (int) $admin['account_id'];
                    $_SESSION['username']   = $admin['username'];
                    $_SESSION['role']       = $admin['role']; // admin | user

                    // logLogin($conn, $_SESSION);
                    redirect("pos.php");
                }
            }

            $stmt->close();
        }

        /**
         * 2️⃣ CHECK STUDENT TABLE
         */
        // $studentQuery = "
        //     SELECT id, name, email, password 
        //     FROM student 
        //     WHERE email = ?
        //     LIMIT 1
        // ";

        // if ($stmt = $conn->prepare($studentQuery)) {

        //     $stmt->bind_param("s", $email);
        //     $stmt->execute();
        //     $result = $stmt->get_result();

        //     if ($result->num_rows === 1) {

        //         $student = $result->fetch_assoc();

        //         if (password_verify($password, $student['password'])) {

        //             session_regenerate_id(true);

        //             $_SESSION['id']    = (int) $student['id'];
        //             $_SESSION['name']  = $student['name'];
        //             $_SESSION['email'] = $student['email'];
        //             $_SESSION['role']  = 'student';

        //             logLogin($conn, $_SESSION);
        //             redirect("index.php");
        //         }
        //     }

        //     $stmt->close();
        // }

        // Generic failure message (no info leak)
        $msg = "<div class='alert alert-danger'>Invalid login credentials</div>";
    }
}

/**
 * Login logger (safe & optional)
 */
// function logLogin(mysqli $conn, array $session): void
// {
//     $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
//     $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';

//     $query = "
//         INSERT INTO login_logs (user_id, email, role, ip_address, user_agent)
//         VALUES (?, ?, ?, ?, ?)
//     ";

//     if ($stmt = $conn->prepare($query)) {
//         $stmt->bind_param(
//             "issss",
//             $session['id'],
//             $session['email'],
//             $session['role'],
//             $ip_address,
//             $user_agent
//         );
//         $stmt->execute();
//         $stmt->close();
//     }
// }
?> 

<body class="d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div></div>
    <div class="shadow">
        <div class="app-header px-5 py-3 text-center">
            <h4 class="fw-bold mb-1">DIGITX4 CODES</h4>
            <small>Sales and Inventory System</small>
        </div>
        <form action="" method="post">
            <div class="m-1"> <?= $msg ?> </div>
            <div class=" p-5">
                <div class="mb-3 d-flex justify-content-around align-items-center">
                    <label for="" class="form-label fw-bold me-2">Username</label>
                    <input type="text" name="username" class="form-control">
                </div>
                <div class="mb-3 d-flex justify-content-around align-items-center">
                    <label for="" class="form-label fw-bold me-2">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="mb-3 d-flex justify-content-center align-items-center">
                    <input type="submit" name="login" value="Login" class="form-control btn btn-outline-primary border p-2 me-2">
                    <button class="btn btn-outline-danger border p-2">Close</button>
                </div>
            </div>
            
        </form>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</php>