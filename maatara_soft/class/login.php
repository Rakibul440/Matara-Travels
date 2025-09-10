<?php
	class login{
		private function check_login($conn,$username,$password){
			$get_username = mysqli_query($conn,"SELECT * FROM `users` WHERE uname='$username'");
			$count_uname = 	mysqli_num_rows($get_username);
			if($count_uname>0){
				$check_password = mysqli_fetch_assoc($get_username);
				$return_login	=	array();
				if($check_password['password']==md5($password)){
					$token = str_shuffle("mnk1l2o3i4j5p6u6y7h8b9g0frcv1248hjgjhzaswq");
					$token = substr($token,6);
					$return_login[0] = true;
					$return_login[1] = $check_password['uname'];
					$return_login[2] = $token;
					$return_login[3] = $check_password['type'];
					if($check_password['type']=='mlm_user'){
						$sel_mem 	= mysqli_query($conn,"SELECT `m_reg_no` FROM `member` WHERE `uname`='$return_login[1]'");
						$fetch_mem	= mysqli_fetch_assoc($sel_mem);
						$return_login[4] = $fetch_mem['m_reg_no'];
					}
					return $return_login;
				}else{
					$return_login[0] = false;
					return $return_login[0];
				}
			}
		}
		public function get_login($conn,$username,$password){
			return $this->check_login($conn,$username,$password);
		}
	}
?>