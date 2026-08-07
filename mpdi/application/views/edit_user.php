<form action="" name="edituser" method="post" id="formedituser">
<div class="subheader-wrapper">
	<span class="nav-header">Edit User</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		<a class="btn btn-mini btn-primary" onclick="$('#formedituser').submit();"> &nbsp;&nbsp;&nbsp;Save&nbsp;&nbsp;&nbsp; </a>
	</div>
</div>
<div class="tablemaster">
	<div class="container-fluid">
	<div class="row-fluid">
		<div class="span12"><br>
		<?php
		$id = $this->input->post('id');
		$this->db->where('user_id', $id[0]);
		$q = $this->db->get('user');
		$d = $q->row();
		?>
		<input type="hidden" name="id" value="<?php echo $id[0]; ?>">
		<table>
		<tr><td><div class="nav-header">Name</div></td><td><input type="text" name="user_name" value="<?php echo $d->user_name; ?>" class="input" /></td></tr>
		<tr><td><div class="nav-header">Username</div></td><td><input type="text" name="user_username" value="<?php echo $d->user_username; ?>" class="input" /></td></tr>
		<tr><td><div class="nav-header">Password</div></td><td><input type="password" name="user_password" value="" class="input" /></td></tr>
		<tr><td><div class="nav-header">Group/Role</div></td><td><input type="radio" name="user_role" value="1" <?php echo $d->user_role == 1?'checked':''; ?> /> Admin <input type="radio" name="user_role" value="0" <?php echo $d->user_role == 0?'checked':''; ?> /> Client </td></tr>
		</table>
		</div>
	</div>
	</div>
</div>
</form>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>