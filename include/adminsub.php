<?php

	require_once('../includes/connection.php');


	$error = array();
	if (isset($_POST['submit'])) {
		$email = isset($_POST['email'])?trim($_POST['email']):'';
		$username = isset($_POST['username'])?trim($_POST['username']):'';
		$password = isset($_POST['password'])?trim($_POST['password']):'';

		if ($email == "" || $username == "" || $password == "") {
			$error[] = urlencode("All fields are required");
		}else{
			$email = TrimData($_POST['email']);	
			$username = TrimData($_POST['username']);
			$password = TrimData($_POST['password']);
		}
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$error[] = "invalid email format";
			}

		if (empty($error)) {
			$email = mysqli_real_escape_string($connect, $email);
			$username = mysqli_real_escape_string($connect, $username);
			$password = mysqli_real_escape_string($connect, $password);
			
			$check = "SELECT * FROM user WHERE email = '$email' ";
			$check_result = mysqli_query($connect, $check);
			if (mysqli_num_rows($check_result) == 1) {
				$exist = "User with Email Address Already Exits";
				header("location: adminregister.php?error=".$exist);
			}else{
				$new_password= md5($password);
				//inserting into database
				$sql = "INSERT INTO user(email, username, password)VALUES('$email', '$username', '$new_password')";

				$result = mysqli_query($connect, $sql);

				//checking if the values were saved sucessfully
				if ($result) {
					$success = "Sucessful";
					header("location: ../admin/adminlogin.php?success=".$success);
				}else{
					$failed = "Error Registering Your Details";
					header("location: ../admin/adminregister.php?error=".$failed);
					}
			}
			
		}else{
			header("location: ../admin/adminregister.php?error=".join($error, urlencode('<br>')));
		}
	}


	function TrimData($data){
		$data = htmlspecialchars($data);
		$data = trim($data);
		$data = stripcslashes($data);

		return $data;
	}

?>