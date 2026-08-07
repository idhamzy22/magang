<form action="<?php echo base_url('apps/edit_email'); ?>" name="addemail" method="post" id="formemail">
<div class="subheader-wrapper">
	<span class="nav-header">Email List</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		<a class="btn btn-mini btn-primary" href="<?php echo base_url('apps/add_email'); ?>"> &nbsp;&nbsp;&nbsp;Add Email&nbsp;&nbsp;&nbsp; </a>
		<a class="btn btn-mini" href="javascript:;" onclick="$('#formemail').submit();"> &nbsp;&nbsp;&nbsp;Edit Email&nbsp;&nbsp;&nbsp; </a>
		<a class="btn btn-mini btn-danger" href="javascript:;" onclick="$('#formemail').attr('action', '<?php echo base_url('apps/delete_email'); ?>');$('#formemail').submit();"> &nbsp;&nbsp;&nbsp;Delete Email&nbsp;&nbsp;&nbsp; </a>
	</div>
</div>
<div class="tablemaster">
	<div class="tablescroll">
		<?php
		$q = $this->db->get('email');
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="10">#</th><th width="200">Email Name</th><th>Email Address</th></tr></thead>
		<?php foreach($q->result() as $d) { ?>
		<tr><td><input type="checkbox" name="id[]" value="<?php echo $d->email_id; ?>" /></td><td><?php echo $d->email_name; ?></td><td><?php echo $d->email_address; ?></td></tr>
		<?php } ?>
		</table>
		</div>
		<?php } ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>