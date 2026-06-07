<?php
session_start();
include_once('../config/database.php');
$error = [];
global $conn;

if (isset($_POST['btn_login'])) {
	// validate dữ liệu
	if (empty($_POST['mail'])) {
		$error['mail'] = '<p class="text-danger">Không được để trống</p>';
	} else {
		$mail = trim($_POST['mail']);
	}
	if (empty($_POST['pass'])) {
		$error['pass'] = '<p class="text-danger">Không được để trống</p>';
	} else {
		$pass = $_POST['pass'];
	}

	if (isset($mail) && isset($pass)) {
		// Prepared statement to fetch user by email
		$stmt = $conn->prepare('SELECT * FROM users WHERE user_mail = ? LIMIT 1');
		if ($stmt) {
			$stmt->bind_param('s', $mail);
			$stmt->execute();
			$result = $stmt->get_result();
			$user = $result ? $result->fetch_assoc() : null;

			if ($user) {
				$stored = $user['user_pass'];

				// If stored password is hashed, verify with password_verify
				if (password_verify($pass, $stored)) {
					session_regenerate_id(true);
					$_SESSION['user_login'] = $user;
					header('Location: index.php');
					exit();
				}

				// Fallback: if passwords stored in plaintext, compare and rehash
				if ($pass === $stored) {
					$newHash = password_hash($pass, PASSWORD_DEFAULT);
					$updt = $conn->prepare('UPDATE users SET user_pass = ? WHERE users_id = ?');
					if ($updt) {
						$updt->bind_param('si', $newHash, $user['users_id']);
						$updt->execute();
					}
					session_regenerate_id(true);
					$user['user_pass'] = $newHash;
					$_SESSION['user_login'] = $user;
					header('Location: index.php');
					exit();
				}
			}
		}

		$error['login_fail'] = '<div class="alert alert-danger">Tài khoản không hợp lệ !</div>';
	}
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>LegoShop - Administrator</title>

	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/bootstrap-table.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">

	<!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->

</head>

<body>

	<div class="row">
		<div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
			<div class="login-panel panel panel-default">
				<div class="panel-heading">Lego-shop - Administrator</div>
				<div class="panel-body">
					<?php if (isset($error['login_fail'])) {
						echo $error['login_fail'];
					}
					?>
					<form action="" role="form" method="post">
						<fieldset>
							<div class="form-group">
								<input class="form-control" placeholder="E-mail" name="mail" type="email" autofocus>
							</div>

							<?php
							if (isset($error['mail'])) {
								echo $error['mail'];
							}
							?>

							<div class="form-group">
								<input class="form-control" placeholder="Mật khẩu" name="pass" type="password" value="">
							</div>

							<?php
							if (isset($error['pass'])) {
								echo $error['pass'];
							}
							?>

							<div class="checkbox">
								<label>
									<input name="remember" type="checkbox" value="Remember Me">Nhớ tài khoản
								</label>
							</div>
							<button type="submit" name="btn_login" class="btn btn-primary">Đăng nhập</button>
						</fieldset>
					</form>
				</div>
			</div>
		</div><!-- /.col-->
	</div><!-- /.row -->

</body>

</html>