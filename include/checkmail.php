<?php

	require_once('../includes/connection.php');
	$error = array();
	if (isset($_POST['submit'])) {
		$email = isset($_POST['email'])?trim($_POST['email']):'';

		if($email == "") {
			$error[] = urlencode("Please provide an email");
		}
		if(empty($error)) {
			$sql = "SELECT * FROM user WHERE email = '$email'";
			$result = mysqli_query($connect, $sql);

			if(mysqli_num_rows($result) > 0) {
				$success = "Enter your new password";
				header("location: ../admin/newpass.php?success=".$success.'&email='.$email);
			}else{
				$failed = "Email does not exist";
				header("location: ../admin/adminlogin.php?failed=".$failed);
			}
		}else{
			header("location: ../admin/adminlogin.php?error=".join($error, urlencode("<br>")));
		}
	}

?>