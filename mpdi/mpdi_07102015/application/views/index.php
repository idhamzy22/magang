<?php if($this->session->userdata('user_login') == true) { ?>
<!DOCTYPE html>
<html>
  <head>
    <title>MPDI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap -->
    <link href="<?php echo base_url('asset/css/bootstrap.min.css'); ?>" rel="stylesheet" media="screen">
    <link href="<?php echo base_url('asset/css/layout.css'); ?>" rel="stylesheet" media="screen">
    <link href="<?php echo base_url('asset/css/datepicker.css'); ?>" rel="stylesheet">
    <link href="<?php echo base_url('asset/css/style.css'); ?>" rel="stylesheet" media="screen">
  </head>
  <body>
	<div class="outer-container absolute">
		<div class="fixed header">
			<div class="header-wrapper">
				<span class="brand">MPDI</span>
				<ul class="nav pull-right">
				  <li><a href="<?php echo base_url('apps/logout'); ?>">Logout</a></li>
				</ul>
			</div>			
		</div>
		<div class="main-container absolute full-width">
			<div class="sidebar absolute">
				<div class="sub-sidebar-top absolute">
					<div class="slimscroll">
						<section class="menu"> 
							<div class="accordion">									 
								<div class="accordion-group">						 
								<div class="accordion-heading">
								<a class="accordion-toggle opened" href="#coldroom" data-toggle="collapse">
								<i class="icon-th-list"></i>
								<span>Tables </span>
								</a>
								</div>	
								<ul id="coldroom" class="accordion-body nav nav-list in collapse" >
								<?php
								$q = $this->db->get('device');
								if($q->num_rows() > 0) {	
								foreach($q->result() as $d) {
								?>
								<li <?php echo $this->uri->segment(2) == 'table' && $this->uri->segment(3) == $d->device_alias?'class="active"':''; ?>><a href="<?php echo base_url('apps/table/'.$d->device_alias); ?>"><i class="icon-file"></i> <span><?php echo $d->device_name; ?></span></a></li>
								<?php }} ?>
								</ul>
								</div>						 
								<div class="accordion-group">						 
								<div class="accordion-heading">
								<a class="accordion-toggle opened" href="#applet" data-toggle="collapse" >
								<i class="icon-eye-open"></i>
								<span>Display </span>
								</a>
								</div>
								<ul id="applet" class="accordion-body nav nav-list in collapse" >
								<?php
								$q = $this->db->get('layout');
								if($q->num_rows() > 0) {	
								foreach($q->result() as $d) {
								?>
								<li <?php echo $this->uri->segment(2) == 'applets' && $this->uri->segment(3) == $d->layout_alias?'class="active"':''; ?>><a href="<?php echo base_url('apps/applets/'.$d->layout_alias); ?>"><i class="icon-file"></i> <span><?php echo $d->layout_name; ?></span></a></li>
								<?php }} ?>
								</ul>
								</div>	
								<div class="accordion-group">						 
								<div class="accordion-heading">
								<a class="accordion-toggle opened" href="#coldroom" data-toggle="collapse">
								<i class="icon-time"></i>
								<span>Logs </span>
								</a>
								</div>	
								<ul id="coldroom" class="accordion-body nav nav-list in collapse" >
								<?php
								$q = $this->db->get('device');
								if($q->num_rows() > 0) {	
								foreach($q->result() as $d) {
								?>
								<li <?php echo $this->uri->segment(2) == 'logs' && $this->uri->segment(3) == $d->device_alias?'class="active"':''; ?>><a href="<?php echo base_url('apps/logs/'.$d->device_alias); ?>"><i class="icon-file"></i> <span><?php echo $d->device_name; ?></span></a></li>
								<?php }} ?>
								<li <?php echo $this->uri->segment(2) == 'purging_file'?'class="active"':''; ?>><a href="<?php echo base_url('apps/purging_file'); ?>"><i class="icon-file"></i> <span>Purging File</span></a></li>
								</ul>
								</div>	
								<div class="accordion-group">						 
								<div class="accordion-heading">
								<a class="accordion-toggle opened" href="#email" data-toggle="collapse">
								<i class="icon-envelope"></i>
								<span>Email </span>
								</a>
								</div>
								<ul id="email" class="accordion-body nav nav-list in collapse" >
								<?php if($this->session->userdata('user_role') == 1) {?>
								<li <?php echo $this->uri->segment(2) == 'email_list'?'class="active"':''; ?>><a class="" href="<?php echo base_url('apps/email_list'); ?>"><i class="icon-file"></i> <span>Email List</span></a></li>
								<?php } ?>
								<li <?php echo $this->uri->segment(2) == 'email_log'?'class="active"':''; ?>><a class="" href="<?php echo base_url('apps/email_log'); ?>"><i class="icon-file"></i> <span>Email Log</span></a></li>
								</ul>
								</div>
								<?php if($this->session->userdata('user_role') == 1) { ?>
								<div class="accordion-group">						 
								<div class="accordion-heading">
								<a class="accordion-toggle opened" href="#setting" data-toggle="collapse" >
								<i class="icon-cog"></i>
								<span>Setting </span>
								</a>
								</div>	
								<ul id="setting" class="accordion-body nav nav-list in collapse" >
								<li <?php echo $this->uri->segment(2) == 'settings'?'class="active"':''; ?>><a class="" href="<?php echo base_url('apps/settings'); ?>"><i class="icon-cog"></i> <span>Setting</span></a></li>
								<li <?php echo $this->uri->segment(2) == 'device'?'class="active"':''; ?>><a class="" href="<?php echo base_url('apps/device'); ?>"><i class="icon-hdd"></i> <span>Device</span></a></li>
								<li <?php echo $this->uri->segment(2) == 'layout'?'class="active"':''; ?>><a class="" href="<?php echo base_url('apps/layout'); ?>"><i class="icon-picture"></i> <span>Layout</span></a></li>
								<li <?php echo $this->uri->segment(2) == 'group'?'class="active"':''; ?>><a class="" href="<?php echo base_url('apps/group'); ?>"><i class="icon-hdd"></i> <span>Group</span></a></li>
								<li <?php echo $this->uri->segment(2) == 'user'?'class="active"':''; ?>><a class="" href="<?php echo base_url('apps/user'); ?>"><i class="icon-user"></i> <span>User</span></a></li>
								</ul>
								</div>	
								<?php } ?>
							</div>						 
						</section>					
					</div>
				</div>
			</div>
			<div class="splitter absolute"></div>
			<div class="main-wrapper absolute">
				<?php if(isset($layout)) $this->load->view($layout); ?>	
			</div>
		</div>
	</div>
    <script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
    <script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>
    
	<script type="text/javascript" src="<?php echo base_url('asset/js/draggable.js'); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('asset/js/tablesorter.js'); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('asset/js/jqueryui.js'); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.slimscroll.min.js'); ?>"></script>
	<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap-datepicker.js'); ?>"></script>
	<script type="text/javascript" >
	$(document).ready(function(){
		$('.datepicker').datepicker({
			format: 'yyyy-mm-dd'
		}).on('changeDate', function(ev){
			$(this).datepicker('hide');
		  });
		$('.splitter').drags({type:"splitter", direction:"horizontal", leftMin: 150, leftMax: 600, cursor:"col-resize"});
		$('.slimscroll').slimscroll({height: 'auto'});
		$('.tablescroll').slimscroll({height: 'auto'});
		$(window).resize(function(){
			$('.slimScrollDiv').height($('.sub-sidebar-top').height());
			$('.slimscroll').height($('.sub-sidebar-top').height());
		});
		
		$('.loadpage').click(function(){
			$click = $(this);
			$href = $click.attr('href');
			$rest = $click.attr('data-rest');
			
			$click.append(' <span class="preload badge">Loading...</span>');
			$($rest).load($href, function(){$('.preload').remove();});
			return false;
		});
		$('.btn-load').click(function(){
			$click = $(this);
			$href = $click.attr('href');
			$rest = $click.attr('data-rest');

			$click.addClass('disabled');
			$($rest).load($href, function(){$click.removeClass('disabled');});
			return false;
		});
	});
	</script>
  </body>
</html>
<?php
} else {
	$this->load->view('login');
} ?>