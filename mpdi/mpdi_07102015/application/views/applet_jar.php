<applet class="gauge" alt="Install or enable Java to use jMultiCon Channel gauge applet" archive="http://<?php echo $d->layout_channel_host; ?>:<?php echo $d->layout_channel_port; ?>/channels/jmulticon.jar" code="jmulticon.gauge.McGaugeApplet.class" width="<?php echo $d->layout_channel_width; ?>" height="<?php echo $d->layout_channel_height; ?>" id="ch<?php echo $d->layout_channel_id; ?>">
				<param name="device.address" value="<?php echo $d->layout_channel_host; ?>">
				<param name="port" value="502">
				<param name="channel" value="<?php echo $d->channel_number; ?>">
				<param name="channel.name" value="<?php echo $d->layout_channel_name; ?>">
				<param name="channel.unit" value="">
				<param name="channel.type" value="logchan_float">
				<param name="color" value="<?php echo $d->layout_channel_color; ?>">
				<param name="gauge.type" value="TEXT">
				<param name="range.min" value="0">
				<param name="range.max" value="100">
				<param name="refreshRate" value="100">
				<param name="channel.prec" value="0.0">
			</applet>