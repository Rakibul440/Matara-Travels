<?php
/*
 * jQuery File Upload Plugin PHP Example
 * https://github.com/blueimp/jQuery-File-Upload
 *
 * Copyright 2010, Sebastian Tschan
 * https://blueimp.net
 *
 * Licensed under the MIT license:
 * http://www.opensource.org/licenses/MIT
 */
session_start();
error_reporting(E_ALL | E_STRICT);
require('UploadHandler.php');
$user_filedirectory = 5;
$urlHolder = $_SESSION['dir_url'];
$options = array(
				'upload_dir' => $_SERVER['DOCUMENT_ROOT'].'/monal/'.$urlHolder.'/',
					'upload_url' => '/monal/'.$urlHolder.'/',
);
if($urlHolder){
    $upload_handler = new UploadHandler($options , true , null);
} 

