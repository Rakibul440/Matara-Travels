<?php
	class token
	{
		private $formtoken;
		
		private $oldtoken;
		
		function __construct()
		{
			if(isset($_SESSION['form_token']))
			{
				$this->oldtoken = $_SESSION['form_token'];	
			}
		}
		
		//function to generate the token//
		private function generatetoken(){
			$ip = $_SERVER['REMOTE_ADDR'];
			$uniqid = uniqid(mt_rand(), true);
			//return hash//
			return md5($ip.$uniqid);
		}
		
		public function oldsession(){
			return $this->oldtoken;	
		}
		
		public function create_token(){
			$time 			= time();
			$rand   		= rand(999,9999);
			$string 		= "jsgfsdjfjkcn7495nfdsbfsr65e";
			$token_string 	= $string.$time.$rand;
			$shuffle 		= str_shuffle($token_string);
			$token 			= crypt($shuffle,"thguihf09"); 
			return $token;			
		}
		
		public function ajax_token(){
			$_SESSION['ajax_token'] = $this->create_token();
			return $_SESSION['ajax_token'];
		}
		public function old_token(){
			return $this->oldsession();	
		}
		
		public function outputtoken(){
			$this->formtoken = $this->generatetoken();
			//Storing to session//
			$_SESSION['form_token'] = $this->formtoken;
			echo "<input type='hidden' name='form_token' id='form_key' value='".$this->formtoken."' />";
			echo "<input type='text' style='visibility:hidden;display:none;' name='form_valid' id='form_valid' >";
			echo "<input type='hidden' name='form_time' value='".time()."'>";
		}
		
		public function gettoken(){
			$this->formtoken = $this->generatetoken();
			//Storing to session//
			$_SESSION['form_token'] = $this->formtoken;
			return $this->formtoken;
		}
		
		public function validate(){
			if($_POST['form_token']==$this->oldtoken)
			{
				if(isset($_POST['email']))
				{
					if(filter_var($_POST['email'],FILTER_SANITIZE_EMAIL))
					{	
						return true;
					}else{
						return false;	
					}
				}else{
					return true;
				}
			}else{
				return false;	
			}
		}
		
		public function validate2(){
			if(isset($_POST['form_token']))
			{
				if($_POST['form_token']==$this->oldtoken)
				{
				if(isset($_POST['form_valid']) && empty($_POST['form_valid']))
				{
					$curtime 	= 	time();
					$formtime	=	$_POST['form_time'];
					$subtract 	=	$curtime-$formtime;
					if($curtime>4)
					{
						if(isset($_POST['email']))
						{
							if(filter_var($_POST['email'],FILTER_SANITIZE_EMAIL))
							{	
								return true;
							}else{
								return false;	
							}
						}else{
							return true;
						}
					}else{
						return false;	
					}
				}else{
					return false;	
				}
			}else{
				return false;	
			}
			}
		}
	}
?>