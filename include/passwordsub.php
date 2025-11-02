<?php

	require_once('../includes/connection.php');

	$error = array();
	if (isset($_POST['submit'])) {
		$password = isset($_POST['password'])?trim($_POST['password']):'';

		$email = isset($_POST['email'])?trim($_POST['email']):'';


		if($password == "") {
			$error[] = urlencode("Please enter your password");
		}

		if(empty($error)) {
			$new_pass = md5($password);
			//update the password
			$sql = "UPDATE `user` SET `password` = '$new_pass' WHERE `email` = '$email'";
			$result = mysqli_query($connect, $sql);
			if($result) {
				$success = "Now Login With Your Details";
				header("location: ../admin/adminlogin.php?success=".$success);
			}
		}
	}







?>