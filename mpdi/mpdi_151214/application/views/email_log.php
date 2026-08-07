<div class="subheader-wrapper">
	<span class="nav-header">Email Log</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		<?php if($this->session->userdata('user_role') == 1) {?>
		<a class="btn btn-mini btn-primary" href="<?php echo base_url('apps/email_send'); ?>"> &nbsp;&nbsp;&nbsp;Send Email Alert&nbsp;&nbsp;&nbsp; </a>
		<?php } ?>
	</div>
</div>
<div class="tabledevice tablemaster">
	<div class="tablescroll">
		<?php
		$q = $this->db->get('email_log');
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="200">Email Name</th><th>Email Address</th><th>Subject</th><th>Message</th></tr></thead>
		<?php foreach($q->result() as $d) { ?>
		<tr>
		<td><?php echo $d->email_name; ?></td>
		<td><?php echo $d->email_address; ?></td>		
		<td><?php echo $d->email_log_subject; ?></td>		
		<td><?php echo $d->email_log_message; ?></td>		
		</tr>
		<?php } ?>
		</table>
		</div>
		<?php } ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>