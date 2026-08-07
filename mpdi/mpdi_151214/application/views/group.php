<form action="<?php echo base_url('apps/edit_group'); ?>" name="addemail" method="post" id="formemail">
<div class="subheader-wrapper">
	<span class="nav-header">GROUP</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
	<a class="btn btn-mini" href="javascript:;" onclick="$('#formemail').submit();"> &nbsp;&nbsp;&nbsp;Edit Group&nbsp;&nbsp;&nbsp; </a>
	</div>
</div>
<div class="tabledevice tablemaster">
	<div class="tablescroll">
		<?php
		$q = $this->db->get('group');
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="10">#</th><th width="200">Group Name</th><th>Low Limit</th><th>Hi Limit</th><th>Action</th></tr></thead>
		<?php foreach($q->result() as $d) { ?>
		<tr>
		<td><input type="checkbox" name="id[]" value="<?php echo $d->group_id; ?>" /></td>
		<td><?php echo $d->group_name; ?></td>	
		<td><?php echo $d->group_low_limit; ?></td>	
		<td><?php echo $d->group_high_limit; ?></td>	
		<td><a href="<?php echo base_url('apps/group_channel/'.$d->group_id); ?>">Channel</a></td>	
		</tr>
		<?php } ?>
		</table>
		</div>
		<?php } ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>
</form>