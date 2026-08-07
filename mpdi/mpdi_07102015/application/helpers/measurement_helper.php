<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Time Invertal
 *
 */
if ( ! function_exists('purging_time'))
{
	function purging_time()
	{
		$CI =& get_instance();
		
		$setting = $CI->db->get('setting');
		$setting = $setting->row();
		
		$data = $setting->setting_purging_time;
		
		return $data;
	}
}