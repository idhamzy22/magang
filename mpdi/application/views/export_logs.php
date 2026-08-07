<?php
// Fungsi header dengan mengirimkan raw data excel
header("Content-type: application/vnd-ms-excel");
 
// Mendefinisikan nama file ekspor "hasil-export.xls"
header("Content-Disposition: attachment; filename=Log-".$this->uri->segment(3).".xls");
 
// Tambahkan table

?>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"> 
<head>
<meta http-equiv=Content-Type content="text/html; charset=windows-1252"> 
<meta name=ProgId content=Excel.Sheet> 
<meta name=Generator content="Microsoft Excel 11"> 
<style> <!--table @page{} --> </style> 
<!--[if gte mso 9]><xml> <x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet> <x:Name>Sheet1</x:Name> <x:WorksheetOptions><x:Panes> </x:Panes></x:WorksheetOptions> </x:ExcelWorksheet></x:ExcelWorksheets></ x:ExcelWorkbook> </xml> <![endif]-->
</head>
<body>	
  
	<?php
	/*$this->db->where('device_alias', $this->uri->segment(3));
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
		
	}}*/
	?>
	
	<div class="">	
		<?php
		set_time_limit(0);
		ini_set('memory_limit', '-1');
		$this->db->from('part');
		$this->db->join('device', 'device.device_id = part.device_id');
		$this->db->where('device.device_alias', $this->uri->segment(3));
		if($this->input->post('start_datetime') && $this->input->post('end_datetime')) {
		$this->db->where('part.part_datetime BETWEEN \''.$this->input->post('start_datetime').' 00:00:01\' AND \''.$this->input->post('end_datetime').' 23:59:59\'');
		} else {
		$this->db->where('part.part_datetime BETWEEN \''.date('Y-m-d').' 00:00:01\' AND \''.date('Y-m-d').' 23:59:59\'');
		}
		$q = $this->db->get();
		if($q->num_rows() > 0) {
		$pf = $q->row();		
		?>
		<div class="table-list-wrapper">
		<table class="table table-device">
		<thead><tr><th width="50">No</th>
		<th>Date Time</th>
		<?php
		$this->db->from('group_channel');
		$this->db->join('device', 'device.device_id = group_channel.device_id');
		$this->db->where('device.device_alias', $this->uri->segment(3));
		$this->db->order_by('group_channel_sort','asc');
		$channels = $this->db->get();
		if($channels->num_rows() > 0) {
			foreach($channels->result() as $chan) {
				echo '<th>'.$chan->group_channel_name.'</th>';
			}
		}	
		?>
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
		//$number = round($samples[$s], 3);  // 1.000
		$number = $samples[$s];  // 1.000
		echo number_format($number, 1, '.', ' ');; ?>
		</td>
		<?php } else { ?>
		<td><?php echo $no; ?></td>
		<td  width="150"><?php echo date('Y-m-d H:i', strtotime($d->part_datetime)); ?></td>
		<?php }} ?>		
		</tr>
		<?php $no++;} ?>
		</tbody>
		</table>
		</div>
		<?php } ?>
	</div>
</body>
</html>