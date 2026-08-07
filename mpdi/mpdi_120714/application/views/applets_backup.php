<div class="subheader-wrapper">
	<span class="nav-header"><?php echo $layout_name; ?></span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		
	</div>
</div>
<div class="tablemaster">	
	<div id="page_content" style="position: relative;">
		<img src="<?php echo base_url(); ?>asset/images/<?php echo $layout_image; ?>" />
		<?php
		$this->db->where('layout_id', $layout_id);
		$q = $this->db->get('layout_channel');
		if($q->num_rows() > 0) {	
		foreach($q->result() as $d) {
		?>		
		<div style="position: absolute; left: <?php echo $d->layout_channel_left; ?>px; top: <?php echo $d->layout_channel_top; ?>px;">
			<applet class="gauge" alt="Install or enable Java to use jMultiCon Channel gauge applet" archive="http://<?php echo $d->layout_channel_host; ?>:<?php echo $d->layout_channel_port; ?>/channels/jmulticon.jar" code="jmulticon.gauge.McGaugeApplet.class" width="<?php echo $d->layout_channel_width; ?>" height="<?php echo $d->layout_channel_height; ?>" id="ch<?php echo $d->layout_channel_id; ?>">
				<param name="device.address" value="<?php echo $d->layout_channel_host; ?>">
				<param name="port" value="502">
				<param name="channel" value="<?php echo $d->channel_number; ?>">
				<param name="channel.name" value="<?php echo $d->layout_channel_name; ?>">
				<param name="channel.unit" value="">
				<param name="channel.type" value="logchan_float">
				<param name="color" value="<?php echo $d->layout_channel_color; ?>">
				<param name="gauge.type" value="TEXT">
				<param name="range.min" value="0">
				<param name="range.max" value="100">
				<param name="refreshRate" value="100">
				<param name="channel.prec" value="0.0">
			</applet>
		</div>
		<?php }} ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>   