<div class="subheader-wrapper">
	<span class="nav-header">Email Log</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
	
	</div>
</div>
<div class="tabledevice tablemaster">
	<div class="tablescroll">
		<?php
		$q = $this->db->get('device');
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="200">Device Name</th><th>Device Host</th><th>Device Port</th></tr></thead>
		<?php foreach($q->result() as $d) { ?>
		<tr>
		<td><?php echo $d->device_name; ?></td>
		<td><?php echo $d->device_host; ?></td>		
		<td><?php echo $d->device_port; ?></td>	
		</tr>
		<?php } ?>
		</table>
		</div>
		<?php } ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>