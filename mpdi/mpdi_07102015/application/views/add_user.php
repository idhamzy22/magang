<form action="" name="adduser" method="post" id="formadduser">
<div class="subheader-wrapper">
	<span class="nav-header">Add User</span>
</div>
<div class="content-toolbar">
	<div class="toolbar">
		<a class="btn btn-mini btn-primary" onclick="$('#formadduser').submit();"> &nbsp;&nbsp;&nbsp;Save&nbsp;&nbsp;&nbsp; </a>
	</div>
</div>
<div class="tablemaster">
	<div class="container-fluid">
	<div class="row-fluid">
		<div class="span12"><br>
		<table>
		<tr><td><div class="nav-header">Name</div></td><td><input type="text" name="user_name" value="" class="input" /></td></tr>
		<tr><td><div class="nav-header">Username</div></td><td><input type="text" name="user_username" value="" class="input" /></td></tr>
		<tr><td><div class="nav-header">Password</div></td><td><input type="password" name="user_password" value="" class="input" /></td></tr>
		<tr><td><div class="nav-header">Group/Role</div></td><td><input type="radio" name="user_role" value="1"  /> Admin <input type="radio" name="user_role" value="0"  /> Client </td></tr>
		</table>
		</div>
	</div>
	</div>
</div>
</form>
<script type="text/javascript" src="<?php echo base_url('asset/js/jquery.js'); ?>"></script>    
<script type="text/javascript" src="<?php echo base_url('asset/js/bootstrap.min.js'); ?>"></script>