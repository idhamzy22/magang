<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html dir="ltr" xmlns="http://www.w3.org/1999/xhtml">

<!-- #BeginTemplate "en_tmpl.dwt" -->

<head>
<!-- #BeginEditable "DocTitle" -->
<title>DEMO 1</title>
<!-- #EndEditable -->
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="../res/main.css" />
<script type="text/javascript" src="../res/mc.js"></script>
<script type="text/javascript" src="../res/main.js"></script>

<script type="text/javascript">

var host = 'localhost';
var mbport = 502;
var hport = 80;
var archive_dir="http://"+host+":"+hport+"/channels/"

var channel_list = new Array();


channel_list[4] = 
{ 
	id : "ch5",
	host: '192.168.6.20', //address
	port: mbport, //port 
	channel: 512, // channelNumber 
	name: "Coldroom Import A1", //channelName
	unit: "", // channelUnit
	channel_type: "logchan_float", //channelType 
	color: "808080", //color, 
	gauge_type: "TEXT", // gaugeType 
	min: 0,	// rangeMin, 
	max: 100, // rangeMax,
	refresh_rate: 100, //refreshRate,
	app_archive_host: "http://192.168.6.20:80/channels/",
	whidth: 107,
	height: 80
};

channel_list[5] = 
{ 
	id : "ch6",
	host: '192.168.6.20', //address
	port: mbport, //port 
	channel: 516, // channelNumber 
	name: "Coldroom Import A2", //channelName
	unit: "", // channelUnit
	channel_type: "logchan_float", //channelType 
	color: "BFE58C", //color, 
	gauge_type: "TEXT", // gaugeType 
	min: 0,	// rangeMin, 
	max: 100, // rangeMax,
	refresh_rate: 100, //refreshRate,
	app_archive_host: "http://192.168.6.20:80/channels/",
	whidth: 107,
	height: 80
};



</script>

<style type="text/css">

</style>
<script type="text/javascript">
	function PageLoaded()
	{
		make_channels(channel_list);
	}
</script>
</head>
<body onload="PageLoaded();">
<div id="all_page">       
    <div id="page_content" style="position: relative;">
		<img src="images/coldroom3.png" />
		<div id="applets" style="position: absolute; left: 0; top: 0;">			
			
			<div style="position: absolute; left: 45px; top: 215px;">
				<a id="ch5" ></a>
			</div>
			<div style="position: absolute; left: 190px; top: 215px;">
				<a id="ch6" ></a>
			</div>
			
		</div>
    </div>
</div>
</body>
</html>
