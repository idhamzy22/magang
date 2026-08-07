<?php
$tablesetting =  geturlhtml('http://'.$ip.':'.$port.'/cgi-bin/data.cgi?cmd=settings');
if($tablesetting != false) 
$setting = explode("\n",$tablesetting);

$tablevalue =  geturlhtml('http://'.$ip.':'.$port.'/cgi-bin/data.cgi?cmd=current');

$values = explode("\n",$tablevalue);

for($i = 0;$i<count($setting)-2; $i++) {
	$set[] = explode("	",$setting[$i]);
}

for($i = 0;$i<count($values)-1; $i++) {
	$val[] = explode("	",$values[$i]);
}

?>
<div class="table-list-wrapper">
<table class="table table-device">
<thead><tr>
<th width="20">No.</th>
<th  width="250">Channel name</th>
<th  width="150">Channel Type</th>
<th  width="40">Unit</th>
<th  width="70">Format</th>
<th  width="20">ON</th>
<th  width="20">OFF</th>
<th  width="30"> -HI-</th>
<th  width="30"> -LO-</th>
<th>Value</th>
</tr></thead>
<?php
for($i=0;$i<count($setting)-2;$i++) {	
	echo '<tr'.($set[$i][2] == 0?' class="row-disable"':'').'>';
	// Menampilkan Data Setting
	for ($d=0;$d<count($set[$i]);$d++) {
		if($d != 9) {
			if($d == 0) {
				echo '<td>'.($set[$i][$d]+1).'</td>';
			} elseif($d == 2) {
				$chanel_mode = $set[$i][$d];
				if($chanel_mode == 0) {
					echo '<td>Disabled</td>';
				} elseif($chanel_mode == 1) {
					echo '<td>Hardware input</td>';
				} elseif($chanel_mode == 2) {
					echo '<td>Hardware output monitor</td>';
				} elseif($chanel_mode == 3) {
					echo '<td>Modbus</td>';
				} elseif($chanel_mode == 4) {
					echo '<td>Set point value</td>';
				} elseif($chanel_mode == 5) {
					echo '<td>Math function</td>';
				} elseif($chanel_mode == 6) {
					echo '<td>Controller</td>';
				} elseif($chanel_mode == 7) {
					echo '<td>Profile/timer</td>';
				} elseif($chanel_mode == 8) {
					echo '<td>Profile/timer (cycle counter)</td>';
				} elseif($chanel_mode == 9) {
					echo '<td>Data from other channel</td>';
				}
			} elseif($d == 4) {
				$format = $set[$i][$d];
				if($format == 0) {
					echo '<td>Off-State</td>';
				} elseif($format == 1) {
					echo '<td>On-State</td>';
				} 
			} else {
				echo '<td>'.$set[$i][$d].'</td>';
			}
		}
	}
	// Menampilkan Nilai Current	
	echo '<td>'.$val[$i][1].'</td>';
	echo '</tr>';
}
?>
</table>
</div>