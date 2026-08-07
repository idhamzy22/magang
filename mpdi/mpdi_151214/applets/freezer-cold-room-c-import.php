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
channel_list[0] = 
{
	id : "ch1",
	host: '192.168.6.21', //address
	port: mbport, //port 
	channel: 512, // channelNumber 
	name: "Freezer Import", //channelName
	unit: "", // channelUnit
	channel_type: "logchan_float", //channelType 
	color: "BFE58C", //color, 
	gauge_type: "TEXT", // gaugeType 
	min: 0,	// rangeMin, 
	max: 100, // rangeMax,
	refresh_rate: 100, //refreshRate,
	app_archive_host: "http://192.168.6.21:80/channels/",
	whidth: 107,
	height: 80
};

channel_list[1] = 
{ 
	id : "ch2",
	host: '192.168.6.21', //address
	port: mbport, //port 
	channel: 516, // channelNumber 
	name: "Coldroom Import C1", //channelName
	unit: "", // channelUnit
	channel_type: "logchan_float", //channelType 
	color: "E5BF8C", //color, 
	gauge_type: "TEXT", // gaugeType 
	min: 0,	// rangeMin, 
	max: 100, // rangeMax,
	refresh_rate: 100, //refreshRate,
	app_archive_host: "http://192.168.6.21:80/channels/",
	whidth: 107,
	height: 80
};

channel_list[2] = 
{ 
	id : "ch3",
	host: '192.168.6.21', //address
	port: mbport, //port 
	channel: 520, // channelNumber 
	name: "Coldroom Import C2", //channelName
	unit: "", // channelUnit
	channel_type: "logchan_float", //channelType 
	color: "8CE5BF", //color, 
	gauge_type: "TEXT", // gaugeType 
	min: 0,	// rangeMin, 
	max: 100, // rangeMax,
	refresh_rate: 100, //refreshRate,
	app_archive_host: "http://192.168.6.21:80/channels/",
	whidth: 107,
	height: 80
};

channel_list[3] = 
{ 
	id : "ch4",
	host: '192.168.6.21', //address
	port: mbport, //port 
	channel: 524, // channelNumber 
	name: "Coldroom Import C3", //channelName
	unit: "", // channelUnit
	channel_type: "logchan_float", //channelType 
	color: "E58CBF", //color, 
	gauge_type: "TEXT", // gaugeType 
	min: 0,	// rangeMin, 
	max: 100, // rangeMax,
	refresh_rate: 100, //refreshRate,
	app_archive_host: "http://192.168.6.21:80/channels/",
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
		<img src="images/coldroom2.png" />
		<div id="applets" style="position: absolute; left: 0; top: 0;">			
			<div style="position: absolute; left: 45px; top: 50px;">
				<a id="ch1" ></a>
			</div>
			<div style="position: absolute; left: 200px; top: 50px;">
				<a id="ch2" ></a>
			</div>
			<div style="position: absolute; left: 320px; top: 50px;">
				<a id="ch3" ></a>
			</div>
			<div style="position: absolute; left: 440px; top: 50px;">
				<a id="ch4" ></a>
			</div>			
		</div>
    </div>
</div>
</body>
</html>
