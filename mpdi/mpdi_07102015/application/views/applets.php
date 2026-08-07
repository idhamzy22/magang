<div class="subheader-wrapper">
	<span class="nav-header"><?php echo $layout_name; ?></span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		
	</div>
</div>
<div class="tablemaster" style="overflow: auto;">	
	<div id="page_content" style="position: relative;">
		<img src="<?php echo base_url(); ?>asset/images/<?php echo $layout_image; ?>" />
		<?php
		$this->db->where('layout_id', $layout_id);
		$q = $this->db->get('layout_channel');
		if($q->num_rows() > 0) {	
		$n = 1;
		foreach($q->result() as $d) {
		$tablevalue =  geturlhtml('http://'.$d->layout_channel_host.':'.$d->layout_channel_port.'/cgi-bin/data.cgi?cmd=current');
		if($tablevalue != false) {
		?>		
		<div class="applet-wrapper" style="position: absolute; left: <?php echo $d->layout_channel_left; ?>px; top: <?php echo $d->layout_channel_top; ?>px;">
			<?php
			$values = explode("\n",$tablevalue);

			for($i = 0;$i<count($values)-1; $i++) {
				${(md5($d->layout_channel_host))}[] = explode("	",$values[$i]);
			}
			?>
			<div class="applet-channel"><?php echo $d->layout_channel_name; ?></div>
			<div class="applet-value applet<?php echo $n; ?>"><?php echo number_format(${(md5($d->layout_channel_host))}[$d->channel_index][1],2,'.',','); ?></div>
			<!-- SCRIPT -->
		</div>
		<?php }$n++;}} ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>  
 <script type="text/javascript">
 jQuery(function ($) {
		setInterval(function(){
			$.ajax({ // ajax call starts
				url: '<?php echo base_url('apps/data_channel/'.$layout_id); ?>',
				success: function(data) // Variable data contains the data we get from serverside
				{
				var obj = jQuery.parseJSON(data);
				var n = '';
				for (var i=0; i < obj.length; i++) {
					var n = i+1;
				  $('.applet'+n).text(obj[i]);
				}
				}
			});

		}, 5000); // Panggil data per 5 detik
    });
 </script>