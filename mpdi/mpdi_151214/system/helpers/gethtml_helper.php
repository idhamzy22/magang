<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');


if ( ! function_exists('geturlhtml'))
{
	function geturlhtml($url){
		 // inisialisasi CURL
		 $data = curl_init();
		 // setting CURL
		 curl_setopt($data, CURLOPT_RETURNTRANSFER, 1);
		 curl_setopt($data, CURLOPT_URL, $url);
		 // menjalankan CURL untuk membaca isi file
		 $result = curl_exec($data);
		 $status = curl_getinfo($data);
		 curl_close($data);
		 if($status['http_code'] == '200'){
		 return $result;
		 } else {
		 return false;
		 }
	}
}