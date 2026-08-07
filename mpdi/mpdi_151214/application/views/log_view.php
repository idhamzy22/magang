<div class="subheader-wrapper">
	<span class="nav-header">LOGS SAMPLE</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
	<form action="" name="daterangeform" method="post">
	<?php
	$this->db->from('part');
	$this->db->join('device', 'device.device_id = part.device_id');
	$this->db->where('device.device_alias', $this->uri->segment(3));
	$opts = $this->db->get();
	if($opts->num_rows() > 0) {
	?>
	<input type="text" style="width:100px;height: 13px;" class="datepicker pull-left" name="start_datetime" value="<?php echo $this->input->post('start_datetime')?$this->input->post('start_datetime'):date('Y-m-d'); ?>" />
		
	<input type="text" style="width:100px;height: 13px;margin:0 4px;" class="datepicker pull-left" name="end_datetime" value="<?php echo $this->input->post('end_datetime')?$this->input->post('end_datetime'):date('Y-m-d'); ?>" />
	
	<input type="submit" class="btn btn-mini btn-primary pull-left" name="submit" value="update">
	<?php } ?>
	<a href="#table" class="btn btn-mini btn-primary pull-left" data-toggle="tab">Table</a>
	<a href="#graphic" class="btn btn-mini btn-primary pull-left" data-toggle="tab">Graphic</a>
	<?php if($this->session->userdata('user_role') == 1) {?>
	<input type="submit" class="btn btn-mini btn-primary pull-left" name="submit" value="Export">
	<?php } ?>
	<div class="clearfix"></div>
	</form>
	
	</div>
</div>
<div class="tablemaster">

<div class="tab-content" style="position :absolute; top: 0px; bottom: 0; left: 0; right: 0;">
  
	<?php
	$this->db->where('device_alias', $this->uri->segment(3));
	$q = $this->db->get('device');
	if($q->num_rows() > 0) {
	foreach($q->result() as $d) {
		$ip					= $d->device_host;
		$port				= $d->device_port;
		$tablesetting =  geturlhtml('http://'.$ip.':'.$port.'/cgi-bin/data.cgi?cmd=settings');

		$setting = explode("\n",$tablesetting);
		for($i = 0;$i<count($setting)-2; $i++) {
			$set[] = explode("	",$setting[$i]);
			if($set[$i][2] > 0) {
				$channel_name[] = $set[$i][1];
			}
		}
		
	}}
	?>
	
	<div class="tab-pane " id="graphic">	
	<div id="chart" style="width:600px;height: 300px;margin:10px 0 0 50px;"></div>
	<div id="legendContainer" style="position:absolute;right:50px;top:10px;"></div>
	</div>
	<div class="tab-pane active" id="table">	
	<div class="">	
		<?php
		set_time_limit(0);
		ini_set('memory_limit', '-1');
		
		$this->db->from('part');
		$this->db->join('device', 'device.device_id = part.device_id');
		$this->db->where('device.device_alias', $this->uri->segment(3));
		if($this->input->post('start_datetime') && $this->input->post('end_datetime')) {
		$this->db->where('part.part_datetime BETWEEN \''.$this->input->post('start_datetime').'\' AND \''.$this->input->post('end_datetime').' 23:59:59\'');
		} else {
		$this->db->where('part.part_datetime BETWEEN \''.date('Y-m-d').'\' AND \''.date('Y-m-d').' 23:59:59\'');
		}
		//$this->db->limit(10);
		$q = $this->db->get();
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="50">No</th>
		<th>Date Time</th>
		<?php
		$pf = $q->row();
		$samples = explode(';', $pf->part_file); //unserialize($pf->part_file);
		
		for($c=0; $c<(count($samples)-1); $c++) {
		
		$number = round($samples[$c], 3);  // 1.000
		//echo $number?$number:'';
		echo '<th>'.$channel_name[$c].'</th>';
		} ?>
		</tr></thead>
		<tbody>
		<?php
		$no = 1;
		foreach($q->result() as $d) {
		?>
		<tr>
		<?php 
		$samples = explode(';', $d->part_file); //unserialize($d->part_file);
		for( $s=0; $s<count($samples); $s++) {
		if($s > 0) {
		?>
		<td>
		<?php 
		$number = round($samples[$s], 3);  // 1.000
		echo number_format($number, 3, '.', ' ');; ?>
		</td>
		<?php } else { ?>
		<td><?php echo $no; ?></td>
		<td  width="150"><?php echo $d->part_datetime; ?></td>
		<?php }} ?>		
		</tr>
		<?php $no++;} ?>
		</tbody>
		</table>
		</div>
		<?php } ?>
	</div>
	</div>
</div>
</div>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>


<script src="<?php echo base_url('asset/js/flot.js'); ?>"></script>

<script>
<?php
if($q->num_rows() > 0) {
$i = 1;
foreach($q->result() as $d) {
if($i == 1) { // Get 1 sample
	$samples = explode(';', $d->part_file); //unserialize($d->part_file); // Convert to array
	for( $s=0; $s<count($samples); $s++) {
	if($s > 0) { 
	echo 'var channel'.$s.'= ['; // Javascript Chart Value Variable
		$n = 1;
		foreach($q->result() as $d) {	
		$samples = explode(';', $d->part_file); //unserialize($d->part_file);
		if($n == $q->num_rows()) {
			echo '['.strtotime($d->part_datetime).','.round($samples[$s],3).']';
		} else {
			echo '['.strtotime($d->part_datetime).','.round($samples[$s],3).'],';
		}
		$n++;}
	echo '];'."\n";
	}}
 
}$i++;}} ?>

$.plot($("#chart"),
           [
		   <?php
			if($q->num_rows() > 0) {
			$i = 1;
			foreach($q->result() as $d) {
			if($i == 1) { // Get 1 sample
				$samples = explode(';', $d->part_file); //unserialize($d->part_file); // Convert to array
				for( $s=0; $s<count($samples); $s++) {
				if($s > 0) { 
				if($s == 1) {
				echo '{data: channel'.$s.', label: "channel'.$s.'"}';
				} else { 
				echo ', {data: channel'.$s.', label: "channel'.$s.'"}';
				}}}
			 
			}$i++;}} ?>
		   ], {
				xaxis: {
					mode: "time",
					timeformat: "%H:%M:%S",
					tick: [1, "hour"]
				},
               series: {
                   lines: { show: true },
                   points: { show: true }
               },
               grid: { hoverable: true, clickable: true },
			   legend:{         
					container:$("#legendContainer")
				}
             });

</script>