<?php
$this->db->where('layout_channel_id', $this->uri->segment(3));
$q = $this->db->get('layout_channel');
if($q->num_rows() > 0) {	
foreach($q->result() as $d) {
?>	
<div class="subheader-wrapper">
	<span class="nav-header"><?php echo $d->layout_channel_name; ?></span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		<a class="btn btn-primary btn-mini" onClick="history.back();">&nbsp;&nbsp;&nbsp; Back &nbsp;&nbsp;&nbsp;</a>
	</div>
</div>
<div class="tablemaster">	
	<div id="page_content" style="position: relative;">
			
			<applet class="gauge" alt="Install or enable Java to use jMultiCon Channel gauge applet" archive="http://localhost:5555/channels/jmulticon.jar" code="jmulticon.gauge.McGaugeApplet.class" style="position: absolute; left: 10px; top: 10px; right:10px; bottom: 10px;" id="ch<?php echo $d->layout_channel_id; ?>">
				<param name="device.address" value="localhost">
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
</div>
<?php }} ?>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>   
<script>
$(document).ready(function(){
	$('applet').css({'width':$('.tablemaster').width()-20, 'height':$('.tablemaster').height()-20});
});
</script>