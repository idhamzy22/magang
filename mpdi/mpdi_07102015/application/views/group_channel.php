<div class="subheader-wrapper">
	<span class="nav-header">CHANNEL</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
	
	</div>
</div>
<div class="tabledevice tablemaster">
	<div class="tablescroll">
		<?php
		$this->db->where('group_id', $this->uri->segment(3));
		$q = $this->db->get('group_channel');
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="200">Channel Name</th><th>Channel Number</th><th>Host</th><th>Port</th></tr></thead>
		<?php foreach($q->result() as $d) { ?>
		<tr>
		<td><?php echo $d->group_channel_name; ?></td>
		<td><?php echo 'Channel ' . ($d->channel_number+1); ?></td>
		<td><?php echo $d->group_channel_host; ?></td>
		<td><?php echo $d->group_channel_port; ?></td>
		</tr>
		<?php } ?>
		</table>
		</div>
		<?php } ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>