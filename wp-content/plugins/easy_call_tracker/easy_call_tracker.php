<?php
/*
Plugin Name: Easy Call Tracker
Plugin URI: http://www.cogitsolutions.com/wordpress_plugins_themes.php
Description: Displays a unique visitor ID on each page of website.
Version: 1.0
Author: COG IT Solutions Pvt. Ltd.
Author URI: http://www.cogitsolutions.com
License: GPL2
*/
?>
<?php

global $wpdb, $wp_version;
// PATH CONSTANTS
if ( ! defined( 'EASY_CALL_TRACKER_PLUGIN_BASENAME' ) )
	define( 'EASY_CALL_TRACKER_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

if ( ! defined( 'EASY_CALL_TRACKER_PLUGIN_NAME' ) )
	define( 'EASY_CALL_TRACKER_PLUGIN_NAME', trim( dirname( EASY_CALL_TRACKER_PLUGIN_BASENAME ), '/' ) );

if ( ! defined( 'EASY_CALL_TRACKER_PLUGIN_DIR' ) )
	define( 'EASY_CALL_TRACKER_PLUGIN_DIR', WP_PLUGIN_DIR . '/' . EASY_CALL_TRACKER_PLUGIN_NAME );

if ( ! defined( 'EASY_CALL_TRACKER_PLUGIN_URL' ) )
	define( 'EASY_CALL_TRACKER_PLUGIN_URL', WP_PLUGIN_URL . '/' . EASY_CALL_TRACKER_PLUGIN_NAME );


// Activation Hook
function easy_call_tracker_install() 
{
	global $wpdb, $wp_version;
	add_option('ect_cliet_acc_id','');
	add_option('ect_position', "bl");
	add_option('ect_display', "fixed");
	add_option('ect_label', "Visitor ID:");
	add_option('ect_apply_style',1);
	add_option('ect_font_size', "12px");
	add_option('ect_font_color','#000000');
	add_option('ect_font_style','normal');
	add_option('ect_font_weight','bold');
	add_option('ect_id_font_size', "12px");
	add_option('ect_id_font_color','#000000');
	add_option('ect_id_font_style','normal');
	add_option('ect_id_font_weight','bold');
}

// De-Activation Hook
function easy_call_tracker_deactivation() 
{
	delete_option('ect_cliet_acc_id');
	delete_option('ect_position');
	delete_option('ect_display');
	delete_option('ect_label');
	delete_option('ect_apply_style');
	delete_option('ect_font_size');
	delete_option("ect_font_color");
	delete_option('ect_font_style');
	delete_option("ect_font_weight");
	delete_option('ect_id_font_size');
	delete_option("ect_id_font_color");
	delete_option('ect_id_font_style');
	delete_option("ect_id_font_weight");
}
register_activation_hook(__FILE__, 'easy_call_tracker_install');
register_deactivation_hook(__FILE__, 'easy_call_tracker_deactivation');

// Admin menus
function easy_call_tracker_admin_menu() 
{
	if ( current_user_can( 'list_users' )){
		add_menu_page( __( 'Easy Call Tracker', 'EASY_CALL_TRACKER' ), __( 'Easy Call Tracker', 'EASY_CALL_TRACKER' ), 8, 'EASY_CALL_TRACKER', 'easy_call_tracker_settings');

		add_submenu_page('EASY_CALL_TRACKER', __( 'Settings', 'EASY_CALL_TRACKER' ), __( 'Settings', 'EASY_CALL_TRACKER' ),8, 'EASY_CALL_TRACKER', 'easy_call_tracker_settings'); 
	}
	else
	{
	}
	
}

add_action('admin_menu', 'easy_call_tracker_admin_menu');

function easy_call_tracker_settings()
{
	$msg = "";
	if (isset($_POST["save_ap"]))
	{
		update_option('ect_client_acc_id', $_POST['client_acc_id']);
		update_option('ect_position', $_POST['position']);
		update_option('ect_display', $_POST['display']);
		update_option('ect_label', $_POST['label']);
		update_option('ect_apply_style', $_POST['apply_style']);
		update_option('ect_font_size', $_POST['font_size']."px");
		update_option('ect_font_color',$_POST['font_color']);
		update_option('ect_font_style',$_POST['font_style']);
		update_option('ect_font_weight',$_POST['font_weight']);
		update_option('ect_id_font_size', $_POST['id_font_size']."px");
		update_option('ect_id_font_color',$_POST['id_font_color']);
		update_option('ect_id_font_style',$_POST['id_font_style']);
		update_option('ect_id_font_weight',$_POST['id_font_weight']);
		$msg = "Updated Succesfully.";
	}
	$client_acc_id = get_option('ect_client_acc_id');
	$position = get_option('ect_position');
	$display = get_option('ect_display');
	$label = get_option('ect_label');
	$apply_style = get_option('ect_apply_style');
	$font_size = str_replace("px","",get_option('ect_font_size'));
	$font_color = get_option('ect_font_color');
	$font_style = get_option('ect_font_style');
	$font_weight = get_option('ect_font_weight');
	$id_font_size = str_replace("px","",get_option('ect_id_font_size'));
	$id_font_color = get_option('ect_id_font_color');
	$id_font_style = get_option('ect_id_font_style');
	$id_font_weight = get_option('ect_id_font_weight');
?>
<div id="wrapper">
	<div class="wrap ar_wrap">
		<div id='icon-options-general' class='icon32'><br />
		</div>
		<h2><?php _e('Visitor ID'); ?></h2>
	</div>
	<?php if($msg != ''){?>
	  <div class="updated fade below-h2" id="message" style="background-color: rgb(255, 251, 204);" >
		<p><?php _e($msg); ?></p>
	  </div>
	<?php }?>
	<form method="post">
	<script language="javascript">
		jQuery(document).ready(function(){
			jQuery('.color').mColorPicker({
				imageFolder1:'<?php echo EASY_CALL_TRACKER_PLUGIN_URL; ?>/js/logo/'
			});
		});
	</script>
	<script type="text/javascript" src="<?php echo EASY_CALL_TRACKER_PLUGIN_URL; ?>/js/mColorPicker.js"></script>
	<div class="postbox" style="width:700px;">
		<table class="form-table">
			<tr>
				<th scope="row"><?php _e('Client Account Id','EASY_CALL_TRACKER');?></th>
				<td colspan="3"><input type="text" name="client_acc_id" id="client_acc_id" value="<?php echo $client_acc_id;;?>"></td>
			</tr>
			<tr>
				<th scope="row"><?php _e('Position','EASY_CALL_TRACKER');?></th>
				<td><select name="position" id="position">
					<option value="bl" <?php if($position == "bl") echo "selected";?>>Bottom Left</option>
					<option value="bc" <?php if($position == "bc") echo "selected";?>>Bottom Center</option>
					<option value="br" <?php if($position == "br") echo "selected";?>>Bottom Right</option>
				</select></td>
				<th scope="row"><?php _e('Display','EASY_CALL_TRACKER');?></th>
				<td><select name="display" id="display">
					<option value="fixed" <?php if($display == "fixed") echo "selected";?>>At Page Bottom - Not displayed with scrolling</option>
					<option value="scroll" <?php if($display == "scroll") echo "selected";?>>At Window Bottom - Displayed with scrolling</option>
				</select></td>
			</tr>
			<tr>
				<th scope="row"><?php _e('Apply Style','EASY_CALL_TRACKER');?></th>
				<td colspan="3"><input type="checkbox" name="apply_style" id="apply_style" value="1" <?php if($apply_style == 1) echo "checked";?>>&nbsp;<span>You can define your own style by adding css classes #ect_easy_call_tracker_wrapper and #_ptcid in your style sheet.</span></td>
			</tr>
			<tr>
				<th scope="row"><?php _e('Label','EASY_CALL_TRACKER');?></th>
				<td><input type="text" name="label" id="label" value="<?php echo $label?>"></td>
			</tr>
			<tr>
				<th scope="row"><?php _e('Label Font Size','EASY_CALL_TRACKER');?></th>
				<td><input type="text" name="font_size" id="font_size" size="2" value="<?php echo $font_size?>"> px</td>
				<th scope="row"><?php _e('Label Font Color','EASY_CALL_TRACKER');?></th>
				<td><input type="text" name="font_color" id="font_color" size="8" value="<?php echo $font_color?>" class="color" data-hex="true"></td>
			</tr>
			<tr>
				<th scope="row"><?php _e('Label Font Style','EASY_CALL_TRACKER');?></th>
				<td><select name="font_style" id="font_style">
					<option value="normal" <?php if($font_style == "normal") echo "selected";?>>Normal</option>
					<option value="italic" <?php if($font_style == "italic") echo "selected";?>>Italic</option>
				</select></td>
				<th scope="row"><?php _e('Label Font Weight','EASY_CALL_TRACKER');?></th>
				<td><select name="font_weight" id="font_weight">
					<option value="normal" <?php if($font_weight == "normal") echo "selected";?>>Normal</option>
					<option value="bold" <?php if($font_weight == "bold") echo "selected";?>>Bold</option>
				</select></td>
			</tr>
			<tr>
				<th scope="row"><?php _e('ID Font Size','EASY_CALL_TRACKER');?></th>
				<td><input type="text" name="id_font_size" id="id_font_size" size="2" value="<?php echo $id_font_size?>"> px</td>
				<th scope="row"><?php _e('ID Font Color','EASY_CALL_TRACKER');?></th>
				<td><input type="text" name="id_font_color" id="id_font_color" size="8" value="<?php echo $id_font_color?>" class="color" data-hex="true"></td>
			</tr>
			<tr>
				<th scope="row"><?php _e('ID Font Style','EASY_CALL_TRACKER');?></th>
				<td><select name="id_font_style" id="id_font_style">
					<option value="normal" <?php if($id_font_style == "normal") echo "selected";?>>Normal</option>
					<option value="italic" <?php if($id_font_style == "italic") echo "selected";?>>Italic</option>
				</select></td>
				<th scope="row"><?php _e('ID Font Weight','EASY_CALL_TRACKER');?></th>
				<td><select name="id_font_weight" id="id_font_weight">
					<option value="normal" <?php if($id_font_weight == "normal") echo "selected";?>>Normal</option>
					<option value="bold" <?php if($id_font_weight == "bold") echo "selected";?>>Bold</option>
				</select></td>
			</tr>
		</table>
	</div>
		<input type="submit" value="<?php _e('Save','EASY_CALL_TRACKER');?>" name="save_ap" class="button-primary"/>
	</form>
</div>
<?php
}

function show_easy_call_tracker(){
	$client_acc_id = get_option('ect_client_acc_id');
	if (trim($client_acc_id."")=="")
		return;
	$position = get_option('ect_position');
	$display = get_option('ect_display');
	$label = get_option('ect_label');
	$apply_style = get_option('ect_apply_style');
	$label_style = "";
	$id_style = "";
	if ($display == "scroll")
		$position_style= "style='position:fixed;bottom:0px;left:0px;width:100%;margin:0px auto;text-align:";
	else
		$position_style= "style='position:absolute;left:0px;width:100%;margin:0px auto;text-align:";
	switch ($position)
	{
		case "bl":
			$position_style.= "left;";
			break;
		case "bc":
			$position_style.= "center";
			break;
		case "br":
			$position_style.= "right";
			break;
	}
	$position_style .= "'";
	if ($apply_style == 1)
	{
		$font_size = get_option('ect_font_size');
		$font_color = get_option('ect_font_color');
		$font_style = get_option('ect_font_style');
		$font_weight = get_option('ect_font_weight');
		$id_font_size = get_option('ect_id_font_size');
		$id_font_color = get_option('ect_id_font_color');
		$id_font_style = get_option('ect_id_font_style');
		$id_font_weight = get_option('ect_id_font_weight');
		$label_style .= "style='font-size:".$font_size.";color:".$font_color.";font-style:".$font_style.";font-weight:".$font_weight."'";
		$id_style = "style='font-size:".$id_font_size.";color:".$id_font_color.";font-style:".$id_font_style.";font-weight:".$id_font_weight."'";
	}
	echo '<div '.$position_style.'><span id="ect_easy_call_tracker_wrapper" '.$label_style.'>'.$label.' <span id="_ptcid" '.$id_style.'></span></span></div>';
	echo '<script  type="text/javascript">var sHost = (("https:" == document.location.protocol) ? "https://" : "http://");document.write(unescape("%3Cscript src=\'" + sHost + "ga-phonetracking.appspot.com/js/phone_tracking.js?'.$client_acc_id.'\'type=\'text/javascript\'%3E%3C/script%3E"));</script>';
}
add_action("wp_footer","show_easy_call_tracker");

function easy_call_tracker_scripts()
{
	$client_acc_id = get_option('ect_client_acc_id');
	if (trim($client_acc_id."") == "")
		return;
	wp_enqueue_script("easy_call_tracker_js", EASY_CALL_TRACKER_PLUGIN_URL."/easy_call_tracker_js.php?ca=".$client_acc_id,array("jquery"),"1.0",true);
}
//add_action("init","easy_call_tracker_scripts");
?>