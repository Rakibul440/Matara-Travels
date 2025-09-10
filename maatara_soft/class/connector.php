<?php
	class connection{
		private function get_connect(){
			$connect = mysqli_connect("localhost","u442385118_maatara","84ffkn9]B","u442385118_maatara");
			return $connect;
		}
		
		public function conn(){
			return $this->get_connect();	
		}
	}
?>