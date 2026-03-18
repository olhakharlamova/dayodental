<?php
/**
 * The Header for our theme
 *
 * Displays all of the <head> section and everything up till <div id="main">
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
?><!DOCTYPE html>
<!--[if IE 7]>
<html class="ie ie7" <?php language_attributes(); ?>>
<![endif]-->
<!--[if IE 8]>
<html class="ie ie8" <?php language_attributes(); ?>>
<![endif]-->
<!--[if !(IE 7) & !(IE 8)]><!-->
<html <?php language_attributes(); ?>>
<!--<![endif]-->
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<meta http-equiv=”X-UA-Compatible” content=”IE=edge”>
	<title><?php wp_title( '|', true, 'right' ); ?></title>
  <link href="<?php echo STATIC_URL;?>assets/dayo_favicon.ico" rel="shortcut icon">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">

	<?php wp_head(); ?>
		<?php //require ( 'assets/scripts/viewport.php' ); ?>
    
		<link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/bootstrap.css" type="text/css" media="screen" />
    <!-- 
		<link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/bootstrap.min.css" type="text/css" media="screen" />
     -->
		<link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/style.css" type="text/css" media="screen" />
		<link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/datetimepicker.css" type="text/css" media="screen" />
		<link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/custom.css" type="text/css" media="screen" />
		<link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/portfolio.css" type="text/css" media="screen" />



	    <link type="text/css" rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/fonts.css">
      <link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/styles.css">
	   
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
	    
	    <link href="<?php echo STATIC_URL;?>assets/front/owl-carousel/owl.carousel.css" rel="stylesheet">
	    <link href="<?php echo STATIC_URL;?>assets/front/owl-carousel/owl.theme.css" rel="stylesheet">
      <link href="<?php echo STATIC_URL;?>assets/front/css/date-style.css" rel="stylesheet" type="text/css" />
      
      <link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/gallery.css">

       
       <?php 
      /* print "<pre>";
       print_r($_SERVER);
       print "</pre>";*/
       $url = explode('/',$_SERVER['REQUEST_URI']);

      if($_SERVER['HTTP_HOST']=='beta3.dayodental.com'){
       $page  = @$url[1];
       $child = @$url[2];
      }else{
       $page  = @$url[3];
       $child = @$url[4];
      }
     
       if($page != '' && $child != 'cancun'){ ?>      
       <link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/doctor-profile.css" type="text/css" media="screen" />
       <?php } ?>

       <link type="text/css" rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/agresponsive.css">

      

		
</head>
	<header id="header">
         <div class="header <?php if(in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','contact-dayo-dental','marketing'))){ echo 'mar_ng'; }?>">
            <div class="container">
               <div class="row">
                 
                  <div class="col-md-4 col-sm-4 col-xs-0 ">
                     <div class="logo hidden-xs <?php if(in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','contact-dayo-dental','marketing'))){ echo 'mar_tp conlogo'; }?>">
                        <a href="<?php echo site_url();?>"><img src="<?php echo STATIC_URL;?>assets/front/images/logo.png" alt="logo" titel=""/></a>
                        <div class="text <?php if(in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','contact-dayo-dental','marketing'))){ echo 'con_textp'; }?>"><span class="hidden-xs">Trusted Dentistry In Mexico</span></div>

                     </div>
                     <div class="hidden-md hidden-sm hidden-lg logo-small-head">
                      <a href="<?php echo site_url();?>" ><img src="<?php echo STATIC_URL;?>assets/front/images/logo-small.png" alt="logo" titel=""/></a>
                      
                    </div>

                  </div>
                  <div class="col-md-7 col-sm-8 col-xs-12 col-md-offset-1">

                     <div class="right-top-sec hidden-xs">
                        <div class="row">
                           <div class="col-md-9 col-sm-9 col-xs-6 pull-right">
                              <p class="call-us-text p0 m0">Questions? Give us a call:
                              <span class="headeing-copy p0 m0">1-877-987-3296</span></p>
                           </div>
                           
                        </div>
                     </div>


                     <?php if(!in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','contact-dayo-dental','marketing'))){?>
                     <div id='cssmenu' >

                     
                        <ul id='menucontainer' >

                        
                          <!--<div class="clearfix"></div>-->

                          <div class="bg_covercss" >
                          
                           <li class='has-coll'>
                           	  <a href="<?php echo site_url('/find-mexico-dentists/');?>" ><img src="<?php echo STATIC_URL;?>assets/front/images/menu-man.png"/><span>Find</span> <br><p> a dentist</p></a>
                           	  
                           </li>
                           <li class=' has-sub has-coll'>
                              <a <?php if(in_array($page,array('what-is-dayo-dental','advisor-and-advocate','how-dayo-dental-works','dental-tourism-company','dayoblog','blog','in-the-news','reviews-dentists-in-mexico','faq')) || in_array($page,array('trusted-dentists','truly-affordable','convenient-experience','optional-transportation'))){ echo 'class="active"';} ?> href='<?php echo site_url('/what-is-dayo-dental/');?>' ><img src="<?php echo STATIC_URL;?>assets/front/images/menu-smile.png"/><span>How</span> <br><p> we help you</p></a>
                              <ul>

                                 <li>
                                    <div class="submenu-total">
                                       <div class="submenu-total-part submenu-total-line">
                                          
                                          <p><a href='<?php echo site_url('/what-is-dayo-dental/');?>'>What is Dayo Dental?</a></p>
                                          <p><a href='<?php echo site_url('/how-dayo-dental-works/trusted-dentists/');?>'>Trusted Dentists</a></p>
                                          <p><a href='<?php echo site_url('/how-dayo-dental-works/truly-affordable/');?>'>Truly Affordable</a></p>
                                          <p><a href='<?php echo site_url('/how-dayo-dental-works/convenient-experience/');?>'>Convenient Experience</a></p>
                                          <p><a href='<?php echo site_url('/advisor-and-advocate/');?>'>Advisor and Advocate</a></p>
                                          <br>
                                          <p><a href='<?php echo site_url('/how-dayo-dental-works/');?>'>How Dayo Dental Works</a></p>
                                          <p><a href='<?php echo site_url('/how-dayo-dental-works/optional-transportation/');?>'>Optional Transportation</a></p>
                                       </div>
                                       <div class="submenu-total-part">
                                          
                                          <p><a href="<?php echo site_url('/dental-tourism-company/');?>">About Dayo Dental</a></p>
                                          <p><a href='<?php echo site_url('/blog/');?>'>Blog</a></p>
                                          <p><a href='<?php echo site_url('/in-the-news/');?>'>In the news</a></p>
                                          <p><a href='<?php echo site_url('/reviews-dentists-in-mexico/');?>'>Reviews </a></p>
                                          <p><a href='<?php echo site_url('/faq/');?>'>FAQ</a></p>
                                       </div>
                                    </div>
                                 </li>
                              </ul>
                           </li>
                           <li class=' has-coll'>
                              <a <?php if(in_array($page,array('destinations','destinations-map'))){ echo 'class="active"';} ?> href="<?php echo site_url('/destinations/');?>"><img src="<?php echo STATIC_URL;?>assets/front/images/menu-location.png"/><span>Explore</span> <br><p> Mexico Dentistry</p></a>
                              
                           </li>

                           <hr>
                          
                                  <a href="<?php echo site_url('/contact-dayo-dental/');?>" class="btn btn-primary mb10 ml10 mb10 btn-lg pull-left  hidden-md hidden-sm  hidden-lg mar_res_top2 ml_res   get_started_btn">Get started</a>
                                  

                              </div>
                        </ul>




                     </div>





                              <a class="btn btn-primary btn-lg pull-right ban_ht mar_top1" href="<?php echo site_url('/contact-dayo-dental/');?>">Get started</a>
                          
                     <?php } ?>          
                  </div>
               </div>
            </div>
            <div class="bottom-div-f">
            <div class="mobile-display hidden-md  hidden-lg hidden-xs phone-number-s">
                      <div class="floating-inquiry clearfix">
                        <a class="first-text general-inquiry-button" href="javascript:void(0)">Contact DAYO DENTAL Team</a>
                        <a href="mailto:caredayo@dental.com"><i class="fa fa-envelope"></i></a>
                        <span></span>
                        <a href="tel:1-877-987-3296"><i class="fa fa-phone"></i></a>
                      </div>


            </div>
          </div>
          </div>
      </header>
      


	<div id="fb-root"></div>
	<script>(function(d, s, id) {
	  var js, fjs = d.getElementsByTagName(s)[0];
	  if (d.getElementById(id)) return;
	  js = d.createElement(s); js.id = id;
	  js.src = "//connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.3";
	  fjs.parentNode.insertBefore(js, fjs);
	}(document, 'script', 'facebook-jssdk'));</script>
	
	<!-- Place this tag after the last +1 button tag. -->
	<script type="text/javascript">
	  (function() {
	    var po = document.createElement('script'); po.type = 'text/javascript'; po.async = true;
	    po.src = 'https://apis.google.com/js/platform.js';
	    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);
	  })();
	</script>
	
	<script>window.twttr = (function(d, s, id) {
	  var js, fjs = d.getElementsByTagName(s)[0],
	    t = window.twttr || {};
	  if (d.getElementById(id)) return t;
	  js = d.createElement(s);
	  js.id = id;
	  js.src = "https://platform.twitter.com/widgets.js";
	  fjs.parentNode.insertBefore(js, fjs);
	 
	  t._e = [];
	  t.ready = function(f) {
	    t._e.push(f);
	  };
	 
	  return t;
	}(document, "script", "twitter-wjs"));
	</script>

 