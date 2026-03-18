<?php
   /**
    * Template Name: Contact Us Page
    */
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
                  <div class="col-md-6 col-sm-6 sign_spel">
                     <div class="select-box1 mb5 mt0 p15 mar_res_top3">
                        <div class="row">
                           <div class="col-md-9 col-sm-9">
                              <a class="btn btn-primary btn-lg" href="tel:1-877-987-3296"><i class="fa fa-phone"></i> Call us now! 877-987-3296</a> <span class="yea_or">or..</span>
                           </div>
                           <!-- <div class="col-md-3 col-sm-3">
                              <h2 class="headeing-copy p0 mb0 mt15 colr-white1 text-center line-height-20px">or... </h2>
                              </div> -->
                        </div>
                     </div>
                     <div class="clearfix"></div>
                     <div class="sign-box1 colr-white sign_upbg">
                        <!-- text-center -->
                        <h1 class="con_head h1-main con_heading contact_doc mt0 pt0 pb0 mb20"> Send us a message <small class="small-heade-form">Dayo Dental will contact you shortly.</small></h1>
                        <div class="clearfix"></div>
                        <form class="signup_form" id="signup" action="https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8" method="POST">
                           <input type="hidden" name="oid" value="00D500000007MSo" /> <input type="hidden" name="retURL" value="<?php echo LINK_URL;  ?>/thank-you/" />
                           <select class="hidden_select" id="00N50000002D6WG" style="display: none!important;" title="Signup Preference" name="00N50000002D6WG">
                              <option selected="selected" value="<?php echo $preference; ?>"><?php echo $preference; ?></option>
                           </select>
                           <select style="display: none;" hidden="hidden" id="00N50000002Df9h" name="00N50000002Df9h" title="Doctor">
                              <?php if(in_array($pref,array('schedule-appointment-doctor','contact-doctor'))){?>
                              <option selected="selected" value="<?php echo $all_details[0]['fullname']; ?>"><?php echo $all_details[0]['fullname']; ?></option>
                              <?php } else {?>
                              <option selected="selected" value="None">None</option>
                              <?php } ?>
                           </select>
                           <div class="form-group row">
                              <div class=" control-label col-md-4 col-sm-4 call-label"><label for="usr" class=" con_label">Full Name:</label></div>
                              <div class=" col-md-8 col-sm-8" id="full_name"><input type="text" placeholder="Full Name" class="form-control" name="company" id="company">
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="form-group row">
                              <div class=" control-label col-md-4 col-sm-4 call-label"><label for="usr" class="con_label">Phone Number:</label></div>
                              <div class=" col-md-8 col-sm-8" id="phone_number">
                                 <input type="text" placeholder="Phone Number" class="form-control" name="phone" id="phone">
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="form-group row">
                              <div class=" control-label col-md-4 col-sm-4 call-label"><label for="usr" class="con_label">Email:</label></div>
                              <div class=" col-md-8 col-sm-8" id="email_id">
                                 <input type="text" placeholder="Email" class="form-control" name="email" id="email">
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="form-group row">
                              <div class=" control-label col-md-4 col-sm-4 call-label"><label for="usr" class="con_label">Zip Code:</label></div>
                              <div class=" col-md-8 col-sm-8" id="zip_code">
                                 <input type="text" placeholder="Zip Code" class="form-control" name="zip" id="zip">
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="form-group row">
                              <div class=" col-md-12 col-sm-12"><label for="comment" class="con_label">Please describe your dental case...</label>
                                 <textarea rows="3" class="form-control" name="00N50000001goJL" id="00N50000001goJL"></textarea>
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <p class="input reque agree-checkbox" style="display: none;"><input id="00N50000001h0h2" type="checkbox" name="00N50000001h0h2" value="1" checked="checked"/><label class="verifyNumHidden_label" for="00N50000001h0h2">Yes, I agree to the Dayo Dental's <a onclick="window.open('http://wordpress-996390-3504739.cloudwaysapps.com/website-terms-and-conditions/','linkname','toolbar=0,status=0,scrollbars=1,screenX=1000,left=1000,screenY=50,top=50,  width=500,height=900')" href="javascript:void(0)">Term and Conditions</a></label></p>
                           <p id="parent_submit">
                              <input class="btn free_btn btn-lg width70 yea_border" type="submit" name="submitbtn" id="btnSubmit" value="Talk to Dayo Dental" />
                           </p>
                           <div id="alert_msg" class="1221" style="display: none;">Please provide information to all boxes marked with an <i class="glyphicon glyphicon-remove"></i></div>
                           <select  id="00N500000030Hhy" name="00N500000030Hhy" title="Checked for Spam" hidden="hidden">
                              <option value="">--None--</option>
                              <option selected="selected" value="Yes">Yes</option>
                           </select>
                        </form>
                     </div>
                     <!--<div class="msg-icon"><i class="fa fa-envelope"></i></div>-->
                  </div>
                  <div class="col-md-6 col-sm-6 col-md-offset-0">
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
                     <div class="right_side ">
                        <h2 class="h2-main mb10">Dayo Dental Featured In: </h2>
                        <div class="row">
                           <?php 
                              if(have_rows('client_logos',$post->ID)):
                              while(have_rows('client_logos',$post->ID)): the_row();
                              $logo = get_sub_field('logo',$post->ID);
                              ?>
                           <div class="col-md-4 col-sm-3 col-xs-6">
                              <img itemprop="image" class="img-responsive mb15" alt="<?php echo $logo['alt']; ?>" src="<?php echo $logo['url']; ?>"/>
                           </div>
                           <?php 
                              endwhile;
                              endif;
                              ?>
                        </div>
                     </div>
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




