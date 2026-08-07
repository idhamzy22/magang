<form action="" name="editGroup" method="post" id="formeditGroup">
<div class="subheader-wrapper">
	<span class="nav-header">Edit Group</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		<a class="btn btn-mini btn-primary" onclick="$('#formeditGroup').submit();"> &nbsp;&nbsp;&nbsp;Save&nbsp;&nbsp;&nbsp; </a>
	</div>
</div>
<div class="tablemaster">
	<div class="container-fluid">
	<div class="row-fluid">
		<div class="span12"><br>
		<?php
		$id = $this->input->post('id');
		$this->db->where('group_id', $id[0]);
		$q = $this->db->get('group');
		$d = $q->row();
		?>
		<input type="hidden" name="id" value="<?php echo $id[0]; ?>">
		<table>
		<tr><td><div class="nav-header">Host</div></td><td><?php echo $d->group_ip; ?></td></tr>
		<tr><td><div class="nav-header">Group Low Limit</div></td><td><input type="text" name="group_low_limit" value="<?php echo $d->group_low_limit; ?>" class="input" /></td></tr>
		<tr><td><div class="nav-header">Group High Limit</div></td><td><input type="text" name="group_high_limit" value="<?php echo $d->group_high_limit; ?>" class="input" /></td></tr>
		</table>
		</div>
	</div>
	</div>
</div>
</form>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>