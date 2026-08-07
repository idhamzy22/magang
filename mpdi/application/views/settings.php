<form action="" name="setting" method="post" id="formsetting">
<div class="subheader-wrapper">
	<span class="nav-header">Setting</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		<a class="btn btn-mini btn-primary" onclick="$('#formsetting').submit();"> &nbsp;&nbsp;&nbsp;Save&nbsp;&nbsp;&nbsp; </a>
	</div>
</div>
<div class="tablemaster">
	<div class="container-fluid">
	<div class="row-fluid">
		<div class="span12"><br>
		<?php
		$q = $this->db->get('setting');
		$d = $q->row();
		?>
		<table>
		<tr><th>Purging Time (Months)</th></tr>
		<tr><td>
		<select class="input" name="purging_time">
			<option value="-1 month" <?php echo $d->setting_purging_time == '-1 month'?'selected':''; ?>>< 1 month</option>
			<option value="-2 months" <?php echo $d->setting_purging_time == '-2 months'?'selected':''; ?>>< 2 months</option>
			<option value="-3 months" <?php echo $d->setting_purging_time == '-3 months'?'selected':''; ?>>< 3 months</option>
		</select>
		</td></tr>		
		</table>
		</div>
	</div>
	</div>
</div>
</form>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>