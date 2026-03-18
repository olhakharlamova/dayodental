<?php
/*Template Name: Marketing*/
if(isset($_POST['submitbtn']))
  {
      //echo "<pre>";print_r($_POST);die;
      $uploads = wp_get_upload_dir();
      //echo "<pre>";print_r($uploads);
      require_once("/home/996390.cloudwaysapps.com/nsjfjecwuu/public_html/wp-content/uploads/zoho/config.php");
      //die('dede');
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
  function split_name($name) {
      $name = trim($name);
      $last_name = (strpos($name, ' ') === false) ? '' : preg_replace('#.*\s([\w-]*)$#', '$1', $name);
      $first_name = trim( preg_replace('#'.$last_name.'#', '', $name ) );
      return array($first_name, $last_name);
  }
get_header();

global $post;
$id = $post->ID;

//echo '<pre>';
//print_r($post);
//echo '</pre>';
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
        margin-bottom: 10px !important;
    }

    .signup_form .form-control-feedback {
        right: 11px !important;
    }

    span.validator, span.indicator {
        padding-bottom: 11px;
    }

    form .help-block {
        display: none !important;
    }

    .has-error .form-control {
        border: 2px solid #bd1a00 !important;
    }

    .has-success .form-control {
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
    #html5-watermark {
        display: none !important;
    }

    #lightbox .modal-content {
        display: inline-block;
        text-align: center;
    }

    #lightbox .close {
        opacity: 1;
        color: rgb(255, 255, 255);
        background-color: rgb(25, 25, 25);
        padding: 5px 8px;
        border-radius: 30px;
        border: 2px solid rgb(255, 255, 255);
        position: absolute;
        top: -15px;
        right: -55px;

        z-index: 1032;
    }
    .form_err {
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
</style>

<section class="container2">
    <div class="border1b"></div>
</section>
<div class="clearfix"></div>
<div class="pb30 padd_none mar_top2 mar_big_top padd_big_bot">
    <!-- start main -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 content-wrapper mar_res_bot3 " id="contactdoctor">
                <div class="row">
                    <div class="col-md-12">

                        <div class="profile-fsat-sec mar_big_top1 mar_res_top">
                            <h1 class="text_centersm mar_res_top2"><?php the_field('tag_line_title', $id); ?></h1>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-8">

                        <div class="cre_tx1 mt20 mt37">
                            <p dir="ltr"> <?php echo apply_filters("the_content", $post->post_content); ?></p>
                        </div>
                        <div class="featured_dentists under linksto mar_big_top">
                            <?php
                            if (have_rows('service_benefits_list', $id)):
                                while (have_rows('service_benefits_list', $id)) : the_row(); ?>
                                    <?php $image = get_sub_field('icon'); ?>
                                    <?php if (!empty($image)) {
                                        $image = $image['url'];
                                    } else {
                                        $image = get_template_directory_uri() . "/images/icon-1.png";
                                    } ?>
                                    <div class="featured_dentist">
                                        <div class="featured_dentist_title mb0">
                                            <div style="background: url('<?php echo $image; ?>') no-repeat scroll 0 0 transparent;"
                                                 class="icon-boxes">
                                            </div>
                                            <?php the_sub_field('title', false, false); ?>
                                        </div>
                                        <p><?php the_sub_field('details', false, false); ?></p>
                                    </div>
                                <?php endwhile;
                            endif;
                            ?>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mar_selectbox mar_big_top padd_big_top">
                            <h2 class="mar-ore color-ore white-text "></i> <?php the_field('form_title'); ?><br>
                                <small class="mar-form white-text pb30res"><?php the_field('form_content'); ?></small>
                            </h2>
                            <?php
                            if(isset($form_error)){
                              ?>
                              <div class="form_err">
                                    <p><?=$form_error?></p>
                              </div>
                              <?php
                            }
                            ?>
                            <div class="clearfix"></div>

                            <form class="signup_form" id="signup"
                                  action=""
                                  method="POST">
                                <input type="hidden" name="oid" value="00D500000007MSo"/> <input type="hidden"
                                                                                                 name="retURL"
                                                                                                 value="<?php echo LINK_URL; ?>/thank-you/"/>
                                <select class="hidden_select" id="00N50000002D6WG" style="display: none!important;"
                                        title="Signup Preference" name="preference">
                                    <option selected="selected"
                                            value="<?php echo $post->post_title; ?>"><?php echo $post->post_title; ?></option>
                                </select>
                                <select style="display: none;" hidden="hidden" id="00N50000002Df9h"
                                        name="doctor" title="Doctor">
                                    <option selected="selected" value="None">None</option>
                                </select>
                                <div class="form-group row">
                                    <div class="col-md-12 col-sm-12" id="full_name"><input type="text"
                                                                                           placeholder="Full Name"
                                                                                           class="form-control"
                                                                                           name="company" id="company">
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12 col-sm-12" id="phone_number">
                                        <input type="text" placeholder="Phone Number" class="form-control" name="phone"
                                               id="phone">
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12 col-sm-12" id="email_id">
                                        <input type="text" placeholder="Email" class="form-control" name="email"
                                               id="email">
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="form-group row">
                                    <div class=" col-md-12 col-sm-12">
                                        <textarea rows="3" class="form-control" name="description"
                                                  id="00N50000001goJL"
                                                  placeholder="Please describe your dental case..."></textarea>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <p class="input reque agree-checkbox" style="display: none;"><input id="00N50000001h0h2"
                                                                                                    type="checkbox"
                                                                                                    name="00N50000001h0h2"
                                                                                                    value="1"
                                                                                                    checked="checked"/><label
                                            class="verifyNumHidden_label" for="00N50000001h0h2">Yes, I agree to the Dayo
                                        Dental's <a
                                                onclick="window.open('http://wordpress-996390-3504739.cloudwaysapps.com/website-terms-and-conditions/','linkname','toolbar=0,status=0,scrollbars=1,screenX=1000,left=1000,screenY=50,top=50,  width=500,height=900')"
                                                href="javascript:void(0)">Term and Conditions</a></label></p>
                                <p id="parent_submit">
                                    <input class="btn free_btn btn-lg width70 yea_border" type="submit" name="submitbtn"
                                           id="btnSubmit" value="Submit"/>
                                </p>
                                <div id="alert_msg" class="1221" style="display: none;">Please provide information to
                                    all boxes marked with an <i class="glyphicon glyphicon-remove"></i></div>
                                <select id="00N500000030Hhy" name="00N500000030Hhy" title="Checked for Spam"
                                        hidden="hidden">
                                    <option value="">--None--</option>
                                    <option selected="selected" value="Yes">Yes</option>
                                </select>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>
    </div>
</div>
<nav id="navigation-menu" class="navy_bar why_marzero mer_btngn market_navi marketingpg ">
    <ul>
        <li><a href="javascript:void(0);" data-rel="#WhyChoose" data-ps="0"
               class="mobile_tabs"><?php the_field('why_choose_dayo_menu'); ?></a></li>
        <li><a href="javascript:void(0);" data-rel="#reviews" data-ps="1"
               class="mobile_tabs"><?php the_field('dayo_review_menu'); ?></a></li>
        <li><a href="javascript:void(0);" data-rel="#Documentary" data-ps="2"
               class="mobile_tabs"><?php the_field('dayo_documentry_menu'); ?></a></li>
        <li><a href="javascript:void(0);" data-rel="#Comparison" data-ps="3"
               class="mobile_tabs"><?php the_field('cost_comparision_menu'); ?></a></li>
        <li><a href="javascript:void(0);" data-rel="#Algodones" data-ps="4"
               class="mobile_tabs"><?php the_field('destinations_menu'); ?></a></li>
        <li><a href="javascript:void(0);" data-rel="#Featured" data-ps="5"
               class="mobile_tabs"><?php the_field('featured_denstists_menu'); ?></a></li>
        <li><a id="signup_gottop" data-rel="#contactdoctor" data-ps="6" href="javascript:void(0);"
               class="mobile_tabs"><?php the_field('form_menu'); ?></a></li>
    </ul>
</nav>
<div class="pb50 padd_none mar_top3 mar_res_top mar_mid_top5">
    <!-- start main -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 content-wrapper mar_res_top mar_res_bot zoko choosw" id="contactdoctor">
                <div class="mobile-section" data-ps="0"
                     data-rel="#WhyChoose"><?php the_field('why_choose_dayo_mobile_menu'); ?></div>
                <section id="WhyChoose" class="sec_bot MobileTabSection">
                    <div class="section mar_top2 mar_res_top">
                        <div title="Why Choose Dayo?" class="review-main cre_full mb20"
                             id="whychoose"><?php the_field('why_choose_dayo_title'); ?></div>
                        <ul class="choose">
                            <?php
                            if (have_rows('why_dayo')):
                                $i = 1;
                                while (have_rows('why_dayo')) : the_row(); ?>
                                    <li class="yea_col<?php echo $i; ?>">
                                        <div class="h3"><?php the_sub_field('title', false, false); ?></div>
                                        <?php the_sub_field('details', false, false); ?>
                                    </li>
                                    <?php $i++; endwhile; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </section>
                <div class="clearfix"></div>
                <section class="mar_top2 mar_res_top">
                    <div class="border1b"></div>
                </section>
                <div class="mobile-section" data-ps="1"
                     data-rel="#reviews"><?php the_field('dayo_review_mobile_menu'); ?></div>
                <section id="reviews" class="sec_bot mar_top2 mar_res_top MobileTabSection">
                    <div class="review-sec row">
                        <div title="Dayo Dental Reviews" class="review-main cre_full mb10"
                             id="dayo-dental-reviews"><?php the_field('dayo_review_title'); ?></div>
                        <?php if (have_rows('dayo_review')):
                            while (have_rows('dayo_review')) : the_row();
                                $youtube_url = get_sub_field('youtube_url');
                                $youtube_thumb = get_sub_field('youtube_thumbnail'); ?>
                                <div class="col-md-4 col-sm-4 mar_top2 mar_res_top3">
                                    <div class="benifity mb0">
                                        <div class="side-images video_deb">
                                            <a itemprop="url" href="<?php echo $youtube_url; ?>" class="wplightbox"
                                               title="" data-width="640" data-height="360">
                                                <img itemprop="image" src="<?php echo $youtube_thumb; ?>"
                                                     class="img-responsive"
                                                     alt="<?php the_sub_field('title', false, false); ?>"/>

                                                <div class="video_btn">
                                                    <img itemprop="image"
                                                         src="<?php echo STATIC_URL; ?>assets/front/images/youtube_btn.png"
                                                         alt="youtube_btn">
                                                </div>

                                            </a>
                                        </div>
                                    </div>
                                    <div class="benifity mar_top5 mar_res_bot mar_big_bot2">
                                        <h3 class="why-main mb10  text-left"><?php the_sub_field('title', false, false); ?></h3>
                                        <p class="con_subheading text-left"><?php the_sub_field('details', false, false); ?></p>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </section>
                <div class="clearfix"></div>
                <section class="price_line mar_res_top pt0 mt0">
                    <div class="border1b"></div>
                </section>
                <div class="mobile-section" data-ps="2"
                     data-rel="#Documentary"><?php the_field('dayo_documentry_mobile_menu'); ?></div>
                <section id="Documentary" class="sec_bot padd_res_top1 MobileTabSection">
                    <div class="section mar_top2 mar_res_top">
                        <div id="Documentary" class="review-main cre_full inditx mb10"
                             title="Dayo Dental Reviews"><?php the_field('dayo_documentry_title'); ?></div>
                        <?php if (have_rows('dayo_documentry')):
                            while (have_rows('dayo_documentry')) : the_row();
                                $video_url = get_sub_field('youtube_url');
                                $video_thumb = get_sub_field('youtube_thumbnail');
                                ?>
                                <div class="featured-testimonial feamer video_deb">
                                    <a itemprop="url" href="<?php echo $video_url; ?>" class="wplightbox" title=""
                                       data-width="640" data-height="360">
                                        <img itemprop="image" src="<?php echo $video_thumb; ?>" class="img-responsive"
                                             alt="<?php the_sub_field('title', false, false); ?>"/>
                                        <div class="video_btn">
                                            <img itemprop="image"
                                                 src="<?php echo STATIC_URL; ?>assets/front/images/youtube_btn.png"
                                                 alt="youtube_btn">
                                        </div>

                                    </a>
                                    <div class="review-sub text-center mar_top2">
                                        <h2><?php the_sub_field('title', false, false); ?></h2>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </section>
                <div class="clearfix"></div>
                <section class="mar_top5 mar_res_top pt0">
                    <div class="border1b"></div>
                </section>
                <div class="mobile-section" data-ps="3"
                     data-rel="#Comparison"><?php the_field('cost_comparision_mobile_menu'); ?></div>
                <section id="Comparison" class="sec_bot mar_top2 mar_res_top1 MobileTabSection mar_res_bot3">
                    <div title="Dayo Dental Reviews" class="review-main cre_full "
                         id="Comparison"><?php the_field('cost_comperision_title'); ?></div>
                    <div class="row">
                        <div class="col-sm-10 col-sm-offset-1">
                            <table cellspacing="0" cellpadding="0" border="0" class="price_page chart market_table">
                                <colgroup>
                                    <col align="left" width="300">
                                    <col align="center" width="60">
                                    <col align="center" width="150">
                                    <col align="center" width="130">
                                    <col class="cost_none" align="center" width="85">
                                </colgroup>
                                <tbody>
                                <tr class="thead marhed">
                                    <td style="text-align: left;">Common Treatments</td>
                                    <td class="dayo text-left"><img itemprop="image"
                                                                    src="<?php echo STATIC_URL; ?>assets/front/images/logo-price.png"
                                                                    alt="tablelogo"
                                                                    class="aligncenter size-full wp-image-2318"></td>
                                    <td style="text-align: left;">U.S. Price</td>
                                    <td style="text-align: left;">Savings</td>
                                    <td style="text-align: left;">% Savings</td>
                                </tr>
                                <?php if (have_rows('price_lists')):
                                    $s = 1;
                                    while (have_rows('price_lists')) : the_row(); ?>
                                        <?php
                                        $dayo_price = get_sub_field('dayo_price');
                                        $us_price = get_sub_field('us_price');
                                        $saving = $us_price - $dayo_price;
                                        ?>
                                        <tr class="<?php echo ($s % 2 == 0) ? 'blue_row' : 'white_row'; ?> marden_imp">
                                            <td class="proced"><?php the_sub_field('treatment_name'); ?></td>
                                            <td class="dayo">$<?php echo $dayo_price; ?></td>
                                            <td>$<?php echo $us_price; ?></td>
                                            <td>$<?php echo $saving; ?></td>
                                            <td><?php echo round(($saving * 100) / $us_price); ?>%</td>
                                        </tr>
                                        <?php $s++; endwhile; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                <div class="clearfix"></div>
                <section class="mar_top5 mar_res_top mar_big_top3">
                    <div class="border1b"></div>
                </section>
                <div class="mobile-section" data-ps="4"
                     data-rel="#Algodones"><?php the_field('destinations_mobile_menu'); ?></div>
                <section id="Algodones" class="sec_bot mar_top2 MobileTabSection">
                    <div class="review-main cre_full" title=""><?php the_field('destinations_title'); ?> </div>
                    <div class="row">
                        <div class="col-sm-5">
                            <?php
                            $mapimage = get_field('destinations_map');
                            if (!empty($mapimage)) {
                                $map_img = $mapimage['url'];
                                $map_alt = $mapimage['alt'];
                            } else {
                                $map_img = STATIC_URL . 'assets/images/map_se5.png';
                                $map_alt = '';
                            }
                            ?>
                            <!-- wplightbox -->
                            <a href="javascript:void(0)" class="thumbnail" data-toggle="modal" data-target="#lightbox">
                                <!-- <a href="<?php echo $map_img; ?>" class="fancybox" title=""> -->
                                <img itemprop="image" class="map-map" src="<?php echo $map_img; ?>"
                                     alt="<?php echo $map_alt; ?>">
                            </a>


                        </div>
                        <div class="col-sm-6 col-sm-offset-1">
                            <div class="profile-fsat-sec">
                                <div class="pro-contain1st mb0 mar_big_top">
                                    <div class="con-list zero_loss mb0">
                                        <h3 class="why-main mb10  text-left">
                                            <a itemprop="url" href="<?php the_permalink(); ?>">
                                                <?php the_field('location_name'); ?>
                                            </a>
                                        </h3>
                                        <ul>
                                            <?php if (have_rows('location_route')):
                                                while (have_rows('location_route')) : the_row(); ?>
                                                    <li><a itemprop="url"
                                                           href="<?php the_sub_field('url'); ?>"><?php the_sub_field('instruction'); ?></a>
                                                    </li>
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <div class="clearfix"></div>
                <section class="mar_top5 mar_res_top pt0">
                    <div class="border1b"></div>
                </section>
                <?php $doctors_email = get_post_meta($id, 'doctor_list', TRUE);
                //print_r($doctors_email);exit;

                if (!empty($doctors_email)){
                ?>
                <div class="mobile-section" data-ps="5"
                     data-rel="#Featured"><?php the_field('featured_denstists_mobile_menu'); ?></div>
                <section id="Featured" class="sec_bot MobileTabSection">
                    <div class="section mar_top2 mar_res_top algos">
                        <div title="" class="review-main cre_full"><?php the_field('featured_denstists_title'); ?></div>
                        <p class="gst_text"><?php the_field('featured_denstists_content'); ?></p>

                        <div class="mar_top3"></div>
                        <?php


                        /*foreach ($doctors_email as $doctor_email) {
                           echo '<pre>'; print_r($doctor_email); echo '</pre>';
                           $all_details = user_details(array('email' => $doctor_email['selected']));
                           echo '<pre>'; print_r($all_details); echo '</pre>';
                        }*/

                        // print_r($doctors_email);
                        foreach ($doctors_email as $doctor_email) {
                            $all_details = user_details(array('email' => $doctor_email['selected']));


                            $profile_img = user_details_image(array('commonname' => $all_details[0]['commonname'], 'profile' => 1));
                            //echo '<pre>'; print_r($all_details[0]['profile_img']); echo '</pre>';   ?>

                            <div class="">
                                <div class="list_wrap mardry">

                                    <div class="markt_list"><img itemprop="image" alt="dayodentalseal"
                                                                 src="<?php echo STATIC_URL; ?>assets/images/Dayo-SmallSeal.png">
                                    </div>

                                    <div class="side_wrap">
                                        <div class="photo">
                                            <!--<img src="http://wordpress-996390-3504739.cloudwaysapps.com/wp-content/themes/DayoDental/timthumb.php?src=http://wordpress-996390-3504739.cloudwaysapps.com/wp-content/uploads/2013/02/Carlos-Rubio-Profile-Pic.jpg&h=160&w=110" alt="Dr. Jorge Carrasco" title="Dr. Jorge Carrasco"/>-->
                                            <?php
                                            if (!empty($profile_img)) {
                                                $pic = $profile_img[0]['img_name'];
                                            } else {

                                                $pic = '';
                                            } ?>
                                            <?php if ($pic == '') { ?>
                                                <img itemprop="image"
                                                     src="<?php echo STATIC_URL; ?>/assets/front/images/Dayo-SmallSeal.jpg"
                                                     alt="<?php echo $all_details[0]['fullname']; ?>"
                                                     title="<?php echo $all_details[0]['fullname']; ?>">
                                            <?php } else { ?>
                                                <img itemprop="image"
                                                     src="<?php echo STATIC_URL . 'upload/doctor/' . $pic; ?>"
                                                     alt="<?php echo $all_details[0]['fullname']; ?>"
                                                     title="<?php echo $all_details[0]['fullname']; ?>">
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="description mar_drport">


                                        <div class="left_part">
                                            <div class="h3 doc_name">
                                                <b><?php echo $all_details[0]['fullname']; ?></b>
                                            </div>
                                            <p class="ninoa">
                                                <span>Location:</span><br/>
                                                <?php
                                                echo $location = get_city_name($all_details[0]['city_id']) . ', ' . get_country_name($all_details[0]['country_id']);
                                                ?>
                                            </p>
                                            <p class="ninoa">
                                                <span>Years of Experience:</span><br/><?php echo $all_details[0]['year_of_passing'] ?>
                                            </p>
                                            <p class="ninoa">
                                                <span>Dental Work Guarantee: </span><br/><?php echo $all_details[0]['year_of_guarantee'] ?>
                                                years</p>

                                            <?php if ($all_details[0]['language'] != '') {
                                                echo '<p class="ninoa"><span>Languages Spoken:</span><br />';
                                                $languages = json_decode($all_details[0]['language'], 1);
                                                $spoken = '';
                                                foreach ($languages as $key => $language) {
                                                    $spoken .= $language['name'] . ', ';

                                                }
                                                echo trim($spoken, ', ');
                                                echo '</p>';
                                            } ?>

                                        </div>
                                        <div class="feat_fix">
                                            <p class="ninoa mar_top2"><span>Career Highlights:</span></p>
                                            <?php $career_highlights = json_decode($all_details[0]['career_highlights']); //print_r($career_highlights); ?>
                                            <?php if (!empty($career_highlights)) { ?>
                                                <ul class="areas">
                                                    <?php foreach ($career_highlights as $career_highlight) { ?>
                                                        <li><?php echo $career_highlight; ?></li>
                                                    <?php } ?>
                                                </ul>
                                            <?php } ?>

                                            <?php /*?>
                           <p class="ninoa mar_top2"><span>Areas of Expertise:</span></p>
                           <?php if (!empty($doctor_email['expertise'])) { ?>
                           <ul class="areas">
                              <?php 
                              $text = explode ("\n", $doctor_email['expertise']);
                              foreach ($text as $line) { ?>
                              <li><?php echo $line; ?></li>
                              <?php } ?>
                           </ul>
                           <?php } ?>
                           <?php */ ?>

                                        </div>
                                    </div>
                                    <div class="seal"><img itemprop="image"
                                                           src="<?php echo STATIC_URL; ?>assets/images/Dayo-SmallSeal.png"
                                                           alt="dayodentalseal"/></div>
                                </div>
                            </div>
                            <!--list_wrap mardry-->


                        <?php }
                        } ?>
                    </div>
                    <div class="col-md-12 mar_top5 mar_res_top3 mar_res_bot3">
                        <div class="whoisd-con">
                            <h2 class="h1-main text-center"><?php the_field('last_impresion_line_title'); ?></h2>
                            <p class="whoisd_text txtmini"><?php the_field('last_impression_content'); ?>

                            </p>
                            <p id="getstarted_top" class="text-center mar_top3 padd_res_bot2"><a itemprop="url"
                                                                                                 href="<?php the_field('get_started_link'); ?>"
                                                                                                 class="button mar-now">Get
                                    Started Now!</a></p>
                        </div>
                    </div>
            </div>
            </section>
        </div>
    </div>
</div>
</div>


<!-- Map Lightbox -->
<div id="lightbox" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <button type="button" class="close hidden" data-dismiss="modal" aria-hidden="true">×</button>
        <div class="modal-content">
            <div class="modal-body">
                <img itemprop="image" src="" alt=""/>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>


<!-- Map Lightbox -->
<script type="text/javascript">
    $(document).ready(function () {
        var $lightbox = $('#lightbox');

        $('[data-target="#lightbox"]').on('click', function (event) {
            var $img = $(this).find('img'),
                src = $img.attr('src'),
                alt = $img.attr('alt'),
                css = {
                    'maxWidth': $(window).width() - 100,
                    'maxHeight': $(window).height() - 100
                };

            $lightbox.find('.close').addClass('hidden');
            $lightbox.find('img').attr('src', src);
            $lightbox.find('img').attr('alt', alt);
            $lightbox.find('img').css(css);
        });

        $lightbox.on('shown.bs.modal', function (e) {
            var $img = $lightbox.find('img');

            $lightbox.find('.modal-dialog').css({'width': $img.width()});
            $lightbox.find('.close').removeClass('hidden');
        });
    });
</script>


<!-- Form Validation Script -->
<link rel="stylesheet" href="<?php echo STATIC_URL; ?>assets/front/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo STATIC_URL; ?>assets/front/css/formValidation.min.css">
<script src="<?php echo STATIC_URL; ?>assets/front/js/bootstrap.min.js"></script>
<script src="<?php echo STATIC_URL; ?>assets/front/js/formValidation.min.js"></script>
<script src="<?php echo STATIC_URL; ?>assets/front/js/validation/bootstrap.min.js"></script>

<script type="text/javascript">
    $(document).ready(function () {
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
            .on('err.validator.fv', function (e, data) {
                $('#alert_msg').show();
            })
            .on('success.validator.fv', function (e, data) {
                $('#alert_msg').hide();
            });
    });
</script>

<script type="text/javascript">
    jQuery('#getstarted_top').click(function () {
        jQuery('html, body').animate(
            {scrollTop: 0},
            800,
            function () {
                $(".mar_selectbox").css({"border": "3px solid #ea7b23"});
            }
        );
        return false;
    });
</script>

<script type="text/javascript">
    jQuery('#signup_gottop').click(function () {
        jQuery('html, body').animate(
            {scrollTop: 0},
            800,
            function () {
                $(".mar_selectbox").css({"border": "3px solid #ea7b23"});
            }
        );
        return false;
    });
</script>

<script type="text/javascript">
    $(document).on("scrollstop", function () {
        alert("Stopped scrolling!");
    });
</script>
