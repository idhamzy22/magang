<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Apps extends CI_Controller {

	public function index()
	{
		redirect('apps/applets/overview');
	}
	
	//======= TABLE ======//
	
	public function table()
	{
		$this->db->where('device_alias', $this->uri->segment(3));
		$q = $this->db->get('device');
		if($q->num_rows() > 0) {
			foreach($q->result() as $d) {
				$name = $d->device_name;
				$ip = $d->device_host;
				$port = $d->device_port;
			}
		} else {
			$name = '';
			$ip = '';
			$port = '';
		}
		
		$data['device_name']	= $name;
		$data['ip']	= $ip;
		$data['port']	= $port;
		
		$data['layout']	= 'table';
		$this->load->view('index', $data);
	}
	
	public function table_data()
	{
		/*
		if($this->uri->segment(3) == 'data2') {
			$ip = 'localhost'; //'192.168.6.20';
		} elseif($this->uri->segment(3) == 'data3') {
			$ip = 'localhost'; //'192.168.7.20';
		} else {
			$ip = 'localhost'; //'192.168.6.21';
		}
		*/
		$this->db->where('device_alias', $this->uri->segment(3));
		$q = $this->db->get('device');
		if($q->num_rows() > 0) {
			foreach($q->result() as $d) {
				$ip = $d->device_host;
				$port = $d->device_port;
			}
		} else {
			$ip = '';
			$port = '';
		}
		
		$data['ip']	= $ip;
		$data['port']	= $port;
		$this->load->view('table_data', $data);
	}
	
	//===== APPLETS =======//
	
	public function applets()
	{
		if($this->uri->segment(3)) {
			$this->db->where('layout_alias', $this->uri->segment(3));
			$q = $this->db->get('layout');
			if($q->num_rows() > 0) {
				foreach($q->result() as $d) {
					$layout_name	= $d->layout_name;
					$layout_image	= $d->layout_image;
					$layout_id		= $d->layout_id;
				}
				$data['layout_name']	= $layout_name;
				$data['layout_image']	= $layout_image;
				$data['layout_id']		= $layout_id;
				$data['layout']			= 'applets';
				$this->load->view('index', $data);
			} else {
				echo 'No Data';
			}		
		} else {
			echo 'No Data';
		}
		
	}
	
	public function applet_large()
	{
		$data['layout']	= 'applet_large';
		$this->load->view('index', $data);
	}
	
	//===== LOGS =====//
	
	public function logs()
	{
		if($this->input->post('submit') == 'Export') {
		$this->load->view('export_logs');		
		} else {
		$data['layout']	= 'log_view'; //'logs';
		$this->load->view('index', $data);
		}
	}
	
	public function detail_logs()
	{
		if($this->uri->segment(3) && $this->uri->segment(4)) {
			ini_set("memory_limit",-1);
			$data['layout']	= 'detail_logs';
			$this->load->view('index', $data);
		} else {
			echo 'No Data';
		}
	}
	
	
	public function data_logs_sample()
	{
		$devices = $this->db->get('device');
		if($devices->num_rows() > 0) {
		foreach($devices->result() as $device) {
			
			$device_id			= $device->device_id;
			$device_host		= $device->device_host;
			$device_port		= $device->device_port;
					
			$tablesetting =  geturlhtml('http://'.$device_host.':'.$device_port.'/cgi-bin/data.cgi?cmd=main_log&file=logs');
			if($tablesetting != false) {
			$setting = explode("\n",$tablesetting);

			for($i = 0;$i<count($setting); $i++) {
				$set = explode("	",$setting[$i]);
				
				$main_log_index 		= $set[0];
				$main_log_group 		= $set[1];
				$main_log_name			= $set[2];
				$main_log_created		= $set[3];
				$main_log_ended			= $set[4];
				
				
				// Jika data main log tidak tersedia
				
				$this->db->where('main_log_index', $main_log_index);
				$this->db->where('main_log_group', $main_log_group);
				$this->db->where('main_log_name', $main_log_name);
				$main_logs = $this->db->get('main_log');
				if($main_logs->num_rows() == 0) { 
					$insert_main_log = array(
						'device_id'				=> $device_id,
						'main_log_index'		=> $main_log_index,
						'main_log_group'		=> $main_log_group,
						'main_log_name'			=> $main_log_name,
						'main_log_created'	=> $main_log_created,
						'main_log_ended'	=> $main_log_ended,
						'main_created'	=> date('Y-m-d', strtotime($main_log_created)),
						'main_end'	=> ($main_log_ended != 'NULL'?$main_log_ended:'')
					);
					// insert to database "main log"
					$this->db->insert('main_log', $insert_main_log);					
				}
			}
			}
		
		} 
		} 
		
		// Main LOG
		
		$this->db->from('main_log');
		$this->db->join('device', 'device.device_id = main_log.device_id', 'left');
		$main_logs = $this->db->get();
		if($main_logs->num_rows() > 0) { // Jika Data Main Log Tersedia
		foreach($main_logs->result() as $mainlog) {
			$device_host = $mainlog->device_host;
			$device_port = $mainlog->device_port;
			$main_log_name = $mainlog->main_log_name;
		
			$tablelog =  geturlhtml('http://'.$device_host.':'.$device_port.'/cgi-bin/data.cgi?cmd=log&log_name='.$main_log_name.'&file=log_files');
			if($tablelog != false) {
			$logs = explode("\n",$tablelog);
			
			for($li = 0;$li<count($logs); $li++) {
				$log = explode("	",$logs[$li]);
				
				$log_file_number 	= $log[0];
				$log_date_created	= $log[1];
				$log_date_end		= $log[2];
				$log_created		= date('Y-m-d', strtotime($log[1]));
				$log_end			= $log[2] != 'NULL'?date('Y-m-d', strtotime($log[2])):'';
											
				// Jika Data Log Tidak tersedia
	
				$this->db->where('log_file_number', $log_file_number);
				$this->db->where('main_log_name', $main_log_name);
				$thislogs = $this->db->get('log');
				
				if($thislogs->num_rows() == 0) { 
				
					$insert_log = array(
						'device_id'				=> $device_id,
						'main_log_name'			=> $main_log_name,
						'log_file_number'		=> $log_file_number,
						'log_date_created'		=> $log_date_created,
						'log_date_end'			=> $log_date_end,
						'log_created'			=> $log_created,
						'log_end'				=> $log_end
					);
					
					$this->db->insert('log', $insert_log);
				} 
			}
			}
		}} // MAIN LOG
		
		// LOG
		
		$this->db->from('log');
		$this->db->join('device', 'device.device_id = log.device_id', 'left');
		$this->db->join('main_log', 'main_log.main_log_name = log.main_log_name', 'left');
		$logs = $this->db->get();
		if($logs->num_rows() > 0) { // Jika data log tersedia
		foreach($logs->result() as $log) {
			$device_host = $log->device_host;
			$device_port = $log->device_port;
			$main_log_name = $log->main_log_name;
			$log_file_number = $log->log_file_number;
			$log_date_created	= $log->log_date_created;
			$log_date_end		= $log->log_date_end;
			$log_created		= date('Y-m-d', strtotime($log_date_created));
			$log_end			= $log_date_end != 'NULL'?date('Y-m-d', strtotime($log_date_end)):'';
		
			$this->db->where('main_log_name', $main_log_name);
			$this->db->where('log_file_number', $log_file_number);
			$this->db->select_max('part_datetime');
			$dateparts = $this->db->get('part');
			$datepart = $dateparts->row();
			$datetime = $datepart->part_datetime;
			$decimalsecond = explode('.', $datetime);
			
			$tableparts =  geturlhtml('http://'.$device_host.':'.$device_port.'/cgi-bin/data.cgi?cmd=part&part_nr='.$log_file_number.'&log_name='.$main_log_name.'&file=samples');
			if($tableparts != false) {
			$parts = explode("\n",$tableparts);
			
			$this->db->where('main_log_name', $main_log_name);
			$this->db->where('log_file_number', $log_file_number);
			$thisparts = $this->db->get('part');
			$countpart = ($thisparts->num_rows()+100) > (count($parts))?(count($parts)):($thisparts->num_rows()+100);	
			
			if(count($parts) > $thisparts->num_rows()) {
			for($i = $thisparts->num_rows();$i<$countpart; $i++) {
				$part = explode("	",$parts[$i]);
				
				$part_file = serialize($part);
				
				$part_datetime = date('Y-m-d H:i:s', (strtotime($datetime)+($i*20))).'.'.$decimalsecond[1];
				
				$insert_part = array(
					'device_id'				=> $device_id,
					'main_log_name'			=> $main_log_name,
					'log_file_number'		=> $log_file_number,
					'part_datetime'			=> $part_datetime,
					'part_file'				=> $part_file
				);
				$this->db->insert('part', $insert_part);
			}			
			}			
			}			
		}
		}
	}
	
	public function data_channel()
	{
		$this->db->where('layout_id', $this->uri->segment(3));
		$q = $this->db->get('layout_channel');
		if($q->num_rows() > 0) {	
			$n = 1;
			
			foreach($q->result() as $d) {					
				$tablevalue =  geturlhtml('http://'.$d->layout_channel_host.':'.$d->layout_channel_port.'/cgi-bin/data.cgi?cmd=current');
				if($tablevalue != false) {
				$values = explode("\n",$tablevalue);

				for($i = 0;$i<count($values)-1; $i++) {
					${(md5($d->layout_channel_host))}[] = explode("	",$values[$i]);
				}
				
				$channel[] = number_format(${(md5($d->layout_channel_host))}[$d->channel_index][1],2,'.',',');
				}
			}
			echo json_encode($channel);
		}
	}
	
	public function data_logs()
	{
		$limit = 4000000;
		//ini_set("memory_limit",-1);
		$q = $this->db->get('device');
		if($q->num_rows() > 0) {
		foreach($q->result() as $d) {
			
			$device_id			= $d->device_id;
			$device_host		= $d->device_host;
			$device_port		= $d->device_port;
		
			
			//$device_id			= 1;
			//$device_host		= 'localhost';
			//$device_port		= '5555';
			$tablesetting =  geturlhtml('http://'.$device_host.':'.$device_port.'/cgi-bin/data.cgi?cmd=main_log&file=logs');
			if($tablesetting != false) {
			$setting = explode("\n",$tablesetting);
			//echo '<pre>'; print_r($setting); echo '</pre>';
			for($i = 0;$i<count($setting); $i++) {
				$set = explode("	",$setting[$i]);
				
				$main_log_index 		= $set[0];
				$main_log_group 		= $set[1];
				$main_log_name			= $set[2];
				$main_log_created		= $set[3];
				$main_log_ended			= $set[4];
				
				
				// Check where main log not exist
				
				$this->db->where('main_log_index', $main_log_index);
				$this->db->where('main_log_group', $main_log_group);
				$this->db->where('main_log_name', $main_log_name);
				$main_logs = $this->db->get('main_log');
				if($main_logs->num_rows() > 0) { // Jika Data Main Log Tersedia
				
					$tablelog =  geturlhtml('http://'.$device_host.':'.$device_port.'/cgi-bin/data.cgi?cmd=log&log_name='.$main_log_name.'&file=log_files');
					$logs = explode("\n",$tablelog);
					
					for($li = 0;$li<count($logs); $li++) {
						$log = explode("	",$logs[$li]);
						
						$log_file_number 	= $log[0];
						$log_date_created	= $log[1];
						$log_date_end		= $log[2];
						$log_created		= date('Y-m-d', strtotime($log[1]));
						$log_end			= $log[2] != 'NULL'?date('Y-m-d', strtotime($log[2])):'';
													
						// Check where log not exist
			
						$this->db->where('log_file_number', $log_file_number);
						$this->db->where('main_log_name', $main_log_name);
						$thislogs = $this->db->get('log');
						
						if($thislogs->num_rows() == 0) { // Jika Data Log Tidak tersedia
						
							$insert_log = array(
								'device_id'				=> $device_id,
								'main_log_name'			=> $main_log_name,
								'log_file_number'		=> $log_file_number,
								'log_date_created'		=> $log_date_created,
								'log_date_end'			=> $log_date_end,
								'log_created'			=> $log_created,
								'log_end'				=> $log_end
							);
							
							$this->db->insert('log', $insert_log);
							
							// get "sample" from "log" number of data file, from "main log" name
														
							$datetime = $log_date_created;
							$decimalsecond = explode('.', $datetime);
							
							$tableparts =  geturlhtml('http://'.$device_host.':'.$device_port.'/cgi-bin/data.cgi?cmd=part&part_nr='.$log_file_number.'&log_name='.$main_log_name.'&file=samples');
							$parts = explode("\n",$tableparts);
							//set_time_limit(0);
							//ini_set('memory_limit', '-1');
							for($si = 0;$si<count($parts); $si++) {
								if($si == $limit) break;
								$part = explode("	",$parts[$si]);
								
								$part_file = serialize($part);
								
								$part_datetime = date('Y-m-d H:i:s', (strtotime($datetime)+($si*20))).'.'.$decimalsecond[1];
								
								$insert_part = array(
									'device_id'				=> $device_id,
									'main_log_name'			=> $main_log_name,
									'log_file_number'		=> $log_file_number,
									'part_datetime'			=> $part_datetime,
									'part_file'				=> $part_file
								);
								$this->db->insert('part', $insert_part);
							}				
							
						} else { // Jika data log tersedia
							foreach($thislogs->result() as $thislog) {
							if($thislog->log_date_end != $log_date_end) {
								$this->db->where('log_id', $thislog->log_id);
								$this->db->set('log_date_end', $log_date_end);
								$this->db->set('log_end', $log_end);
								$this->db->update('log');
							}
							
							$x = $thislog->log_id . $thislog->device_id . $thislog->main_log_name . $thislog->log_file_number;
							
							$this->db->where('main_log_name', $main_log_name);
							$this->db->where('log_file_number', $log_file_number);
							$dateparts = $this->db->get('part');
							if($dateparts->num_rows() > 0) {
							$this->db->where('main_log_name', $main_log_name);
							$this->db->where('log_file_number', $log_file_number);
							$this->db->select_max('part_datetime');
							$dateparts = $this->db->get('part');
							$datepart = $dateparts->row();
							
							$datetime = $datepart->part_datetime;
							} else {
							$datetime = $thislog->log_date_created;
							}
							
							$decimalsecond = explode('.', $datetime);
							
							$tableparts =  geturlhtml('http://'.$device_host.':'.$device_port.'/cgi-bin/data.cgi?cmd=part&part_nr='.$log_file_number.'&log_name='.$main_log_name.'&file=samples');
							$parts = explode("\n",$tableparts);
							//set_time_limit(0);
							//ini_set('memory_limit', '-1');
							
							$this->db->where('main_log_name', $main_log_name);
							$this->db->where('log_file_number', $log_file_number);
							$thisparts = $this->db->get('part');
							$countpart = ($thisparts->num_rows()+100) > (count($parts))?(count($parts)):($thisparts->num_rows()+100);	
						
							$datetime = strtotime($datetime);
							$ti = 1;
							for($i = $thisparts->num_rows();$i<$countpart; $i++) {
								//if($si == 10000) break;
								$part = explode("	",$parts[$i]);
								
								$part_file = serialize($part);
								$part_datetime = date('Y-m-d H:i:s', ($datetime+($ti*20))).'.'.$decimalsecond[1];
								
								$insert_part = array(
									'device_id'				=> $device_id,
									'main_log_name'			=> $main_log_name,
									'log_file_number'		=> $log_file_number,
									'part_datetime'			=> $part_datetime,
									'part_file'				=> $part_file
								);
								$this->db->insert('part', $insert_part);
							$ti++;}		
							}
						}
					}
				} else { // Jika data main log tidak tersedia
				
					// insert to database "main log"
					
					$insert_main_log = array(
						'device_id'				=> $device_id,
						'main_log_index'		=> $main_log_index,
						'main_log_group'		=> $main_log_group,
						'main_log_name'			=> $main_log_name,
						'main_log_created'	=> $main_log_created,
						'main_log_ended'	=> $main_log_ended,
						'main_created'	=> date('Y-m-d', strtotime($main_log_created)),
						'main_end'	=> ($main_log_ended != 'NULL'?$main_log_ended:'')
					);
					
					$this->db->insert('main_log', $insert_main_log);
					print_r($insert_main_log);
					// get "log" from "main log" name
					
					$tablelog =  geturlhtml('http://'.$device_host.':'.$device_port.'/cgi-bin/data.cgi?cmd=log&log_name='.$main_log_name.'&file=log_files');
					$logs = explode("\n",$tablelog);
					
					for($li = 0;$li<count($logs); $li++) {
						$log = explode("	",$logs[$li]);
						
						$log_file_number 	= $log[0];
						$log_date_created	= $log[1];
						$log_date_end		= $log[2];
						$log_created		= date('Y-m-d', strtotime($log[1]));
						$log_end			= $log[2] != 'NULL'?date('Y-m-d', strtotime($log[2])):'';
						
						$insert_log = array(
							'device_id'				=> $device_id,
							'main_log_name'			=> $main_log_name,
							'log_file_number'		=> $log_file_number,
							'log_date_created'		=> $log_date_created,
							'log_date_end'			=> $log_date_end,
							'log_created'			=> $log_created,
							'log_end'				=> $log_end
						);
						
						$this->db->insert('log', $insert_log);
						print_r($insert_log);
						// get "sample" from "log" number of data file, from "main log" name
																		
						$datetime = $log_date_created;
						$decimalsecond = explode('.', $datetime);
						
						$tableparts =  geturlhtml('http://'.$device_host.':'.$device_port.'/cgi-bin/data.cgi?cmd=part&part_nr='.$log_file_number.'&log_name='.$main_log_name.'&file=samples');
						$parts = explode("\n",$tableparts);
						//set_time_limit(0);
						//ini_set('memory_limit', '-1');
						for($si = 0;$si<count($parts); $si++) {
							if($si == $limit) break;
							$part = explode("	",$parts[$si]);
							
							$part_file = serialize($part);
							
							$part_datetime = date('Y-m-d H:i:s', (strtotime($datetime)+($si*20))).'.'.$decimalsecond[1];
							
							$insert_part = array(
								'device_id'				=> $device_id,
								'main_log_name'			=> $main_log_name,
								'log_file_number'		=> $log_file_number,
								'part_datetime'			=> $part_datetime,
								'part_file'				=> $part_file
							);
							$this->db->insert('part', $insert_part);
							
						}				
						
					}
					
					// Script sebelumnya
					/*
					$log = explode("	",$logs[0]);
					$datetime = $log[1];
					$decimalsecond = explode('.', $datetime);
					
					$tableparts =  geturlhtml('http://'.$device_host.':'.$device_port.'/cgi-bin/data.cgi?cmd=part&part_nr=0&log_name='.$main_log_name.'&file=samples');
					$parts = explode("\n",$tableparts);
					set_time_limit(0);
					for($si = 0;$si<count($parts); $si++) {
						if($si == $limit) break;
						$part = explode("	",$parts[$si]);
						
						$part_file = serialize($part);
						
						$part_datetime = date('Y-m-d H:i:s', strtotime($datetime)-$si).'.'.$decimalsecond[1];
						
						$insert_part = array(
							'device_id'				=> $device_id,
							'main_log_name'			=> $main_log_name,
							'part_datetime'			=> $part_datetime,
							'part_file'				=> $part_file
						);
						
						$this->db->insert('part', $insert_part);
						
					}		
					*/
				}
			}
			}
		
		} // Foreach Device
		} // If Device Rows > 0
		
		//redirect(base_url('apps/logs'));

	}
	
	//===== EMAIL =====//
	
	public function email_log()
	{
		$data['layout']	= 'email_log';
		$this->load->view('index', $data);
	}
	
	public function email_send()
	{
		require 'phpmailer/class.phpmailer.php';
		
		$q = $this->db->get('device');
		if($q->num_rows() > 0) { // Apabila data device tersedia
		foreach($q->result() as $d) { // Lakukan looping
			
			$device_id			= $d->device_id;
			$ip					= $d->device_host;
			$port				= $d->device_port;
		
		//$ip = 'localhost';
		//$port = '5555';
		
		$tablevalue =  geturlhtml('http://'.$ip.':'.$port.'/cgi-bin/data.cgi?cmd=current');
		if($tablevalue != false) {
		$values = 'values'.$device_id;
		${$values} = explode("\n",$tablevalue);
		$val = 'val'.$device_id;
		for($i = 0;$i<count(${$values})-1; $i++) {
			${$val}[] = explode("	",${$values}[$i]);
		}

		for($i=0;$i<count(${$values})-1;$i++) { // Ambil nilai saat ini, kemudian di looping
			if(${$val}[$i][1] != 'nan') { // Apabila channel enable (tidak disable)			
				
				$channel_number = ${$val}[$i][0];
				
				$group_id = 'group_id'.$device_id;
				$status = 'status'.$device_id;
				$number = 'number'.$device_id;
				
				$this->db->where('group_channel_host', $ip);
				$this->db->where('group_channel_port', $port);
				$this->db->where('channel_number', $channel_number);
				$group_channels = $this->db->get('group_channel');
				if($group_channels->num_rows() > 0) { // Ambil Data Group Channel Jika Sesuai Kondisi
					foreach($group_channels->result() as $group_channel) { // Looping Data Group Channel
						${$group_id}[] = $group_channel->group_id; // Nomor Group
						${$status}[] = ${$val}[$i][1]; // Nilai Channel
						${$number}[] = ${$val}[$i][0]; // Nomor Channel
					}
				}
			}
		}
		
		$channel_value = 'channel_value'.$device_id;
		$cnumber		= 'cnumber'.$device_id;
		$bool = 'bool'.$device_id;
		
		$this->db->where('group_ip', $ip);
		$this->db->where('group_port', $port);
		$groups = $this->db->get('group');
		if($groups->num_rows() > 0) { // Ambil Data Group Jika Sesuai Kondisi
			foreach($groups->result() as $group) { // Looping Data Group
			
				for($i=0;$i<count(${$group_id});$i++) {
					if(${$group_id}[$i] == $group->group_id) {
						if(${$status}[$i] < $group->group_low_limit) {
						${$channel_value}[] = ${$status}[$i] . '(LOW)'; // Nilai dari channel group ini
						} elseif(${$status}[$i] > $group->group_high_limit) {
						${$channel_value}[] = ${$status}[$i] . '(HIGH)'; // Nilai dari channel group ini
						} else {
						${$channel_value}[] = ${$status}[$i] . '(NORMAL)';
						}
						
						${$cnumber}[] = ${$number}[$i]; // Nomor channel group ini
						
						if(${$status}[$i] < $group->group_low_limit || ${$status}[$i] > $group->group_high_limit) {
							${$bool}[] = 1;
						} else {
							${$bool}[] = 0;
						}
					}
				}
				
				// Apabila Nilai channel yang berada pada group ini, kurang atau lebih dari batas.
				
				if(in_array(1,${$bool})) {
				
					// KIRIM EMAIL
					
					$list = $this->db->get('email');
		
					$message = 'Report MPDI from IP:'.$ip."\n\n";
					$message .= 'Group:'.$group->group_name."\n\n";
					for($i=0;$i<count(${$cnumber});$i++) {
					$message .= 'Channel '. (${$cnumber}[$i]+1) . ': ' . ${$channel_value}[$i]."\n\n"; // Channel Info
					}
					
					$message .= "\n\n By PT JAS.";
					
					date_default_timezone_set('Etc/UTC');

					//Create a new PHPMailer instance
					$mail = new PHPMailer();
					$mail->Host = "mail.ptjas.co.id"; // GMail
					$mail->Port = 25;
					$mail->IsSMTP(); // use SMTP
					$mail->SMTPAuth = false; // turn on SMTP authentication
					$mail->From = $mail->Username;

					// ---------- adjust these lines ---------------------------------------
					foreach ($list->result() as $email)
					{			
					
					$mail->AddAddress($email->email_address); // recipients email
					$mail->FromName = "PT JAS"; // readable name

					$mail->Subject = "Report MPDI";
					$mail->Body    = $message; 
					//-----------------------------------------------------------------------

					if($mail->Send()) {	
						$mail->ClearAddresses();  
						foreach ($list->result() as $email) {							
						$date = date('Y-m-d H:i:s');
						$insert = array(
							'email_log_date'		=> $date,
							'email_name'			=> $email->email_name,
							'email_address'			=> $email->email_address,
							'email_log_subject'		=> 'Report MPDI',
							'email_log_message'		=> $message
						);
						
						$this->db->insert('email_log', $insert);
						}
					} 
					}
					
				}
			}
		}

		} // Foreach Device
		} 
		} // If Device Rows > 0
		
		redirect(base_url('apps/email_log'));
	}
	
	// ========== Email List =============//
	
	public function email_list()
	{
		$data['layout']	= 'email_list';
		$this->load->view('index', $data);
	}
	
	
	
	public function add_email()
	{
		$this->load->library('form_validation');
		
		$this->form_validation->set_rules('email_name', 'Email Name', 'trim|required');
		$this->form_validation->set_rules('email_address', 'Email Address', 'trim|valid_email|required');
		
		if ($this->form_validation->run() == FALSE)
		{
			$data['layout']	= 'add_email';
			$this->load->view('index', $data);
		} else {			
			$insert = array(
				'email_name' 	=> 	$this->input->post('email_name'),
				'email_address' 	=> 	$this->input->post('email_address')
			);
			
			$this->db->insert('email', $insert);
			redirect(base_url('apps/email_list'));
		}
	}
	
	public function edit_email()
	{
		if($this->input->post('id')) {
			$this->load->library('form_validation');
			
			$this->form_validation->set_rules('email_name', 'Email Name', 'trim|required');
			$this->form_validation->set_rules('email_address', 'Email Address', 'trim|valid_email|required');
			
			if ($this->form_validation->run() == FALSE)
			{
				$data['layout']	= 'edit_email';
				$this->load->view('index', $data);
			} else {			
				$update = array(
					'email_name' 	=> 	$this->input->post('email_name'),
					'email_address' 	=> 	$this->input->post('email_address')
				);
				
				$this->db->where('email_id', $this->input->post('id'));
				$this->db->update('email', $update);
				redirect(base_url('apps/email_list'));
			}
		} else {
			redirect(base_url('apps/email_list'));
		}
	}
	
	public function delete_email()
	{
		if($this->input->post('id')) {
			$ids = $this->input->post('id');
			foreach($ids as $id) {
				$this->db->where('email_id', $id);
				$this->db->delete('email');
			}
			redirect(base_url('apps/email_list'));
		} else {
			redirect(base_url('apps/email_list'));
		}
	}
	
	//===== SETTINGS ======//
	
	public function settings()
	{
		$this->load->library('form_validation');
		
		$this->form_validation->set_rules('time_table_cm_i', 'Table Minutes', '');
		$this->form_validation->set_rules('time_table_cm_s', 'Table Second', '');
		
		if ($this->form_validation->run() == FALSE)
		{
			$data['layout']	= 'settings';
			$this->load->view('index', $data);
		} else {
			$measurement = array('i'=>$this->input->post('time_table_cm_i'), 's'=>$this->input->post('time_table_cm_s'));
			$measurement = serialize($measurement);
			$update = array(
				'setting_interval_measurement' 	=> 	$measurement
			);
			
			$this->db->where('setting_id', 1);
			$this->db->update('setting', $update);
			redirect(base_url('apps/settings'));
		}
	}
	
	// ========== Device =============//
	
	public function device()
	{
		$data['layout']	= 'device';
		$this->load->view('index', $data);
	}
	
	//===== LAYOUT =====//
	
	public function layout()
	{
		$data['layout']	= 'layout';
		$this->load->view('index', $data);
	}
	
	public function channel()
	{
		if($this->uri->segment(3)) {
			$data['layout']	= 'channel';
			$this->load->view('index', $data);
		} else {
			echo 'No Data';
		}
	}
	
	//===== GROUP =====//
	
	public function group()
	{
		$data['layout']	= 'group';
		$this->load->view('index', $data);
	}
	
	public function edit_group()
	{
		if($this->input->post('id')) {
			$this->load->library('form_validation');
			
			$this->form_validation->set_rules('group_low_limit', 'Low Limit', 'trim|required');
			$this->form_validation->set_rules('group_high_limit', 'High Limit', 'trim|required');
			
			if ($this->form_validation->run() == FALSE)
			{
				$data['layout']	= 'edit_group';
				$this->load->view('index', $data);
			} else {			
				$update = array(
					'group_low_limit' 	=> 	$this->input->post('group_low_limit'),
					'group_high_limit' 	=> 	$this->input->post('group_high_limit')
				);
				
				$this->db->where('group_id', $this->input->post('id'));
				$this->db->update('group', $update);
				redirect(base_url('apps/group'));
			}
		} else {
			redirect(base_url('apps/group'));
		}
	}
	
	public function group_channel()
	{
		if($this->uri->segment(3)) {
			$data['layout']	= 'group_channel';
			$this->load->view('index', $data);
		} else {
			echo 'No Data';
		}
	}
	
	//======= LOGIN ======//
		
	public function login()
	{
		if($this->session->userdata('user_login') == true) {
			redirect(base_url('apps/applets/overview'));
		} else {
			$this->load->library('form_validation');
			
			$this->form_validation->set_rules('username', 'Username', 'required|callback_user_exist');
			$this->form_validation->set_rules('password', 'Password', 'required|callback_password_match');
			
			if ($this->form_validation->run() == FALSE)
			{
				$this->load->view('login');
			} else {
				$this->db->where('user_username', $this->input->post('username'));
				$this->db->where('user_password', md5($this->input->post('password')));
				$q = $this->db->get_where('user');
				$d = $q->row();
				$userdata = array(
					'user_login'			=> true,
					'user_id'				=> $d->user_id,
					'user_name'				=> $d->user_name,
					'user_role'				=> $d->user_role
				);
				
				$this->session->set_userdata($userdata);
				redirect(base_url('apps/applets/overview'));
			}
		}
	}
	
	function user_exist()
	{
		$this->db->where('user_username', $this->input->post('username'));
		$q = $this->db->get('user');
		if($q->num_rows() > 0) {
			return true;
		} else {
			$this->form_validation->set_message('user_exist', 'Your username does not exist');
			return false;			
		}
	}
	
	function password_match()
	{
		$this->db->where('user_username', $this->input->post('username'));
		$this->db->where('user_password', md5($this->input->post('password')));
		$q = $this->db->get_where('user');
		if($q->num_rows() > 0) {
			return true;
		} else {
			$this->form_validation->set_message('password_match', 'Password invalid');
			return false;			
		}
	}
	
	//======= PROFIL ========//
	public function user()
	{
		$data['layout']	= 'user_list';
		$this->load->view('index', $data);
	}	
	
	public function add_user()
	{
		$this->load->library('form_validation');
		
		$this->form_validation->set_rules('user_name', 'Name', 'trim|required');
		$this->form_validation->set_rules('user_username', 'Username', 'trim|required');
		$this->form_validation->set_rules('user_password', 'Password', 'trim|required');
		$this->form_validation->set_rules('user_role', 'User Group', 'required');
		
		if ($this->form_validation->run() == FALSE)
		{
			$data['layout']	= 'add_user';
			$this->load->view('index', $data);
		} else {			
			$insert = array(
				'user_name' 		=> 	$this->input->post('user_name'),
				'user_username' 	=> 	$this->input->post('user_username'),
				'user_password' 	=> 	md5($this->input->post('user_password')),
				'user_role' 		=> 	$this->input->post('user_role')
			);
			
			$this->db->insert('user', $insert);
			redirect(base_url('apps/user'));
		}
	}
	
	public function edit_user()
	{
		if($this->input->post('id')) {
			$this->load->library('form_validation');
			
			$this->form_validation->set_rules('user_name', 'Name', 'trim|required');
			$this->form_validation->set_rules('user_username', 'Username', 'trim|required');
			$this->form_validation->set_rules('user_password', 'Password', 'trim');
			$this->form_validation->set_rules('user_role', 'User Group', 'required');
			
			if ($this->form_validation->run() == FALSE)
			{
				$data['layout']	= 'edit_user';
				$this->load->view('index', $data);
			} else {			
				$update = array(
					'user_name' 	=> 	$this->input->post('user_name'),					
					'user_username' 	=> 	$this->input->post('user_username'),					
					'user_role' 		=> 	$this->input->post('user_role')
				);
				if($this->input->post('user_password') != '') {
				$update['user_password'] = md5($this->input->post('user_password'));
				}
				
				$this->db->where('user_id', $this->input->post('id'));
				$this->db->update('user', $update);
				redirect(base_url('apps/user'));
			}
		} else {
			redirect(base_url('apps/user'));
		}
	}
	
	public function delete_user()
	{
		if($this->input->post('id') && $this->input->post('id') != 1) {
			$ids = $this->input->post('id');
			foreach($ids as $id) {
				$this->db->where('user_id', $id);
				$this->db->delete('user');
			}
			redirect(base_url('apps/user'));
		} else {
			redirect(base_url('apps/user'));
		}
	}
	
	function edit_profil()
	{
		$this->load->library('form_validation');
			
		$this->form_validation->set_rules('user_name', 'Name', 'required');
		$this->form_validation->set_rules('user_password', 'Password', '');
		
		if ($this->form_validation->run() == FALSE)
		{
			$data['content']	= 'edit_profil';
			$this->load->view('index', $data);
		} else {
			$this->db->where('user_id', $this->session->userdata('user_id'));
			$this->db->set('user_name', $this->input->post('user_name'));
			if($this->input->post('user_password')) {
			$this->db->set('user_password', md5($this->input->post('user_password')));
			}
			$this->db->update('user');
			redirect(base_url());
		}
	}
	
	//======= LOGOUT ========//
	
	public function logout()
	{
		$this->session->sess_destroy();
		redirect(base_url());
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */