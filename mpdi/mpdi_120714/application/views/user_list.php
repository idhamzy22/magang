<form action="<?php echo base_url('apps/edit_user'); ?>" name="edituser" method="post" id="formuser">
<div class="subheader-wrapper">
	<span class="nav-header">User List</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		<a class="btn btn-mini btn-primary" href="<?php echo base_url('apps/add_user'); ?>"> &nbsp;&nbsp;&nbsp;Add User&nbsp;&nbsp;&nbsp; </a>
		<a class="btn btn-mini" href="javascript:;" onclick="$('#formuser').submit();"> &nbsp;&nbsp;&nbsp;Edit User&nbsp;&nbsp;&nbsp; </a>
		<a class="btn btn-mini btn-danger" href="javascript:;" onclick="$('#formuser').attr('action', '<?php echo base_url('apps/delete_user'); ?>');$('#formuser').submit();"> &nbsp;&nbsp;&nbsp;Delete User&nbsp;&nbsp;&nbsp; </a>
	</div>
</div>
<div class="tablemaster">
	<div class="tablescroll">
		<?php
		$q = $this->db->get('user');
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="10">#</th><th width="200">Name</th><th width="200">Username</th><th>User Group</th></tr></thead>
		<?php foreach($q->result() as $d) { ?>
		<tr><td><input type="checkbox" name="id[]" value="<?php echo $d->user_id; ?>" /></td><td><?php echo $d->user_name; ?></td><td><?php echo $d->user_username; ?></td><td><?php echo $d->user_role == 1?'Admin':'Client'; ?></td></tr>
		<?php } ?>
		</table>
		</div>
		<?php } ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>