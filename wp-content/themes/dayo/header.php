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
<script src="https://cdn.pagesense.io/js/dayodental/0286ef25a39f40389381eaf17fc8a408.js"></script>
 <!--script type="application/ld+json">
    {
       "@context": "http://schema.org/",
           "@type" :  "Organization",
             "Name" :  "DayoDental",
             "AlternateName" :  "Dayo Global Medical Network",
             "url" :  "https://s3-us-west-2.amazonaws.com/livedentaldec/assets/front/images/logo.png",
             
             "contactPoint"  : 
     [
       {   "@type" : "ContactPoint",
           "telephone" : +1-877-987-3296",
           "contactType" : "customer service",
           "areaServed" : "US"
      } 
     ]
             "email" :  "ron.vinluan@dayodental.com",
             "url" :  "http://wordpress-996390-3504739.cloudwaysapps.com/",
             "description" :  "[Dayo Dental connects you to an exclusive network of top dental practitioners in Mexico. All dentists  are pre-vetted screened to uphold United States ADA ® safety practices, so you can receive trusted, superior and affordable dental care – and our service is free!]"
      }
  </script-->

<!--  Mobile viewport scale -->

	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<meta http-equiv=”X-UA-Compatible” content=”IE=edge”>
  <meta name="google-site-verification" content="xrkSJViXwBtYXphVh1V7GOoDIIiB9Et9XrWzV1pIHKg" />
	<title><?php wp_title( '|', true, 'right' ); ?></title>
  <link href="<?php echo STATIC_URL;?>assets/dayo_favicon.ico" rel="shortcut icon">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<?php wp_head(); ?>
		<?php //require ( 'assets/scripts/viewport.php' ); ?>
       <?php 
      /* print "<pre>";
       print_r($_SERVER);
       print "</pre>";*/
      $domain = defined('MY_DOMAIN') ? MY_DOMAIN : 'dayodental.com';
       // Ensure $url is an array
      $url = isset($url) && is_array($url) ? $url : [];

      // Determine host safely
      $host = $_SERVER['HTTP_HOST'] ?? '';


      if ($host === $domain){
       $page  = @$url[1];
       $child = @$url[2];
      }else{
       $page  = @$url[3];
       $child = @$url[4];
      }
     
       if($page != '' && $child != 'cancun'){ ?>      
       <link rel="stylesheet" href="<?php echo STATIC_URL;?>assets/front/css/doctor-profile.css" type="text/css" media="screen" />
       <?php } ?>

       <!-- Google Tag Manager -->
      <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-PZQVTJ8');</script>
      <!-- End Google Tag Manager -->

      <!-- Google Analytics Code Starts -->
      <script>
        var site_url_page='<?php echo $page;  ?>';
      </script>
      <!-- Google Analytics Code Ends -->


      <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

<style type="text/css">
.comment_area {
    display: none;
}
</style>
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-5747601-1', 'auto');
  ga('send', 'pageview');

</script>
<script type="text/javascript">var _kmq = _kmq || [];
var _kmk = _kmk || 'a186f6d76b9dd0c82e0d7bf514983cb5fdc54d15';
function _kms(u){
  setTimeout(function(){
    var d = document, f = d.getElementsByTagName('script')[0],
    s = d.createElement('script');
    s.type = 'text/javascript'; s.async = true; s.src = u;
    f.parentNode.insertBefore(s, f);
  }, 1);
}
_kms('//i.kissmetrics.io/i.js');
_kms('//scripts.kissmetrics.io/' + _kmk + '.2.js');
</script>
</head>
<body>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PZQVTJ8"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->

<!-- Blog social counters -->
<!-- <div id="fb-root"></div>
  <script>(function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = "//connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.7&appId=200016533495678";
    fjs.parentNode.insertBefore(js, fjs);
  }(document, 'script', 'facebook-jssdk'));</script> -->
  
  <!-- Place this tag after the last +1 button tag. -->
  <!-- <script type="text/javascript">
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
  </script> -->
<!-- Blog social counters -->

	<header id="header">
         <div class="header <?php if(in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','lpda-implant-dentures-us-canada-mexico','contact-dayo-dental','marketing'))){ echo 'mar_ng'; }?>">
            <div class="container">
               <div class="row">
                 
                  <div class="col-md-4 col-sm-4 col-xs-0 ">
                     <div class="logo hidden-xs <?php if(in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','lpda-implant-dentures-us-canada-mexico','contact-dayo-dental','marketing'))){ echo 'mar_tp conlogo'; }?>">
                        <a href="<?php echo LINK_URL;?>"><img src="<?php echo STATIC_URL;?>assets/front/images/logo.webp" alt="logo" titel="" width="800" height="151"/></a>
                        <div class="text <?php if(in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','lpda-implant-dentures-us-canada-mexico','contact-dayo-dental','marketing'))){ echo 'con_textp'; }?>"><span class="hidden-xs">Trusted Dentistry In Mexico</span></div>

                     </div>
                     <div class="hidden-md hidden-sm hidden-lg logo-small-head">
                      <a href="<?php echo LINK_URL;?>" ><img src="<?php echo STATIC_URL;?>assets/front/images/logo-small.webp" alt="logo" titel="" width="150" height="39"/></a>
                      
                    </div>

                  </div>
                  <div class="col-md-7 col-sm-8 col-xs-12 col-md-offset-1">

                     <div class="right-top-sec hidden-xs">
                        <div class="row">
                           <div class="col-md-9 col-sm-12 col-xs-6 pull-right">
                             <?php if(in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','lpda-implant-dentures-us-canada-mexico','contact-dayo-dental','marketing'))){ ?>
                              <p class="call-us-text p0 m0">Questions? Call us: 
                              <span itemprop="telephone" class="headeing-copy p0 m0">877-987-3296</span></p>
                              <?php } else { ?>
                              <p class="call-us-text p0 m0">Questions? Give us a call:
                              <span itemprop="telephone" class="headeing-copy p0 m0"><!--a href="tel:0018779873296" title="Give us a call" data-id="call-cta"--><i class="fa fa-phone"></i> 1-877-987-3296<!--/a--></span></p> 
                              <?php } ?>
                           </div>
                           
                        </div>
                     </div>


                     <?php if(!in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','lpda-implant-dentures-us-canada-mexico','contact-dayo-dental','marketing'))){?>
                     <div id='cssmenu' >

                     
                        <ul id='menucontainer' >

                        
                          <!--<div class="clearfix"></div>-->

                          <div class="bg_covercss" >
                          
                           <li class='has-coll'>
                           	  <a href="<?php echo LINK_URL.'/mexico-dental-price-list/';?>" ><img src="<?php echo STATIC_URL;?>assets/front/images/menu-man.webp"/><span>Sample</span> <br><p> Price List</p></a>
                           	  
                           </li>
                           <li class=' has-sub has-coll'>
                              <a <?php if(in_array($page,array('what-is-dayo-dental','advisor-and-advocate','how-dayo-dental-works','dental-tourism-company','dayoblog','blog','in-the-news','reviews-dentists-in-mexico','faq')) || in_array($page,array('trusted-dentists','truly-affordable','convenient-experience','optional-transportation'))){ echo 'class="active"';} ?> href='<?php echo LINK_URL.'/what-is-dayo-dental/';?>' ><img src="<?php echo STATIC_URL;?>assets/front/images/menu-smile.webp"/><span>How</span> <br><p> we help you</p></a>
                              <ul>

                                 <li>
                                    <div class="submenu-total">
                                       <div class="submenu-total-part submenu-total-line">
                                          
                                          <p><a href='<?php echo LINK_URL.'/what-is-dayo-dental/';?>'>What is Dayo Dental?</a></p>
                                          <p><a href='<?php echo LINK_URL.'/how-dayo-dental-works/trusted-dentists/';?>'>Trusted Dentists</a></p>
                                          <p><a href='<?php echo LINK_URL.'/how-dayo-dental-works/truly-affordable/';?>'>Truly Affordable</a></p>
                                          <p><a href='<?php echo LINK_URL.'/how-dayo-dental-works/convenient-experience/';?>'>Convenient Experience</a></p>
                                          <p><a href='<?php echo LINK_URL.'/advisor-and-advocate/';?>'>Advisor and Advocate</a></p>
                                          <br>
                                          <p><a href='<?php echo LINK_URL.'/how-dayo-dental-works/';?>'>How Dayo Dental Works</a></p>
                                       </div>
                                       <div class="submenu-total-part">
                                           <p><a href="<?php echo LINK_URL.'/find-mexico-dentists/';?>">Find a Dentist</a></p>
                                          <p><a href="<?php echo LINK_URL.'/dental-tourism-company/';?>">About Dayo Dental</a></p>
                                          <p><a href='<?php echo LINK_URL.'/blog/';?>'>Articles</a></p>
                                          <p><a href='<?php echo LINK_URL.'/in-the-news/';?>'>In the news</a></p>
                                          <p><a href='<?php echo LINK_URL.'/reviews-dentists-in-mexico/';?>'>Reviews </a></p>
                                          <p><a href='<?php echo LINK_URL.'/faq/';?>'>FAQ</a></p>
                                       </div>
                                    </div>
                                 </li>
                              </ul>
                           </li>
                           <li class=' has-coll'>
                              <a <?php if(in_array($page,array('destinations','destinations-map'))){ echo 'class="active"';} ?> href="<?php echo LINK_URL.'/destinations/';?>"><img src="<?php echo STATIC_URL;?>assets/front/images/menu-location.webp"/><span>Explore</span> <br><p> Mexico Dentistry</p></a>
                              
                           </li>

                           <hr>
                          
                                  <a data-id="get-started" href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=get-started-dayo';?>" class="btn btn-primary mb10 ml10 mb10 btn-lg pull-left  hidden-md hidden-sm  hidden-lg mar_res_top2 ml_res   get_started_btn">Get started</a>
                                  

                              </div>
                        </ul>




                     </div>





                              <a data-id="get-started" class="btn btn-primary btn-lg pull-right ban_ht mar_top1" href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=get-started-dayo';?>">Get started</a>
                          
                     <?php } ?>          
                  </div>
               </div>
            </div>
            <div class="bottom-div-f">
            <div class="mobile-display hidden-md  hidden-lg hidden-xs phone-number-s">
              <div class="floating-inquiry clearfix">
            <a class="first-text general-inquiry-button" href="tel:1-877-987-3296">Call Dayo Dental 877-987-3296&nbsp;&nbsp;<i class="fa fa-phone pull-right"></i></a>
                <a href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=get-started-dayo';?>"><i class="fa fa-envelope"></i></a>
                <span></span>
                
              </div>
            </div>
          </div>
          </div>
          <div class="clearfix"></div>
      </header>

