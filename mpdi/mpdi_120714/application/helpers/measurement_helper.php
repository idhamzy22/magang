<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Time Invertal
 *
 */
if ( ! function_exists('time_get_measurement'))
{
	function time_get_measurement()
	{
		$CI =& get_instance();
		
		$setting = $CI->db->get('setting');
		$setting = $setting->row();
		
		$measurement = unserialize($setting->setting_interval_measurement);
		$data  = $measurement['i'] > 0?($measurement['i']*60*1000):0;
		$data +=$measurement['s']>0?($measurement['s']*1000):0;
		
		return $data;
	}
}