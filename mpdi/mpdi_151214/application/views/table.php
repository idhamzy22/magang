<div class="subheader-wrapper">
	<span class="nav-header">Table of Current Measurement - <?php echo $device_name; ?></span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
	<div class="btn-group" data-toggle="buttons-radio">
	  <button type="button" onclick="$('.row-disable').show();" class="btn btn-mini btn-primary">Show Disable Channel</button>
	  <button type="button" onclick="$('.row-disable').hide();" class="btn btn-mini btn-primary active">Hide Disable Channel</button>
	</div>
	</div>
</div>
<div class="tabledevice tablemaster">
	<div class="tablescroll">
	<?php
	$data['ip']	= $ip; //'192.168.6.21';
	$data['port']	= $port; //80;
	$this->load->view('table_data', $data); ?>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>   
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>
<script type="text/javascript" >
	$(document).ready(function(){		
		setInterval(function(){ $('.tabledevice').load('<?php echo base_url('apps/table_data/'.$this->uri->segment(3)); ?>');}, <?php echo time_get_measurement(); ?>);
	});
	</script>