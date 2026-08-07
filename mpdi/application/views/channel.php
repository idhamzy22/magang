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
		$this->db->where('layout_id', $this->uri->segment(3));
		$q = $this->db->get('layout_channel');
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="200">Channel Name</th><th>Host</th><th>Port</th></tr></thead>
		<?php foreach($q->result() as $d) { 
		$this->db->where('group_channel_host', $d->layout_channel_host);
		$this->db->where('channel_number', $d->channel_index);
		$names = $this->db->get('group_channel');
		$name = $names->row();
		?>
		<tr>
		<td><?php echo $name->group_channel_name; ?></td>
		<td><?php echo $d->layout_channel_host; ?></td>
		<td><?php echo $d->layout_channel_port; ?></td>
		</tr>
		<?php } ?>
		</table>
		</div>
		<?php } ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>