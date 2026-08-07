<div class="subheader-wrapper">
	<span class="nav-header">LOGS SAMPLE</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
	<form action="" name="daterangeform" method="post">
	<?php
	$this->db->where('device_id', $this->uri->segment(3));
	$this->db->where('main_log_name', $this->uri->segment(4));
	$opts = $this->db->get('part');
	if($opts->num_rows() > 0) {
	?>
	<select class="select date-range pull-left" name="start_datetime">
	<?php foreach($opts->result() as $opt) { ?>
	<option value="<?php echo $opt->part_datetime; ?>" <?php echo $this->input->post('start_datetime') == $opt->part_datetime?'selected':''; ?>><?php echo $opt->part_datetime; ?></option>
	<?php } ?>
	</select>
	
	<select class="select date-range pull-left" name="end_datetime">
	<?php foreach($opts->result() as $opt) { ?>
	<option value="<?php echo $opt->part_datetime; ?>" <?php echo $this->input->post('end_datetime') == $opt->part_datetime?'selected':''; ?>><?php echo $opt->part_datetime; ?></option>
	<?php } ?>
	</select>
	<input type="submit" class="btn btn-mini btn-primary pull-left" value="update">
	<?php } ?>
	<a href="#table" class="btn btn-mini btn-primary pull-left" data-toggle="tab">Table</a>
	<a href="#graphic" class="btn btn-mini btn-primary pull-left" data-toggle="tab">Graphic</a>
	<?php if($this->session->userdata('user_role') == 1) {?>
	<a href="<?php echo base_url('apps/export_logs/'.$this->uri->segment(3).'/'.$this->uri->segment(4)); ?>" class="btn btn-mini btn-primary pull-left" >Export to Excel</a>
	<?php } ?>
	<div class="clearfix"></div>
	</form>
	
	</div>
</div>
<div class="tablemaster">

<div class="tab-content" style="position :absolute; top: 0px; bottom: 0; left: 0; right: 0;">
  
	<?php
	$this->db->where('device_id', $this->uri->segment(3));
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
		$this->db->where('device_id', $this->uri->segment(3));
		$this->db->where('main_log_name', $this->uri->segment(4));
		if($this->input->post('start_datetime') && $this->input->post('end_datetime')) {
		$this->db->where('part_datetime BETWEEN \''.$this->input->post('start_datetime').'\' AND \''.$this->input->post('end_datetime').'\'');
		} else {
		$this->db->limit(1000);
		}
		$q = $this->db->get('part');
		if($q->num_rows() > 0) {		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<?php
		$count	= count($channel_name);
		?>
		<thead><tr><th width="50">No</th>
		<th>Date Time</th>
		<?php
		$pf = $q->row();
		$samples = unserialize($pf->part_file);
		
		for($c=0; $c<(count($samples)-1); $c++) {
		
		$number = round($samples[$c], 3);  // 1.000
		//echo $number?$number:'';
		echo $number?'<th>'.$channel_name[$c].'</th>':'';
		} ?>
		</tr></thead>
		<tbody>
		<?php
		$no = 1;
		foreach($q->result() as $d) {
		?>
		<tr>
		<?php 
		$samples = unserialize($d->part_file);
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
	$samples = unserialize($d->part_file); // Convert to array
	for( $s=0; $s<count($samples); $s++) {
	if($s > 0) { 
	echo 'var channel'.$s.'= ['; // Javascript Chart Value Variable
		$n = 1;
		foreach($q->result() as $d) {	
		$samples = unserialize($d->part_file);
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
				$samples = unserialize($d->part_file); // Convert to array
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