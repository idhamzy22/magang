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
		$measurement = unserialize($d->setting_interval_measurement);
		?>
		<table>
		<tr><th>Time Interval</th><th>Minute &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Second</th></tr>
		<tr><td><div class="nav-header" style="padding-left:0;">Table Current Measurement</div></td><td>
		<select class="input-mini" name="time_table_cm_i">
			<?php for($i=0; $i <= 60; $i++) { ?>
			<option value="<?php echo sprintf('%1$02d',$i); ?>" <?php echo $measurement['i'] == sprintf('%1$02d',$i)?'selected':''; ?>><?php echo sprintf('%1$02d',$i); ?></option>
			<?php } ?>
		</select>
		<select class="input-mini" name="time_table_cm_s">
			<?php for($i=0; $i <= 60; $i++) { ?>
			<option value="<?php echo sprintf('%1$02d',$i); ?>" <?php echo $measurement['s'] == sprintf('%1$02d',$i)?'selected':''; ?>><?php echo sprintf('%1$02d',$i); ?></option>
			<?php } ?>
		</select></td></tr>		
		</table>
		</div>
	</div>
	</div>
</div>
</form>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>