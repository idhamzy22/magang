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

channel_list[6] = 
{ 
	id : "ch7",
	host: '192.168.6.20', //address
	port: 80, //port 
	channel: 520, // channelNumber 
	name: "Coldroom Import B1", //channelName
	unit: "", // channelUnit
	channel_type: "logchan_float", //channelType 
	color: "8CBFE5", //color, 
	gauge_type: "TEXT", // gaugeType 
	min: 0,	// rangeMin, 
	max: 100, // rangeMax,
	refresh_rate: 100, //refreshRate,
	app_archive_host: "http://192.168.6.20:80/channels/",
	whidth: 107,
	height: 80
};

channel_list[7] = 
{ 
	id : "ch8",
	host: '192.168.6.20', //address
	port: 80, //port 
	channel: 524, // channelNumber 
	name: "Coldroom Import B2", //channelName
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

channel_list[8] = 
{ 
	id : "ch9",
	host: '192.168.7.20', //address
	port: 80, //port 
	channel: 512, // channelNumber 
	name: "Export 1", //channelName
	unit: "", // channelUnit
	channel_type: "logchan_float", //channelType 
	color: "BFE58C", //color, 
	gauge_type: "TEXT", // gaugeType 
	min: 0,	// rangeMin, 
	max: 100, // rangeMax,
	refresh_rate: 100, //refreshRate,
	app_archive_host: "http://192.168.7.20:80/channels/",
	whidth: 107,
	height: 80
};

channel_list[9] = 
{ 
	id : "ch10",
	host: '192.168.7.20', //address
	port: 80, //port 
	channel: 516, // channelNumber 
	name: "Export 2", //channelName
	unit: "", // channelUnit
	channel_type: "logchan_float", //channelType 
	color: "BFE58C", //color, 
	gauge_type: "TEXT", // gaugeType 
	min: 0,	// rangeMin, 
	max: 100, // rangeMax,
	refresh_rate: 100, //refreshRate,
	app_archive_host: "http://192.168.7.20:80/channels/",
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
<body>
<div id="all_page">       
    <div id="page_content" style="position: relative;">
		<img src="images/coldroom4.png" />
		<div id="applets" style="position: absolute; left: 0; top: 0;">			
			
			<div style="position: absolute; left: 65px; top: 380px;">
				<a id="ch7" ></a>
			</div>
			<div style="position: absolute; left: 175px; top: 380px;">
				<a id="ch8" ></a>
			</div>
			<div style="position: absolute; left: 330px; top: 400px;">
				<a id="ch9" ></a>
			</div>
			<div style="position: absolute; left: 450px; top: 400px;">
				<a id="ch10" ></a>
			</div>
		</div>
		<applet class="gauge" alt="Install or enable Java to use jMultiCon Channel gauge applet" archive="http://localhost:5555/channels/jmulticon.jar" code="jmulticon.gauge.McGaugeApplet.class" id="cha1">
		<param name="device.address" value="localhost">
		<param name="port" value="502">
		<param name="channel" value="512">
		<param name="channel.name" value="CH1">
		<param name="channel.unit" value="">
		<param name="channel.type" value="logchan_float">
		<param name="color" value="8CBFE5">
		<param name="gauge.type" value="TEXT">
		<param name="range.min" value="0">
		<param name="range.max" value="25">
		<param name="refreshRate" value="100">
		</applet>
    </div>
</div>
</body>
</html>
