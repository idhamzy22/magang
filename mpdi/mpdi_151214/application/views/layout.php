<div class="subheader-wrapper">
	<span class="nav-header">LAYOUT</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
	
	</div>
</div>
<div class="tabledevice tablemaster">
	<div class="tablescroll">
		<?php
		$q = $this->db->get('layout');
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="200">Layout Name</th><th>Action</th></tr></thead>
		<?php foreach($q->result() as $d) { ?>
		<tr>
		<td><?php echo $d->layout_name; ?></td>	
		<td><a href="<?php echo base_url('apps/channel/'.$d->layout_id); ?>">Channel</a></td>	
		</tr>
		<?php } ?>
		</table>
		</div>
		<?php } ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>