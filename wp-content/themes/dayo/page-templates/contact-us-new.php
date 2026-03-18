<?php
   /**
    * Template Name: Contact Us dev
    */

  if(isset($_POST['submitbtn']))
  {
    $recaptcha = $_POST['g-recaptcha-response'];
    $res = reCaptcha($recaptcha);
    if(!$res['success']){
      $error_recaptcha = "We were not able to confirm the captcha. Please try again.";
    }else{
      //echo "<pre>";print_r($_POST);die;
      $uploads = wp_get_upload_dir();
      //echo "<pre>";print_r($uploads);

      require_once("/home/996390.cloudwaysapps.com/nsjfjecwuu/public_html/wp-content/uploads/zoho/config.php");
      require_once("/home/996390.cloudwaysapps.com/nsjfjecwuu/public_html/wp-content/uploads/zoho/zohoClass.php");
      $zohoClass = new zohoClass();
      $access_token = $zohoClass->generateAccessTokenByRefreshToken(REFRESH_TOKEN,CLIENT_ID,CLIENT_SECRET,REDIRECT_URI);
      $full_name = $_POST['company'];
      $name_spplit = split_name($full_name);
      $first_name = isset($name_spplit[0]) ? $name_spplit[0] : "";
      $last_name = isset($name_spplit[1]) ? $name_spplit[1]: "";
      //echo "<pre>";print_r($_POST);echo "</pre>";die;
      $lead_data = array(
        'data' => array(
          array(
            'First_Name' => $last_name!="" ? $first_name : "",
            'Last_Name' => $last_name!="" ? $last_name : $first_name,
            'Phone' => $_POST['phone'],
            'Email' => $_POST['email'],
            'Zip_Code' => $_POST['zip'],
            'Dental_Procedures_and_Comments' => $_POST['description'],
            'Signup_Preference' => $_POST['preference'],
            'Doctor' => $_POST['doctor']
          )
        ),
        'lar_id' => "4640496000001211224"
      );
      //echo "<pre>";print_r($lead_data);echo "</pre>";die;
      $create_lead = $zohoClass->createRecordModule("Leads",json_encode($lead_data),$access_token);
      //echo "<pre>";print_r($create_lead);die;
      if(isset($create_lead->data[0]->code) && $create_lead->data[0]->code=="SUCCESS")
      {
        wp_redirect(site_url()."/thank-you");
        exit();
      }else{
        if($create_lead->data[0]->code=="INVALID_DATA" && $create_lead->data[0]->details->api_name=="Email"){
          $form_error = "invalid email address";
        }else{
          $form_error = "<p style='color:red;'>".json_encode($create_lead)."</p>";
        }
      }
    }
  }
   get_header();
   global $post;

   $content = $post->post_content;
   $content = apply_filters('the_content', $content);
   $content = str_replace(']]>', ']]&gt;', $content);
   $url = wp_get_attachment_url(get_post_thumbnail_id($post->ID));

   $pref = $_GET['pref'];
   $preference = ucwords(str_replace('-',' ',$pref));
   if(in_array($pref,array('schedule-appointment-doctor','contact-doctor')) && $_GET['id'] != ''){
      $id = $_GET['id'];
      $all_details = user_details(array('id' => $id));
      $profile_img = user_details_image(array('commonname' => $all_details[0]['commonname'],'profile'=>1));
   }

   function split_name($name) {
      $name = trim($name);
      $last_name = (strpos($name, ' ') === false) ? '' : preg_replace('#.*\s([\w-]*)$#', '$1', $name);
      $first_name = trim( preg_replace('#'.$last_name.'#', '', $name ) );
      return array($first_name, $last_name);
  }
  function reCaptcha($recaptcha){
    $secret = "6LcaxdwZAAAAAP9ZW157C-ThHVT06D-LZFPx7A6a";
    $ip = $_SERVER['REMOTE_ADDR'];

    $postvars = array("secret"=>$secret, "response"=>$recaptcha, "remoteip"=>$ip);
    $url = "https://www.google.com/recaptcha/api/siteverify";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postvars);
    $data = curl_exec($ch);
    curl_close($ch);

    return json_decode($data, true);
  }
  ?>

<style type="text/css">
   form #alert_msg {
   border: 1px dashed;
   color: #cb4126;
   margin-bottom: 15px;
   text-align: center;
   background: #fff none repeat scroll 0 0;
   /*float: right;
   text-align: center;*/
   font-size: 14px;
   padding: 10px;
   }
   /*form input[type="text"]{
   width: 90%;
   float: left;
   }*/
   .form-group {
   margin-bottom: 10px!important;
   }
   .signup_form .form-control-feedback{
   right: 11px !important;
   }
   span.validator, span.indicator{
   padding-bottom: 11px;
   }
   form .help-block{ display: none !important;}
   .has-error .form-control{
   border: 2px solid #bd1a00 !important;
   }
   .has-success .form-control{
   border: 2px solid #007934 !important;
   }
   .has-error .form-control-feedback {
   color: #bd1a00 !important;
   }
   .has-success .form-control-feedback {
   color: #007934 !important;
   }
   form span.indicator,
   form span.validator {
   background-position: center center;
   line-height: 30px;
   padding-left: 20px;
   position: absolute;
   }
   /*span.validator, span.indicator{
   display: none;
   }*/
   form#signup{
    position: relative;
    text-align: left;
    margin: 25px auto 0;
    padding: 20px;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
    *zoom: 1;
    background: #286090 !important;
    border: 0px solid #b0b0b0 !important;
    max-width: 500px;
    -moz-border-radius: 30px !important;
    -webkit-border-radius: 30px !important;
    border-radius: 30px !important;
    color: #fff !important;
   }

   .sign-box1 h1.con_heading {
      float: none;
   }
   .sign_upbg label.con_label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
    font-size: 14px;
    height: unset;
}
textarea.form-control{
  resize: none;
}
.has-feedback .form-control, textarea.form-control {
    padding: 6px;
    height: auto;
    border: #979797 1px solid;
    border-radius: 4px;
    color: #000 !important;
    font-size: 14px;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
}
.reCaptcha_err, .form_err {
    padding: 8px 12px;
    background-color: #f37c7b;
    font-size: 14px;
    font-family: arial, sans-serif;
    color: #fff;
    text-align: left;
    text-decoration: none;
    -webkit-border-radius: 4px;
    -moz-border-radius: 4px;
    border-radius: 4px;
    margin-top: 10px;
}

@media screen and (max-width: 600px) {
   .doctor-profile-sec {
      padding-top: 50px !important;
   }

   .contact-page-header > .e-con-inner {
      flex-direction: column-reverse;
   }
}
</style>
<div class="container2">
   <!--div class="border1b"></div-->
</div>
<div>
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div class="doctor-profile-sec padd_top3 padd_mid_top2">
               <div class="row">
                  <div class="col-md-12">
                     <?php
                     if(!in_array($pref,array('schedule-appointment-doctor','contact-doctor'))){
                     ?>
                     <div class="default-div">
                       <div class="profile-fsat-sec mobile-padi-top">
                          <div class="clearfix"></div>
                          <div class="mar_res_top1 "></div>
                          <?php echo $content; ?>
                       </div>
                     </div>
                     <?php } else {
                       $heading = ($pref=='schedule-appointment-doctor')?'Schedule an Appointment for Free':'Contact Doctor for Free';
                      ?>
                     <div class="doctor-div">
                        <div class="profile-fsat-sec mobile-padi-top doctor-div">
                        <div class="clearfix"></div>
                        <div class="mar_res_top1 "></div>
                        <div class="h1-main mar_top1"><?php echo $heading; ?></div>


                        <div class="cont_pictlt">
                          <div class="profile-pic con_prof">
                            <?php if(!empty($profile_img)) { ?>
                               <img itemprop="image" src="<?php echo DOC_IMG_URL . 'upload/doctor/' . $profile_img[0]['img_name']; ?>" alt="<?php echo $all_details[0]['fullname']; ?>"
                                title="<?php echo $all_details[0]['fullname']; ?>">
                             <?php } else { ?>
                                <img itemprop="image" src="<?php echo STATIC_URL;?>/assets/front/images/Dayo-SmallSeal.jpg" alt="<?php echo $all_details[0]['fullname']; ?>" title="<?php echo $all_details[0]['fullname']; ?>" >
                             <?php } ?>
                          </div>
                        </div>
                        <div class="cont_pictrt">
                        <p class="search_listx mt10 mb20">Your Dentist</p>
                        <p class="search_listx mt10 mb10">
                          <?php echo $all_details[0]['fullname']; ?>
                        </p>
                        <p class="search_listx mt10">
                          <?php
                           echo $location = get_city_name($all_details[0]['city_id']).', '.get_country_name($all_details[0]['country_id']);
                          ?>
                        </p>
                        </div>
                     </div>
                     </div>
                     <?php } ?>
                     <div class="mar_res_top2"></div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-12 col-md-offset-0 text-center">
                     <article>
                        <div class="bottom_cont mar_top3 mar_res_bot mar_res_top1"><?php the_field('tagline');?></div>
                     </article>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<div id="WhyChoose" class="">
   <div class="container">
      <div class="div">
         <div title="Why Choose Dayodental?" class="review-main99 cre_full" id="whychoose"> Why Choose Dayo Dental?</div>
         <ul class="choose">
            <?php
               if( have_rows('why_choose_dayo',$post->ID) ):
               $i=1;
               while ( have_rows('why_choose_dayo') ) : the_row();
               ?>
            <li class="yea_col<?php echo $i;?>">
               <div class="h3"><?php the_sub_field('title');?></div>
               <?php the_sub_field('description');?>
            </li>
            <?php $i++; endwhile; endif; ?>
         </ul>
         <div id="getstarted_top" class="col-sm-12"><button type="button"  class="free_btn sign_upbtn ">Get started</button></div>
      </div>
   </div>
</div>


<?php get_footer(); ?>


<!-- Form Validation Script -->
<link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/formValidation.min.css">
<script src="<?php echo STATIC_URL;?>assets/front/js/bootstrap.min.js"></script>
<script src="<?php echo STATIC_URL;?>assets/front/js/formValidation.min.js"></script>
<script src="<?php echo STATIC_URL;?>assets/front/js/validation/bootstrap.min.js"></script>
<script src="https://www.google.com/recaptcha/api.js"></script>
<script type="text/javascript">
    jQuery('#getstarted_top').click(function(){
      jQuery('html, body').animate({scrollTop : 0}, 800);
      return false;
    });
    </script>

<script type="text/javascript">
   $(document).ready(function() {

    $('#signup').formValidation({
        framework: 'bootstrap',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            company: {
                validators: {
                    notEmpty: {
                        message: ' '
                    }
                }
            },
            phone: {
                validators: {
                    notEmpty: {
                        message: ' '
                    }
                }
            },
            email: {
                validators: {
                    notEmpty: {
                        message: ' '
                    },
                    emailAddress: {
                        message: ''
                    }
                }
            },
            zip: {
                validators: {
                    notEmpty: {
                        message: ' '
                    }
                }
            }

        }
        // This event will be triggered when the field doesn't pass given validator

    })
    .on('err.validator.fv', function(e, data) {
       $('#alert_msg').show();
    })
    .on('success.validator.fv', function(e, data) {
       $('#alert_msg').hide();
    });
   });
</script>




