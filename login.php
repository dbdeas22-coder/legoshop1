<?php
session_start();
include_once 'config/database.php';
$error = [];
$loginEmail = '';
$flashMessage = '';
if (!empty($_SESSION['error_message'])) {
    $flashMessage = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
if (!empty($_SESSION['success_message'])) {
    $flashMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if (!empty($_SESSION['user_login'])) {
    header('Location: index.php');
    exit;
}

if (isset($_POST['btn_login'])) {
    $loginEmail = trim($_POST['mail'] ?? '');
    $loginPassword = trim($_POST['pass'] ?? '');

    if ($loginEmail === '') {
        $error['mail'] = '<p class="text-danger">Email không được để trống.</p>';
    }
    if ($loginPassword === '') {
        $error['pass'] = '<p class="text-danger">Mật khẩu không được để trống.</p>';
    }

    if (empty($error)) {
        // Fetch customer by email only, then verify password so we can support hashed passwords and migration
        $sql = "SELECT * FROM customers WHERE cus_email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('s', $loginEmail);
            $stmt->execute();
            $result = $stmt->get_result();
            $customer = $result ? $result->fetch_assoc() : null;
            if ($customer) {
                $stored = $customer['cus_password'];

                if (password_verify($loginPassword, $stored)) {
                    session_regenerate_id(true);
                    $_SESSION['user_login'] = [
                        'id' => $customer['cus_id'],
                        'user_name' => $customer['cus_name'],
                        'user_email' => $customer['cus_email'],
                        'user_phone' => $customer['cus_phone'],
                        'user_address' => $customer['cus_address'],
                        'role' => 'customer',
                    ];
                    header('Location: index.php');
                    exit();
                }

                // Fallback: plaintext password stored in DB -> migrate to hashed password
                if ($loginPassword === $stored) {
                    $newHash = password_hash($loginPassword, PASSWORD_DEFAULT);
                    $up = $conn->prepare('UPDATE customers SET cus_password = ? WHERE cus_id = ?');
                    if ($up) {
                        $up->bind_param('si', $newHash, $customer['cus_id']);
                        $up->execute();
                    }
                    session_regenerate_id(true);
                    $_SESSION['user_login'] = [
                        'id' => $customer['cus_id'],
                        'user_name' => $customer['cus_name'],
                        'user_email' => $customer['cus_email'],
                        'user_phone' => $customer['cus_phone'],
                        'user_address' => $customer['cus_address'],
                        'role' => 'customer',
                    ];
                    header('Location: index.php');
                    exit();
                }
            }
        }

        $error['login_fail'] = '<div class="alert alert-danger">Email hoặc mật khẩu không chính xác.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Đăng nhập khách hàng - Lego Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/forms.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4 text-center">Đăng nhập khách hàng</h3>

                        <?php if (!empty($flashMessage)): ?>
                            <div class="alert alert-warning"><?php echo htmlspecialchars($flashMessage); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($error['login_fail'])): ?>
                            <?php echo $error['login_fail']; ?>
                        <?php endif; ?>

                        <form method="post" action="login.php">
                            <div class="mb-3">
                                <label for="mail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="mail" name="mail" value="<?php echo htmlspecialchars($loginEmail); ?>" required>
                                <?php if (!empty($error['mail'])): ?>
                                    <?php echo $error['mail']; ?>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="pass" class="form-label">Mật khẩu</label>
                                <input type="password" class="form-control" id="pass" name="pass" required>
                                <?php if (!empty($error['pass'])): ?>
                                    <?php echo $error['pass']; ?>
                                <?php endif; ?>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="btn_login" class="btn btn-primary">Đăng nhập</button>
                            </div>
                        </form>

                        <div class="mt-3 text-center">
                            <span>Chưa có tài khoản? </span><a href="register.php">Đăng ký ngay</a>
                        </div>
                        <div class="mt-2 text-center">
                            <a href="index.php">Quay lại cửa hàng</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
