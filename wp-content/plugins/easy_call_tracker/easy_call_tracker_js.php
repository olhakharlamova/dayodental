<?php
$client_acc_id = $_REQUEST["ca"];
?>
var sHost = (("https:" == document.location.protocol) ? "https://" : "http://");
document.write(unescape("%3Cscript src='" + sHost + "ga-phonetracking.appspot.com/js/phone_tracking.js?<?php echo $client_acc_id;?>'type='text/javascript'%3E%3C/script%3E"));