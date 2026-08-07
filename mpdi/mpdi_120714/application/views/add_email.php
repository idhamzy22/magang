<form action="" name="addemail" method="post" id="formaddemail">
<div class="subheader-wrapper">
	<span class="nav-header">Add Email</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		<a class="btn btn-mini btn-primary" onclick="$('#formaddemail').submit();"> &nbsp;&nbsp;&nbsp;Save&nbsp;&nbsp;&nbsp; </a>
	</div>
</div>
<div class="tablemaster">
	<div class="container-fluid">
	<div class="row-fluid">
		<div class="span12"><br>
		<table>
		<tr><td><div class="nav-header">Nama Email</div></td><td><input type="text" name="email_name" value="" class="input" /></td></tr>
		<tr><td><div class="nav-header">Alamat Email</div></td><td><input type="text" name="email_address" value="" class="input" /></td></tr>
		</table>
		</div>
	</div>
	</div>
</div>
</form>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>