<div class="subheader-wrapper">
	<span class="nav-header">LOGS SAMPLE</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
	<form action="" name="daterangeform" method="post">
	<input type="text" style="width:100px;height: 13px;" class="datepicker pull-left log-start" name="start_datetime" value="<?php echo $this->input->post('start_datetime'); ?>" />
		
	<input type="text" style="width:100px;height: 13px;margin:0 4px;" class="datepicker pull-left log-end" name="end_datetime" value="<?php echo $this->input->post('end_datetime'); ?>" />
	
	<input type="submit" class="btn btn-mini btn-primary pull-left" name="submit" value="Search">
	<div class="clearfix"></div>
	</form>
	
	</div>
</div>
<div class="tablemaster">

<div class="tab-content" style="position :absolute; top: 0px; bottom: 0; left: 0; right: 0;">	
	<div class="tab-pane " id="graphic">	
	<div id="chart" style="width:600px;height: 300px;margin:10px 0 0 50px;"></div>
	<div id="legendContainer" style="position:absolute;right:50px;top:10px;"></div>
	</div>
	<div class="tab-pane active" id="table">	
	<div class="">	
		<?php
		set_time_limit(0);
		ini_set('memory_limit', '-1');
		if($this->input->post('start_datetime') && $this->input->post('end_datetime')) {
		$this->db->where('log_file_date BETWEEN \''.$this->input->post('start_datetime').'\' AND \''.$this->input->post('end_datetime').'\'');
		}
		$q = $this->db->get('log_file');
		if($q->num_rows() > 0) {
		$pf = $q->row();		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="50">No</th>
		<th>Date</th>
		<th>Device</th>
		<th>File Name</th>
		<th>Action</th>
		</tr></thead>
		<tbody>
		<?php
		$no = 1;
		foreach($q->result() as $d) {
		?>
		<tr>
		<td><?php echo $no; ?></td>	
		<td><?php echo $d->log_file_date; ?></td>	
		<td><?php echo $d->log_file_device; ?></td>	
		<td><?php echo $d->log_file_name; ?></td>	
		<td><a href="<?php echo base_url('logfiles/'.$d->log_file_name); ?>" download="<?php echo $d->log_file_name; ?>">Download</a></td>	
		</tr>
		<?php $no++;} ?>
		</tbody>
		</table>
		</div>
		<?php } ?>
	</div>
	</div>
</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>