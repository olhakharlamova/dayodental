<?php
/**
 * The sidebar containing the main widget area
 *
 * @package WordPress
 * @subpackage Twenty_Fifteen
 * @since Twenty Fifteen 1.0
 */
 ?>
 <h1>Practice List</h1>
 <ul>
 	<?php
 	$allclinic=AllCliniclist();
 	$allcliniccode=AllClinicCodelist();
 		if(is_array( $allclinic)) { $s = 0;
			foreach( $allclinic as $k=>$v) { 
					if ($s<5) {				
						if($v != 'Select practice') { ?>
	<li>
		<a href="<?php echo base_url().'practice/'.@$allcliniccode[$k]; ?>"><?php echo $v; ?></a>
	</li>
	<?php $s++; } } } } ?>
 </ul>
	<?php
		$cond=array('role'=>5);
 		$alldoctor=user_details($cond);
	?>
 <h1>DoctorList</h1>
 <ul>
 	<?php
 		if(is_array($alldoctor)) {
			foreach(  $alldoctor as $k=>$v) {
	?>
	<li>
		<a href="<?php echo base_url().'provider/'.@$v['commonname']; ?>"><?php echo $v['fullname']; ?></a>
	</li>
	<?php } } ?>
</ul>
