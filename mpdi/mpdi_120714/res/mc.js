function createParam( name, value )
{
	var param = document.createElement( 'param' );
	param.name = name;
	param.value = value;
	return param;
}

function createApplet( app_params )
{
	var app = document.createElement( "applet" );
	app.setAttribute( "class", "gauge" );
	app.setAttribute( "alt", "Install or enable Java to use jMultiCon Channel gauge applet" );
	app.setAttribute( "archive", app_params.app_archive_host + "jmulticon.jar" );
	app.setAttribute( "code", "jmulticon.gauge.McGaugeApplet.class" );
	
	if( app_params.whidth != null )
		app.setAttribute( "width", app_params.whidth );
	
	if( app_params.height != null )
		app.setAttribute( "height", app_params.height );
		
	app.id = app_params.id;
	
	app.appendChild( createParam( "device.address", app_params.host ) );
	app.appendChild( createParam( "port", app_params.port ) );
	app.appendChild( createParam( "channel", app_params.channel ) );
	app.appendChild( createParam( "channel.name", app_params.name ) );
	app.appendChild( createParam( "channel.unit", app_params.unit ) );
	app.appendChild( createParam( "channel.type", app_params.channel_type ) );
	app.appendChild( createParam( "color", app_params.color ) );
	app.appendChild( createParam( "gauge.type", app_params.gauge_type ) );
	app.appendChild( createParam( "range.min", app_params.min ) );
	app.appendChild( createParam( "range.max", app_params.max ) );
	app.appendChild( createParam( "refreshRate", app_params.refresh_rate ) );
	app.appendChild( createParam( "channel.prec", "0.0" ) );
	
	return app;
}

function addApplet( channel_applet )
{
	var appletAnchor = document.getElementById( channel_applet.id );
	if( appletAnchor == null )
	{
		alert( "No element with id=" + channel_applet.id );
		return;
	}
		
	var applet = createApplet( channel_applet );
	
	var span = document.createElement( "span" );
	span.appendChild( applet );
	appletAnchor.parentNode.replaceChild( applet, appletAnchor );
}
function make_channels( chan_list )
{
	for( i=0; i<chan_list.length; ++i )
		setTimeout( 
				function(obj){
			return function() 
				{ 
					addApplet(obj);
				}
			}(chan_list[i]), 
			i*1500 )
}

function setGaugeTypes( type )
{
	for( i=1; ; ++i )
	{
		var id = "ch" + i;
		
		gauge = document.getElementById( id );
			
		if( gauge == null )
			return;

		gauge.selectGauge( type );
	}
}

function nextGaugeTypes( type_cnt )
{
	for( i=1; ; ++i )
	{
		var id = "ch" + i;
		
		gauge = document.getElementById( id );
			
		if( gauge == null )
			return;

		new_type = gauge.getCurrentGauge().getType().getIntType().intValue() + type_cnt;
		
		if( new_type >= 0 && new_type <= 4 )
			gauge.selectGauge( new_type );
	}
}	

function prevGaugeTypes( type_cnt )
{
	nextGaugeTypes( -type_cnt );
}

function changeGaugesType()
{
	for( i=1; ; ++i )
	{
		var id = "ch" + i;
		
		gauge = document.getElementById( id );
			
		if( gauge == null )
			return;
			
		new_type = -1;
		try {
			if (gauge.getCurrentGauge())
				if (gauge.getCurrentGauge() != null)
					if (gauge.getCurrentGauge().getType() != null)
						if (gauge.getCurrentGauge().getType().getIntType() != null)
							if (gauge.getCurrentGauge().getType().getIntType().intValue() != null)
								new_type = gauge.getCurrentGauge().getType().getIntType().intValue() + 1;
		}
		catch (error) {
			continue;
		} 
			
		if (new_type > 0)
		{
			//new_type = gauge.getCurrentGauge().getType().getIntType().intValue() + 1;
			if (new_type > 4)
				new_type = 0;
			gauge.selectGauge( new_type );
		}
	}
}

function nextChannels( count )
{
	changeChannels(4*count);
}

function prevChannels( count )
{
	changeChannels(-4*count );
}

function sgn(x){
  if(x>0)return 1;
  else if(x<0)return -1;
  else return 0;
}

function changeChannels( changeBy )
{
	chans = 60;
	min = 512;
	max = 512+4*(chans-1);
	fMin = 1000;
	fMax = 0;

	//TEST, finding Min and Max
	for( i=1; ; ++i )
	{
		id = "ch" + i;
		gauge = document.getElementById(id);
		
		if( gauge == null )
			break;
		
		val = -1;	
		try {
			if (gauge.getChannel())
				if (gauge.getChannel() != null)
					val = gauge.getChannel();
		}
		catch (error) {
			continue;
		} 
		
		if (val >= 0)
		{
  		if (val < fMin)
  			fMin = val;
  		if (val > fMax)
  			fMax = val;
		}
			
		//+changeBy;
		//if( val < min || val > max )
			//return;
	}
	changeBy = sgn(changeBy)*((fMax-min)/4 - (fMin-min)/4 + 1)*4;
	if (changeBy >= 0)
	{
		if (fMax+changeBy > max)
			changeBy = max-fMax;
	}
	else
	{
		if (fMin+changeBy < min)
			changeBy = min-fMin;
	}
	
	//CHANGE
	for( i=1; ; ++i )
	{
		id = "ch" + i;
		gauge = document.getElementById(id);
		
		if( gauge == null )
			break;
  
    val = -1;	
		try {
			if (gauge.getChannel())
				if (gauge.getChannel() != null)
					val = gauge.getChannel();
		}
		catch (error) {
			continue;
		} 
		
		if (val >= 0)
		{
  		gauge.setChannel( val + changeBy );
  		gauge.setChannelName( "CH" + (( val+changeBy - min )/4 + 1));
		}
	}
}
