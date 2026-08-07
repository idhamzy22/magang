<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Apps extends CI_Controller {

	public function index()
	{
		redirect('apps/applets/overview');
	}
	
	//======= TABLE ======//
	
	// Menu TABLE => MPDI-1,dst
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
	
	// Loading data current measurement
	public function table_data()
	{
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
	
	// Menu APPLET => Overview,MPDI-1,dst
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
	
	//===== LOGS =====//
	
	// Menu LOGS => MPDI-1,dst
	public function logs()
	{
		if($this->input->post('submit') == 'Download Excel') {
		$this->load->view('export_logs');		
		} else {
		$data['layout']	= 'log_view'; //'logs';
		$this->load->view('index', $data);
		}
	}
	
	// =============== Download Log =======================
		
	// Schedule: Get Sample From Device
	public function get_sample()
	{
		$q = $this->db->get('device');
		if($q->num_rows() > 0) {
			
			foreach($q->result() as $d) { // Per device
				// Ambil data suhu saat ini
				$tablevalue =  file_get_contents('http://'.$d->device_host.':'.$d->device_port.'/cgi-bin/data.cgi?cmd=current');
				// Jika koneksi tersedia
				if($tablevalue != false) {
					$values = '';
					$values = explode("\n",$tablevalue); // Pecah nilai per baris
					
					$channel = '';					
					$data_values = '';
					$this->db->where('device_id', $d->device_id);
					$this->db->order_by('group_channel_sort', 'asc');
					$chans = $this->db->get('group_channel');
					if($chans->num_rows() > 0) {
						$channel[] = 'NUM00';
						foreach($chans->result() as $chan) {
						$data_values = explode("	",$values[$chan->channel_number]);							
						$channel[] = number_format($data_values[1],2,'.',',');
						}
						$partfile = implode(';',$channel);
						date_default_timezone_set("Asia/Jakarta");
						$datetime = date('Y-m-d H:i:s');
						echo $datetime . ' ' . $partfile . '<br>';
						
						$insert = array(
							'device_id'		=> $d->device_id,
							'part_datetime'	=> $datetime,
							'part_file'		=> $partfile
						);
						
						$this->db->insert('part',$insert);
					}					
				}
			}			
		}
	}
	
	// ==========================================
	
	public function purging_log()
	{		
		$devs = $this->db->get('device');
		if($devs->num_rows() > 0) {
		foreach($devs->result() as $dev) {
			$this->db->where('device_id',$dev->device_id);
			$this->db->order_by('part_datetime','asc');
			$this->db->group_by('DATE(part_datetime)');
			$this->db->limit(1);
			$q = $this->db->get('part');
			if($q->num_rows() > 0) {
				$d = $q->row();
				$date = date('Y-m-d',strtotime($d->part_datetime));
				date_default_timezone_set("Asia/Jakarta");
				$time = strtotime($date);
				$offset = strtotime(purging_time(), time());
				if($time < $offset) { // Jika tanggal log kurang dari batas waktu yang di tentukan
					$this->db->where('device_id',$dev->device_id);
					$this->db->where('part_datetime LIKE ', '%' . $date . '%');
					$this->db->order_by('part_datetime','asc');
					//$this->db->limit(1);
					$logs = $this->db->get('part');
					
					$cname = 'Date Time;';
					$this->db->where('device_id',$dev->device_id);
					$this->db->order_by('group_channel_sort','asc');
					$channels = $this->db->get('group_channel');
					if($channels->num_rows() > 0) {
						foreach($channels->result() as $chan) {
							$cname .= $chan->group_channel_name.';';
						}
					}	
					$text = $cname;
					
					foreach($logs->result() as $log) {
						$parts = explode(';',$log->part_file);
						$part = str_replace($parts[0].';','',$log->part_file);
						$text .= $log->part_datetime . ';' . $part . "\n";
						// Delete current part/sample log
						$this->db->where('id',$log->id);
						$this->db->delete('part');
					}
					$datename = date('Ymd',strtotime($d->part_datetime));
					$file = 'logfiles/MPDI-'.$dev->device_id.'-'.$datename.'.txt';
					if(file_exists($file)) {
						$content = file_get_contents($file);
						$file = fopen($file, "w") or die("Unable to open file!");
						fwrite($file, $content.$text);
						fclose($file);
					} else {
						$file = fopen($file, "w") or die("Unable to open file!");
						fwrite($file, $text);
						fclose($file);
						
						$insert = array(
							'log_file_date'		=> $date,
							'log_file_device'	=> 'MPDI-'.$dev->device_id,
							'log_file_name'		=> 'MPDI-'.$dev->device_id.'-'.$datename.'.txt'
						);
						
						$this->db->insert('log_file',$insert);
					}
				}
			}
		}		
		}		
	}
	
	public function purging_file()
	{
		$data['layout']	= 'purging_log'; //'logs';
		$this->load->view('index', $data);
	}
	
	// ================ Data Channel ========================
	
	// APPLET: Data tiap channel yang di ambil tiap detik untuk di tampilkan pada grafik. IMPORTANT.
	public function data_channel()
	{
		$this->db->where('layout_id', $this->uri->segment(3));
		$q = $this->db->get('layout_channel');
		if($q->num_rows() > 0) {	
			$n = 1;
			$channel = '';
			foreach($q->result() as $d) {
				// Ambil data suhu saat ini
				$tablevalue =  file_get_contents('http://'.$d->layout_channel_host.':'.$d->layout_channel_port.'/cgi-bin/data.cgi?cmd=current');
				// Jika koneksi tersedia
				if($tablevalue != false) {
					$values = '';
					$values = explode("\n",$tablevalue);

					$data_values = '';
					for($i = 0;$i<count($values)-1; $i++) {
						$data_values[] = explode("	",$values[$i]);
					}
					
					$channel[] = number_format($data_values[$d->channel_index][1],2,'.',',');
				}
			}
			echo json_encode($channel);
		}
	}
	
	//===== EMAIL =====//
	
	// Hasil email yang pernah terkirim
	public function email_log()
	{
		$data['layout']	= 'email_log';
		$this->load->view('index', $data);
	}
	
	
	// Schedule: Send email jika ada data yang kurang atau melebihi batas ketentuan
	public function email_send()
	{
		require 'phpmailer/class.phpmailer.php';
		
		$q = $this->db->get('device');
		if($q->num_rows() > 0) { // Apabila data device tersedia
		foreach($q->result() as $d) {
			$this->db->where('device_id',$d->device_id);
			$this->db->order_by('part_datetime','desc');
			$this->db->limit(1);
			$parts = $this->db->get('part');
			if($parts->num_rows() > 0) { // Apabila data part/sample log tersedia
			foreach($parts->result() as $part) {
				$part_date = date('Y-m-d H:i', strtotime($part->part_datetime));
				$part_file = explode(';',$part->part_file);
				
				$this->db->where('device_id',$d->device_id);
				$groups = $this->db->get('group');
				if($groups->num_rows() > 0) { // Apabila data group tersedia
				foreach($groups->result() as $group) {		
					$low_limit = $group->group_low_limit;
					$high_limit = $group->group_high_limit;
					
					$this->db->where('device_id',$d->device_id);
					$this->db->where('group_id',$group->group_id);
					$gchannels = $this->db->get('group_channel');
					if($gchannels->num_rows() > 0) { // Apabila data group channel tersedia
						$from  = $d->device_name;
						$subject = 'Report ' . $group->group_name;
						$msg = '';
						$msg .= 'Time: '.$part_date."\n\n";
						$status = '';
						foreach($gchannels->result() as $gchannel) {
							if($part_file[$gchannel->group_channel_sort] > $low_limit && $part_file[$gchannel->group_channel_sort] < $high_limit) { // Jika nilai data di dalam batas yang telah di tentukan
								$status[] = 1;
							} else {
								$status[] = 0;
							}
							$msg .= $gchannel->group_channel_name.': '.$part_file[$gchannel->group_channel_sort]."°C\n\n";
						}
						$msg .= "\n\n By PT JAS.";
						if(in_array(0,$status)) {
							echo $msg.'<br>';
							// Get email list
							$this->db->where('device_id',$d->device_id);
							$emails = $this->db->get('email');
							
							date_default_timezone_set('Etc/UTC');

							//Create a new PHPMailer instance
							$mail = new PHPMailer();
							$mail->Host = "mail.ptjas.co.id"; // GMail
							$mail->Port = 25;
							$mail->IsSMTP(); // use SMTP
							$mail->SMTPAuth = false; // turn on SMTP authentication
							$mail->From = $mail->Username;

							// ---------- adjust these lines ---------------------------------------
							if($emails->num_rows() > 0) {
								foreach ($emails->result() as $email)
								{
									$mail->AddAddress($email->email_address); // recipients email
									$mail->FromName = $from; // readable name

									$mail->Subject = $subject;
									$mail->Body    = $msg; 
									//-----------------------------------------------------------------------
									
									if($mail->Send()) {
										$mail->ClearAddresses();  					
										$date = date('Y-m-d H:i:s');
										$insert = array(
											'email_log_date'		=> $date,
											'email_name'			=> $email->email_name,
											'email_address'			=> $email->email_address,
											'email_log_subject'		=> $subject,
											'email_log_message'		=> $msg
										);
										
										$this->db->insert('email_log', $insert);
									} 
								}
							} else {
								echo 'No email list for this device';
							}
						}						
					}
				}
				}
			}
			}
		} // Foreach Device
		} // If Device Rows > 0
		
		redirect(base_url('apps/email_log'));		
	}
	
	// Daftar email yang berhak menerima laporan log tiap device
	public function email_list()
	{
		$data['layout']	= 'email_list';
		$this->load->view('index', $data);
	}
	
	// Proses tambah email	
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
				'email_address' 	=> 	$this->input->post('email_address'),
					'device_id' 	=> 	$this->input->post('device_id')
			);
			
			$this->db->insert('email', $insert);
			redirect(base_url('apps/email_list'));
		}
	}
	
	// Proses edit email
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
					'email_address' 	=> 	$this->input->post('email_address'),
					'device_id' 	=> 	$this->input->post('device_id')
				);
				
				$this->db->where('email_id', $this->input->post('id'));
				$this->db->update('email', $update);
				redirect(base_url('apps/email_list'));
			}
		} else {
			redirect(base_url('apps/email_list'));
		}
	}
	
	// Proses hapus email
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
	
	// Setting umum
	public function settings()
	{
		$this->load->library('form_validation');
		
		$this->form_validation->set_rules('purging_time', 'Purging Time', 'required');
		
		if ($this->form_validation->run() == FALSE)
		{
			$data['layout']	= 'settings';
			$this->load->view('index', $data);
		} else {
			$update = array(
				'setting_purging_time' 	=> 	$this->input->post('purging_time')
			);
			
			$this->db->where('setting_id', 1);
			$this->db->update('setting', $update);
			redirect(base_url('apps/settings'));
		}
	}
	
	// ========== Device =============//
	
	// Melihat daftar device dan alamat IP
	public function device()
	{
		$data['layout']	= 'device';
		$this->load->view('index', $data);
	}
	
	//===== LAYOUT =====//
	
	// Melihat daftar layout untuk view grafik
	public function layout()
	{
		$data['layout']	= 'layout';
		$this->load->view('index', $data);
	}
	
	// Melihat channel dari detail layout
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
	
	// Melihat group
	public function group()
	{
		$data['layout']	= 'group';
		$this->load->view('index', $data);
	}
	
	// Ubah group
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
	
	// Melihat channel dari detail group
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
	
	// Proses login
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
	
	// Cek user tersedia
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
	
	// Cek password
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
	
	// Daftar pengguna
	public function user()
	{
		$data['layout']	= 'user_list';
		$this->load->view('index', $data);
	}	
	
	// Tambah pengguna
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
	
	// Ubah pengguna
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
	
	// Hapus pengguna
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
	
	// Ubah pengguna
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
	
	// Proses logout/keluar
	public function logout()
	{
		$this->session->sess_destroy();
		redirect(base_url());
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */