<div class="subheader-wrapper">
	<span class="nav-header">LOGS</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		<form action="" name="searchform" method="post">
		<?php if($this->session->userdata('user_role') == 1) {?>
		<a class="btn btn-mini btn-primary pull-left" style="margin-right:5px;" href="<?php echo base_url('apps/data_logs'); ?>"> &nbsp;&nbsp;&nbsp;Download Logs&nbsp;&nbsp;&nbsp; </a>
		<?php } ?>
		<?php
		$this->db->group_by(array('main_created'));
		$this->db->order_by('main_created', 'desc');
		$opts = $this->db->get('main_log');
		if($opts->num_rows() > 0) {
		?>
		<select class="select date-range pull-left" name="datestart">
		<?php foreach($opts->result() as $opt) { ?>
		<option value="<?php echo $opt->main_created; ?>" <?php echo $this->input->post('datestart') == $opt->main_created?'selected':''; ?>><?php echo $opt->main_created; ?></option>
		<?php } ?>
		</select>
		<?php } ?>
		
		<?php
		$this->db->group_by(array('main_end'));
		$this->db->order_by('main_end', 'desc');
		$opts = $this->db->get('main_log');
		if($opts->num_rows() > 0) {
		?>
		<select class="select date-range pull-left" name="dateend">
		<?php foreach($opts->result() as $opt) { ?>
		<option value="<?php echo $opt->main_end; ?>" <?php echo $this->input->post('dateend') == $opt->main_end?'selected':''; ?>><?php echo $opt->main_end == ''?date('Y-m-d'):$opt->main_end; ?></option>
		<?php } ?>
		<?php } ?>
		<input class="btn btn-mini btn-primary" type="submit" name="submit" value="Search" />
		<div class="clearfix"></div>
		</form>
	</div>
</div>
<div class="tablemaster">
	<div class="">
		<?php
		$this->db->from('main_log');
		$this->db->join('device', 'device.device_id = main_log.device_id', 'left');
		if($this->input->post('datestart') || $this->input->post('dateend')) {
		
		$this->db->where('main_log.main_created >=' . '\''.$this->input->post('datestart').'\'');
		
		if($this->input->post('dateend') == '') {		
		//$this->db->or_where('main_log.main_end','');
		} else {	
		$this->db->where('main_log.main_end <=' . '\''.$this->input->post('dateend').'\'');	
		$this->db->where('main_log.main_end !=','');
		}
		}
		$this->db->order_by('main_log.main_created', 'desc');
		$q = $this->db->get();
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="200">Device Name</th><th>Main Log Name</th><th>Date Created</th><th>Date Ended</th><th>Action</th></tr></thead>
		<?php foreach($q->result() as $d) { ?>
		<tr>
		<td><?php echo $d->device_name; ?></td>	
		<td><?php echo $d->main_log_name; ?></td>	
		<td><?php echo $d->main_log_created; ?></td>	
		<td><?php echo $d->main_log_ended == 'NULL'?date('Y-m-d H:i:s'):$d->main_log_ended; ?></td>	
		<td><a href="<?php echo base_url('apps/detail_logs/'.$d->device_id . '/'. $d->main_log_name); ?>">Detail</a></td>	
		</tr>
		<?php } ?>
		</table>
		</div>
		<?php } ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>