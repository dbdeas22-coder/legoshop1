<?php
session_start();
include_once 'config/database.php';
$error = [];
$fullName = '';
$email = '';
$phone = '';
$address = '';

if (isset($_POST['btn_register'])) {
    $fullName = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    if ($fullName === '') {
        $error['name'] = '<p class="text-danger">Họ tên không được để trống.</p>';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error['email'] = '<p class="text-danger">Email không hợp lệ.</p>';
    }
    if ($phone === '') {
        $error['phone'] = '<p class="text-danger">Số điện thoại không được để trống.</p>';
    }
    if ($address === '') {
        $error['address'] = '<p class="text-danger">Địa chỉ không được để trống.</p>';
    }
    if ($password === '') {
        $error['password'] = '<p class="text-danger">Mật khẩu không được để trống.</p>';
    } elseif (strlen($password) < 6) {
        $error['password'] = '<p class="text-danger">Mật khẩu cần ít nhất 6 ký tự.</p>';
    }
    if ($confirmPassword !== $password) {
        $error['confirm_password'] = '<p class="text-danger">Mật khẩu xác nhận không khớp.</p>';
    }

    if (empty($error)) {
        $sqlCheck = "SELECT cus_id FROM customers WHERE cus_email = ? LIMIT 1";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bind_param('s', $email);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();
        if ($resultCheck && $resultCheck->num_rows > 0) {
            $error['email'] = '<p class="text-danger">Email này đã được đăng ký.</p>';
        } else {
            $created = time();
            $sqlInsert = "INSERT INTO customers (cus_name, cus_email, cus_phone, cus_address, cus_password, created) VALUES (?, ?, ?, ?, ?, ?)";
            $stmtInsert = $conn->prepare($sqlInsert);
            if ($stmtInsert) {
                $stmtInsert->bind_param('sssssi', $fullName, $email, $phone, $address, $password, $created);
                if ($stmtInsert->execute()) {
                    $customerId = $stmtInsert->insert_id;
                    $_SESSION['user_login'] = [
                        'id' => $customerId,
                        'user_name' => $fullName,
                        'user_email' => $email,
                        'user_phone' => $phone,
                        'user_address' => $address,
                        'role' => 'customer',
                    ];
                    header('Location: index.php');
                    exit;
                } else {
                    $error['register_fail'] = '<div class="alert alert-danger">Đăng ký không thành công. Vui lòng thử lại.</div>';
                }
            } else {
                $error['register_fail'] = '<div class="alert alert-danger">Lỗi hệ thống. Vui lòng thử lại sau.</div>';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Đăng ký khách hàng - Lego Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/forms.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4 text-center">Đăng ký tài khoản</h3>
                        <?php if (!empty($error['register_fail'])): ?>
                            <?php echo $error['register_fail']; ?>
                        <?php endif; ?>
                        <form method="post" action="register.php">
                            <div class="mb-3">
                                <label for="name" class="form-label">Họ và tên</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($fullName); ?>" required>
                                <?php if (!empty($error['name'])): ?>
                                    <?php echo $error['name']; ?>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                                <?php if (!empty($error['email'])): ?>
                                    <?php echo $error['email']; ?>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Số điện thoại</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
                                <?php if (!empty($error['phone'])): ?>
                                    <?php echo $error['phone']; ?>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Địa chỉ</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($address); ?></textarea>
                                <?php if (!empty($error['address'])): ?>
                                    <?php echo $error['address']; ?>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mật khẩu</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <?php if (!empty($error['password'])): ?>
                                    <?php echo $error['password']; ?>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Xác nhận mật khẩu</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <?php if (!empty($error['confirm_password'])): ?>
                                    <?php echo $error['confirm_password']; ?>
                                <?php endif; ?>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="btn_register" class="btn btn-primary">Đăng ký</button>
                            </div>
                        </form>
                        <div class="mt-4 text-center">
                            <span>Đã có tài khoản? </span><a href="login.php">Đăng nhập</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
