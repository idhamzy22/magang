<?php
$to      = 'dony.sahputra@ptjas.co.id';
$subject = 'the subject';
$message = 'hello';

			
if(mail($to, $subject, $message)) {
	echo 'Terkirim';
} else {
	echo 'Gagal';
}
?>