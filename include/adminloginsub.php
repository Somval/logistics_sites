<?php

	require_once('../includes/connection.php');

	$error = array();
	if (isset($_POST['submit'])) {
		$email = isset($_POST['email'])?trim($_POST['email']): '';
		$password = isset($_POST['password'])?trim($_POST['password']): '';

		if ($email == '' || $password == '') {
			$error[] = urlencode("ALL FIELDS ARE REQUIRED");
		}else{
			$email = TrimData($_POST['email']);
			$password = TrimData($_POST['password']);
		}

		if (empty($error)) {
			$email = mysqli_real_escape_string($connect, $email);
			$password = mysqli_real_escape_string($connect, $password);

			// compare encrypted in database password with login password
			$new_pass = md5($password);
			$sql = "SELECT * FROM user WHERE email = '$email' AND password = '$new_pass'";

			$result = mysqli_query($connect, $sql);

			if (mysqli_num_rows($result) > 0) {
				while ($row = mysqli_fetch_assoc($result)) {
					session_start();
					$_SESSION['adminemail'] = $row['email'];
					$_SESSION['adminid'] = $row['id'];

					if (isset($_SESSION['adminemail'])) {
						header('location: ../admin/adminindex.php');
					}else{
						$errors = "email or password is empty";
						header('location: ../admin/adminlogin.php?error='.$errors);
					}
				}	

			}else{
				$errors = "email or password does not match";
				header('location: ../admin/adminlogin.php?error='.$errors);
				return false;
			}
		}else{
			header('location: ../admin/adminindex.php?error='.join($error, urlencode('<br>')));
		}
	}





	function TrimData($data){
		$data = htmlspecialchars($data);
		$data = trim($data);
		$data = stripcslashes($data);

		return $data;
	}

?>