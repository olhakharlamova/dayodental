<?php
/**
 * Template Name: Old Contact Us Page
 */
get_header(); 
global $post;

$content = $post->post_content;
$content = apply_filters('the_content', $content);
$content = str_replace(']]>', ']]&gt;', $content);
$url = wp_get_attachment_url(get_post_thumbnail_id($post->ID));
?>
      <section class="container2">
         <div class="border1b"></div>

      </section>
<section>
 <div class="container">
<div class="row">
   <div class="col-md-12">

      <div class="doctor-profile-sec padd_top0">
         <div class="row">

          <div class="col-md-6 sign_spel">
              <div class="select-box1 mb5 mt0 p15">
                <div class="row">
                  <div class="col-md-9 col-sm-9">
              <a class="btn btn-primary btn-lg" href="tel:1-877-987-3296"><i class="fa fa-phone"></i> Call us now! 877-987-3296</a> <span class="yea_or">Or..</span>
            </div>
            
             <!-- <div class="col-md-3 col-sm-3">
              <h2 class="headeing-copy p0 mb0 mt15 colr-white1 text-center line-height-20px">or... </h2>
            </div> -->
          </div>
        </div>
                
                
                  <div class="clearfix"></div>
               
                  <div class="sign-box1 colr-white sign_upbg">
                        <!-- text-center -->
                        <h1 class="con_head h1-main con_heading contact_doc mt0 pt0 pb0 mb20"> Send us a message <small class="small-heade-form">Dayo will contact you shortly.</small></h1>
                        <div class="clearfix"></div>
                        <form class="signup_form" id="signup" action="https://www.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8" method="POST">
                           <input type="hidden" name="oid" value="00D500000007MSo" /> <input type="hidden" name="retURL" value="<?php echo site_url('/thank-you/'); ?>" />
                           <select class="hidden_select" id="00N50000002D6WG" style="display: none!important;" title="Signup Preference" name="00N50000002D6WG">
                              <option selected="selected" value="All on 4">All on 4</option>
                           </select>
                           <select style="display: none;" hidden="hidden" id="00N50000002Df9h" name="00N50000002Df9h" title="Doctor">
                              <option selected="selected" value="None">None</option>
                           </select>
                           <div class="form-group row">
                              <div class=" control-label col-md-4 col-sm-5 call-label"><label for="usr" class=" con_label">Full Name:</label></div>
                              <div class=" col-md-8 col-sm-7" id="full_name"><input type="text" placeholder="Full Name" class="form-control" name="company" id="company">
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="form-group row">
                              <div class=" control-label col-md-4 col-sm-5 call-label"><label for="usr" class="con_label">Phone Number:</label></div>
                              <div class=" col-md-8 col-sm-7" id="phone_number">
                                 <input type="text" placeholder="Phone Number" class="form-control" name="phone" id="phone">
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="form-group row">
                              <div class=" control-label col-md-4 col-sm-5 call-label"><label for="usr" class="con_label">Email:</label></div>
                              <div class=" col-md-8 col-sm-7" id="email_id">
                                 <input type="text" placeholder="Email" class="form-control" name="email" id="email">
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="form-group row">
                              <div class=" control-label col-md-4 col-sm-5 call-label"><label for="usr" class="con_label">Zip Code:</label></div>
                              <div class=" col-md-8 col-sm-7" id="zip_code">
                                 <input type="text" placeholder="Zip Code" class="form-control" name="zip" id="zip">
                              </div>
                              <div class="clearfix"></div>
                           </div>
                           <div class="form-group row">
                              <div class=" col-md-12 col-sm-12"><label for="comment" class="con_label">Please describe your dental case...</label>
                                 <textarea rows="4" class="form-control" name="00N50000001goJL" id="00N50000001goJL"></textarea>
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

            
             

           
<div class="col-md-6 col-md-offset-0">
               
               


            <div class="profile-fsat-sec mobile-padi-top ">
               <div class="clearfix"></div>
               <div class="mar_res_top3"></div>
               <?php echo $content; ?>
            </div>

            <div class="mar_res_top3"></div>
            <div class="right_side ">
                <h2 class="h2-main">Dayo Featured In: </h2>
              <div class="row">
                 <?php 
                 if(have_rows('client_logos',$post->ID)):
                 while(have_rows('client_logos',$post->ID)): the_row();
                 ?>
                <div class="col-md-4 col-sm-3 col-xs-6">
                  <img src="<?php the_sub_field('logo'); ?>" alt="" titel="" class="img-responsive mb15"/>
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
                        <div class="bottom_cont mar_res_bot1 mar_res_top1">We'll make it easy for you to get Safe, Affordable, and Superior dental care in Mexico</div>
                     </article>
                
                  
                
                  
               </div>
           
            </div>
         </div>
      </div>
   </div>
</div>
</section>

 <section id="WhyChoose" class="">

    <div class="container">
               
               <div class="section">
               <div title="Why Choose Dayo?" class="review-main cre_full" id="whychoose">Why Choose Dayo?</div>
                  <ul class="choose">
                     <li class="yea_col1"><div class="h3">5-Year Guarantee</div>You receive a 5-year Peace of Mind Guarantee from the Algodones dentists. As a Dayo client, you protect your health investment.</li>

                     <li><div class="h3">Our Service is Free</div>Dayo’s service is free to you from start to finish. No commitment, no cost. Let us explore what Dayo can do for you.</li>

                     <li class="yea_col2"><div class="h3">Preferred Pricing</div>You pay a lower price than what the dentists normally charge.  You get discounts up to 7%.  Price shopping? With Dayo, you get both elite dentist and the best price.</li>

                     <li class="yea_col3"><div class="h3">Patient Advocate</div>We help you manage your dental care. Dayo tracks your dental case from start to finish. We even help you resolve any issues you may have.</li>

                     <li class="yea_col2"><div class="h3">Pre-Screened Dentists</div>We’ve done the pre-screening for you, and selected only the top 5% dentists. Dentist are pre-qualified for experience, up-to-date training, and safety and infection control practices.</li>

                     <li class="yea_col4"><div class="h3">Zero-Mistake Policy</div>Any dentist that receives 3 major and verifiable complaints is removed from the network. Dayo takes your guesswork out of finding a dentist you can trust.</li>
                  </ul>

                  <div class="col-sm-12"><button type="button" class="free_btn sign_upbtn ">Get started</button></div>
                </div>
    </div>
            </section>
<!-- Form Validation Script -->
<link rel="stylesheet" href="<?php echo get_template_directory_uri()?>/css/bootstrap.min.css"> 
<link rel="stylesheet" href="<?php echo get_template_directory_uri()?>/css/formValidation.min.css">
<script src="<?php echo get_template_directory_uri()?>/js/bootstrap.min.js"></script>
<script src="<?php echo get_template_directory_uri()?>/js/formValidation.min.js"></script>
<script src="<?php echo get_template_directory_uri()?>/js/validation/bootstrap.min.js"></script> 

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
<?php get_footer(); ?>