  
<?php 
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

  ?>

<div class="bg-color get-a-quote has-top-bar ">
            <div data-animation="pulse" class=" ">
<div class="container">
                <div class="row footer-top-bar">
                <div class="col-md-3 hidden-sm hidden-xs">
                <div class="logo_bg">
                                    <div class="logo">
                        <a href=""><img titel="" alt="logo" src="<?php echo STATIC_URL;?>assets/images/logo-smallw.webp"></a>
                 </div>
                 </div>
               </div>
                    <div class="col-md-9 col-sm-12 col-xs-12 ">
                    <div class="question">Have Questions?  Call us at <a href="tel:1-877-987-3296">877-987-3296</a> or  
                    <a href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=contact-dayo-dental';?>" class="white blue_dip">Submit your Question</a>
</div>
                    </div>
                    

                </div>
                </div>
</div>
</div>





  <footer class="fotter">
      <a id='backTop'>Back To Top</a>
         <div class="container">
            <div class="row">
               <div class="col-md-3 col-sm-6">
                  <ul class="fulfoot">
                     <li>Compare your options</li>
                     <li><a href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=get-started-dayo'; ?>">Send us your treatment plan</a></li>
                     <li><a href="<?php echo LINK_URL.'/find-mexico-dentists/'; ?>">Find a dentist</a></li>
                     <li><a href="<?php echo LINK_URL.'/destinations/'; ?>">Destinations</a></li>
                     <li><a href="<?php echo LINK_URL.'/how-dayo-dental-works/'; ?>">How Dayo Dental works</a></li>
                  </ul> 
               </div>
               <div class="col-md-3 col-sm-6">
                  <ul class="fulfoot">
                     <li>Meet us</li>
                     <li><a href="<?php echo LINK_URL.'/what-is-dayo-dental/'; ?>">What is Dayo Dental</a></li>
                     <li><a href="<?php echo LINK_URL.'/dental-tourism-company/'; ?>">About us</a></li>
                     <li><a href="<?php echo LINK_URL.'/in-the-news/'; ?>">In the news</a></li>
                     <li><a href="<?php echo LINK_URL.'/reviews-dentists-in-mexico/'; ?>">Testimonials</a></li>
                  </ul>
               </div>
               <div class="col-md-3 col-sm-6">
                  <ul class="fulfoot">
                     <li>Learn More</li>
                     <li><a href="<?php echo LINK_URL.'/blog/'; ?>">Articles</a></li>
                     <li><a class="fulfoot_smtext" href="<?php echo LINK_URL.'/ada-compliance/'; ?>">ADA Compliance</a></li>
                     <li><a class="fulfoot_smtext" href="<?php echo LINK_URL.'/privacy-policy/'; ?>">Privacy policy</a></li>
                     <li><a class="fulfoot_smtext" href="<?php echo LINK_URL.'/website-terms-and-conditions/'; ?>">Terms and conditions</a></li>
                  </ul>
               </div>
               <div class="col-md-3 col-sm-6">
                  <ul class="fulfoot">
                     <li>Connect with Dayo Dental</li>
                     <li class="social-icon">
                     <a href="https://www.facebook.com/dayodentalsmile/" target="_blank"><i id="social-fb" class="fa fa-facebook-square social icon_bg"></i></a>
                     <a href="https://twitter.com/dayodental" target="_blank"><i id="social-tw" class="fa fa-twitter-square  social icon_bg"></i></a>
                     </li>
                     <!-- <li><a href="#">877-987-3296</a></li> -->
                  </ul>
               </div>
             </div>
             <div class="row">
                <div class="col-md-12">
                  <p class="copyright ">Copyright &copy; 2006-<?php echo date("Y"); ?> Dayo Global Medical Network, LLC</p>
                  <p class="copyright">2942 N 24th St UNIT 114, Phoenix, AZ 85016, United States</p>
                </div>
             </div>
         </div>
      </footer>




    <!-- add scripts 
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script> 
   <script src="<?php echo STATIC_URL;?>assets/front/js/bootstrap.js"></script-->
<script src="<?php echo STATIC_URL;?>assets/front/js/function.js"></script>

<!-- <script type="text/javascript">


$(window).scroll(function(){
    if ($(window).scrollTop() >= 180) {
       $('.navoi').addClass('fixed-pri');
    }
    else {
       $('.navoi').removeClass('fixed-pri');
    }
});

</script> -->

 <script type="text/javascript">
  /*---sticky nav---*/
      $(document).scroll(function(e){
      var scrollTop = $(document).scrollTop();
      if(scrollTop > 630){
          $('.navbar').removeClass('navbar-static-top').addClass('navbar-fixed-top container1 p0 ');
      } else {
          $('.navbar').removeClass('navbar-fixed-top container1 p0').addClass('navbar-static-top');
      }
       /*---sticky nav---*/

 

/*
// Cache selectors
var lastId,
    topMenu = $(".aaw"),
    topMenuHeight = topMenu.outerHeight()+70,
    // All list items
    menuItems = topMenu.find("a"),
    // Anchors corresponding to menu items
    scrollItems = menuItems.map(function(){
      var item = $($(this).attr("href"));
      if (item.length) { return item; }
    });

// Bind click handler to menu items
// so we can get a fancy scroll animation
menuItems.click(function(e){
  var href = $(this).attr("href"),
      offsetTop = href === "#" ? 0 : $(href).offset().top-topMenuHeight+1;
  $('html, body').stop().animate({ 
      scrollTop: offsetTop
  }, 600);
  e.preventDefault();
});

// Bind to scroll
$(window).scroll(function(){
   // Get container scroll position
   var fromTop = $(this).scrollTop()+topMenuHeight;
   
   // Get id of current scroll item
   var cur = scrollItems.map(function(){
     if ($(this).offset().top < fromTop)
       return this;
   });
   // Get the id of the current element
   cur = cur[cur.length-1];
   var id = cur && cur.length ? cur[0].id : "";
   
   if (lastId !== id) {
       lastId = id;
       // Set/remove active class
       menuItems
         .parent().removeClass("active")
         .end().filter("[href=#"+id+"]").parent().addClass("active");
   }                   
});*/
       
 /*---sticky calender---*/
      var scrollTop = $(document).scrollTop();
      if(scrollTop > 100){
          $('.a145').removeClass('calender-fixed').addClass('calender-fixed-hng ');
      } else {
          $('.a145').removeClass('calender-fixed-hng').addClass('calender-fixed');
      }
      /*---sticky calender---*/


/*---sticky phone---*/
      var scrollTop = $(document).scrollTop();
      if(scrollTop > 150){
         $('.phone-number-s').fadeIn();
          $('.phone-number-s').removeClass('hidden-xs').addClass('pos-fixed-pho');
      } else {
          $('.phone-number-s').removeClass('pos-fixed-pho').addClass('hidden-xs');
      }
      /*---sticky calender---*/

      });
      </script>
   

<?php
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

 //for home page
 if($page == ''){ ?> 

   <script src="<?php echo STATIC_URL;?>assets/front/owl-carousel/owl.carousel.js"></script>
   <script src="<?php echo STATIC_URL;?>assets/front/js/script.js"></script>
 <script>
    // $(document).ready(function() {

    //   var owl = $("#owl-demo");

    //   owl.owlCarousel({

     
      
    //   });

     

    // });




   

    $(document).ready(function() {
     
      $("#owl-demo").owlCarousel({
     
          autoPlay: 15000, //Set AutoPlay to 3 seconds
     
          items : 6,
          itemsDesktop : [1199,3],
          itemsDesktopSmall : [979,3]
     
      });
     
    });



    </script>

    


 <?php 
 //for cancun page & mobile header
  } if(in_array($child,array('cancun','los-algodones','nogales','tijuana','juarez','rocky-point','truly-affordable','convenient-experience')) || in_array($page,array('dental-tourism-company','how-dayo-dental-works','contact-dayo-dental','thank-you','destinations-map','destinations','advisor-and-advocate','in-the-news','reviews-dentists-in-mexico','lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','lpda-implant-dentures-us-canada-mexico','marketing'))){ ?>

<script src="<?php echo STATIC_URL;?>assets/front/js/script.js"></script>





 <?php //for marketing page
  
  } if(in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','lpda-implant-dentures-us-canada-mexico','marketing'))){ ?>
  
  <?php
  /*
   <script src="https://cdnjs.cloudflare.com/ajax/libs/hammer.js/2.0.4/hammer.min.js"></script> 
   <script src="<?php //echo base_url();?>assets/front/js/gallery.js"></script>
   <script src="<?php //echo base_url();?>assets/front/owl-carousel/owl.carousel.js"></script>
   <script src="<?php //echo base_url();?>assets/front/js/script.js"></script>
 <script type="text/javascript"   src="<?php //echo base_url();?>assets/front/js/jquery-ui.js"></script>
  */?>

   <script src="<?php echo STATIC_URL;?>assets/front/js/datetimepicker.js" type="text/javascript"></script> 
   <script src="<?php echo STATIC_URL;?>assets/front/js/sticky.js" type="text/javascript"></script>

   <script src="<?php echo STATIC_URL;?>assets/front/js/nav-menu.js" type="text/javascript"></script>
   <script src="<?php echo STATIC_URL;?>assets/front/js/function.js" type="text/javascript"></script>


   <script type='text/javascript' src='https://code.jquery.com/jquery-3.0.0.min.js'></script>

   <script type="text/javascript">
   $(document).ready(function() {
      $(".fancybox").fancybox();
      
      $('ul.choose li').hover(function(){
         $(this).animate({top: "-5px"}, 100);
      });
      $('ul.choose li').mouseleave(function(){
         $(this).animate({top: "0"}, 100);
      });
      
      if($.browser.chrome || $.browser.safari) {
         var bodyElem = $('html, body');
      } else {
         var bodyElem = $('html');
      }
      
      $('ul#link-bar li a').live('click', function(){
         var locationID = $(this).attr('href');
         if(locationID == '#signup') {
            bodyElem.animate({scrollTop : 0}, 800);
            $('div.fly_form').css('border-color', '#C15431');
         } else {
            var locationPos = $(locationID).offset().top - 100;
            bodyElem.animate({scrollTop : locationPos}, 800);
         }
         return false;
      });
      
      $(window).scroll(function(){
         var scrollA = myAlert();
         count_set = 0;
         count_prev = 1;
         if( scrollA > 560 ) {
            $('ul#link-bar').css('position','fixed');
            $('ul#link-bar li a').css('height', "40px");
            $('ul#link-bar li a').css('font-size', "12px");
      
         } else {
            $('ul#link-bar').css('position','relative');
            $('ul#link-bar li a').css('height', "70px");
            $('ul#link-bar li a').css('font-size', "16px");
         }        
         
      });

      $('.list_wrap').mouseenter(function(){
         $(this).stop();
         var cont_height = $(this).find('.description').height();
         $(this).find('.photo').stop();
         $(this).find('.seal').stop();
         $(this).animate({height: cont_height}, 600);
         $(this).find('.photo').animate({width: 130}, 600);
         $(this).find('.seal').animate({width: 60}, 600);
      });
      $('.list_wrap').mouseleave(function(){
         $(this).stop();
         $(this).find('.photo').stop();
         $(this).find('.seal').stop();
         $(this).find('.photo').animate({width: 50}, 600);
         $(this).animate({height: 145}, 600);
         $(this).find('.seal').animate({width: 45}, 600);
      });   

      function myAlert() {
         var a = $(document).scrollTop();
         return a;
      }
      
      $('.featured_dentists.linksto').click(function(){
         var boxes_scroll_ID = '#why-choose-dayo';
         if(boxes_scroll_ID != '#') {
            var boxes_scroll_IDPos = $(boxes_scroll_ID).offset().top - 100;
            bodyElem.animate({scrollTop : boxes_scroll_IDPos}, 800);
         }
      });
      $('p.button .button').click(function(){
         $('.signup').click();
         return false;
      });
      // Menu
      var menu_count = 1;
      var menu_items = '';
      $(".section").each(function(indx){
         
         menu_items += '<li><a href="#'+$(this).find('div.lang-title').attr('id')+'">'+$(this).find('div.lang-title').attr('title')+'</a></li>';
         menu_count++;        
      });
      $("ul#link-bar").prepend(menu_items);
      var menuItemWidth = (960/menu_count)-3;
      $("ul#link-bar li").width(menuItemWidth);

});
</script> 






  <script type="text/javascript">
  $('.seemore').click(function(e){
    //alert($(e.currentTarget).parents('.list_wrap').height());
    $(e.currentTarget).parents('div.list_wrap').attr('style','height:auto !important');
    $(e.currentTarget).hide();
    $(e.currentTarget).parents('div.list_wrap').find('.seehide').show();
  });


  $('.seehide').click(function(e){
    //alert($(e.currentTarget).parents('.list_wrap').height());
    $(e.currentTarget).parents('div.list_wrap').attr('style','height:240px !important');
    $(e.currentTarget).hide();
    $(e.currentTarget).parents('div.list_wrap').find('.seemore').show();
  });

</script>



    
  <?php 

  //for blog page
  } if(in_array($page,array('dayoblog','blog'))){ ?>
  
<script src="<?php echo STATIC_URL;?>assets/front/js/script.js"></script>

    
  <?php 
  //for faq page
  } if($page == 'faq'){ ?>

  <link rel='stylesheet' id='jqui-style-css'  href='<?php echo STATIC_URL;?>assets/front/css/faq.css' type='text/css' media='all' />
  
<script src="<?php echo STATIC_URL;?>assets/front/js/script.js"></script>

<script type='text/javascript' src='<?php echo STATIC_URL;?>assets/front/js/faq.js'></script>

<script type="text/javascript">
$(document).ready(function() {
    $("#accordion").accordion({clearStyle: true, collapsible: true, active: false});
  });
</script>
    
  <?php 
  } if($page == 'website-terms-and-conditions'){ ?>
  
<script src="<?php echo STATIC_URL;?>assets/front/js/script.js"></script>

    
  <?php 
  } if($page == 'privacy-policy'){ ?>
  
<script src="<?php echo STATIC_URL;?>assets/front/js/script.js"></script>

    
  <?php 
  } if($page == 'what-is-dayo-dental'){ ?>
  
<script src="<?php echo STATIC_URL;?>assets/front/js/script.js"></script>

    
  <?php 
  }

   if(in_array($page,array('lpaa-algodones-dentist-az','lpab-nogales-dentist-mexico','lpac-cancun-dentist','lpca-mexico-dentist','lpda-dental-implants-in-mexico','lpda-implant-dentures-us-canada-mexico','marketing'))){ ?>
  
<script src="<?php echo STATIC_URL;?>assets/front/js/datetimepicker.js"></script>
<script src="<?php echo STATIC_URL;?>assets/front/js/sticky.js"></script>
<script src="<?php echo STATIC_URL;?>assets/front/js/nav-menu.js"></script>
<script src="<?php echo STATIC_URL;?>assets/front/js/function.js"></script>
    
  <?php 
  }


 

  wp_footer(); ?>


   <script type="text/javascript">



   window.onload=function(){
     
    

           $('.vmidt').each(function(i,item){

            var txtheigt=$(item).height();
            var prnt_txtheigt=$(item).parents('.p_vmidt').outerHeight();
            var top_height=(prnt_txtheigt-txtheigt)/2;
           
            $(item).css('margin-top',top_height+'px');
           });


           $('.pb_txt').each(function(i,item){

            var txtheigt=$(item).height(); 
            var prnt_txtheigt=$('.pb_img').outerHeight(); 
            if(prnt_txtheigt==0){
              var prnt_txtheigt=$('.ban_sm').outerHeight(); 
            }
            var top_height=(prnt_txtheigt-txtheigt)/2;
           
            $(item).parents('.banner-text').css('margin-top',top_height+'px');
           });

   };
    
    
    



  
    $(document).click( function(){ 
      if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|BB|PlayBook|IEMobile|Windows Phone|Kindle|Silk|Opera Mini/i.test(navigator.userAgent)) {
    // Take the user to a different screen here.
          $('#menucontainer').hide();
          $('#menu-button').removeClass('menu-opened');
          $('#menucontainer').removeClass('open');
          $('.submenu-button').removeClass('submenu-opened');
          $('html,body').css('overflow','scroll');

         $('#cssmenu').click( function(event){ 
              event.stopPropagation();
             // $('#').toggle();
          });

        }

        
        
    });



    $(document).ready(function(){
    $(window).scroll(function(){

    	 if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|BB|PlayBook|IEMobile|Windows Phone|Kindle|Silk|Opera Mini/i.test(navigator.userAgent) || screen.width <= 480) {
        console.log(2);   
    			}
    })
})



/*
var viewheight=$( window ).height(); alert(viewheight);
if(viewheight >=524){

  var swr=parseInt(viewheight/2);;
$('#menucontainer').css('height',swr);
}else if(viewheight<=368){


  var swr=parseInt(viewheight/2)+170;;
  $('#menucontainer').css('height',swr+' px!important;');

}
*/



if ($( window ).width() < 1000) {
$(function($) {
   
   var Sr=1;
    $('#menucontainer').on('scroll', function() { 



                 var $el = $('.get_started_btn');  //record the elem so you don't crawl the DOM everytime  
          var bottom = $el.position().top;
          var HH = $('#header').height();
          //console.log($(this).scrollTop() +'---'+(bottom-HH));

        if($(this).scrollTop() + $(this).innerHeight() >= $(this)[0].scrollHeight) {

       

          
           
            var old_ht=$('.bg_covercss').innerHeight();
            var tip=$(this).scrollTop();
            var win_ht=$( window ).innerHeight();      
                    if($(this).scrollTop() >= parseInt(bottom-HH)){
                      //console.log('max');
                          if($(this).find('.submenu-button').hasClass('submenu-opened')){
                              Sr=0;
                          }else{ 

                              if(Sr==0 && old_ht > win_ht ){
                                  var new_ht= old_ht-200;
                                  $('.bg_covercss').attr('style','height:'+new_ht+'px;');
                              }
                          }
                    }else{
                        //console.log('min');
                     // if($(this).find('.submenu-button').hasClass('submenu-opened')){
                        var new_ht= old_ht+200;
                 //}
                      $('.bg_covercss').attr('style','height:'+new_ht+'px;');

                   }
        }
      //  }
    })

});
}







  </script>




  <!-- Modal -->
<div class="modal fade" id="mobile_menu" tabindex="-1" role="dialog"
  aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog mangmod1">
    <div class="modal-content maghet1">
      <div class="modal-header">
        <button type="button" class="close  menu_close  menu_cls" 
          aria-label="Close">
          <span aria-hidden="true"></span>
        </button>
        <div class="logo-small-head modal-title" id="myModalLabel"><a href="<?php echo LINK_URL;?>" ><img src="<?php echo STATIC_URL;?>assets/front/images/logo-small.webp" alt="logo" titel=""/></a></div>
      </div>
      <div class="modal-body">
      <div id="cssmenu">
      <ul id='menucontainer'>

                      <div class="bg_covercss">
                          
                           <li class="has-coll">
                              <a href="<?php echo LINK_URL.'/mexico-dental-price-list/';?>"><img src="<?php echo STATIC_URL;?>assets/front/images/menu-man.webp"><span>Sample</span> <br><p>  Price List</p></a>
                              
                           </li>
                           <li class="has-sub has-coll">
                           
                           <span class="submenu-button1  f1"></span>

                              <a href="<?php echo LINK_URL;?>/what-is-dayo-dental/"><img src="<?php echo STATIC_URL;?>assets/front/images/menu-smile.webp"><span>How</span> <br><p> we help you</p></a>
                              <ul style="display: none;" class="mobile_menu">

                                 <li>
                                    <div class="submenu-total">
                                       <div class="submenu-total-part submenu-total-line">
                                          
                                          <p><a href="<?php echo LINK_URL;?>/what-is-dayo-dental/">What is Dayo Dental?</a></p>
                                          <p><a href="<?php echo LINK_URL;?>/how-dayo-dental-works/trusted-dentists/">Trusted Dentists</a></p>
                                          <p><a href="<?php echo LINK_URL;?>/how-dayo-dental-works/truly-affordable/">Truly Affordable</a></p>
                                          <p><a href="<?php echo LINK_URL;?>/how-dayo-dental-works/convenient-experience/">Convenient Experience</a></p>
                                          <p><a href="<?php echo LINK_URL;?>/advisor-and-advocate/">Advisor and Advocate</a></p>
                                          <br>
                                          <p><a href="<?php echo LINK_URL;?>/how-dayo-dental-works/">How Dayo Dental Works</a></p>
                                       </div>
                                       <div class="submenu-total-part">
                                          <p><a href="<?php echo LINK_URL.'/find-mexico-dentists/';?>">Find a Dentist</a></p>
                                          <p><a href="<?php echo LINK_URL;?>/dental-tourism-company/">About Dayo Dental</a></p>
                                          <p><a href="<?php echo LINK_URL;?>/blog/">Articles</a></p>
                                          <p><a href="<?php echo LINK_URL;?>/in-the-news/">In the news</a></p>
                                          <p><a href="<?php echo LINK_URL;?>/reviews-dentists-in-mexico/">Reviews </a></p>
                                          <p><a href="<?php echo LINK_URL;?>/faq/">FAQ</a></p>
                                       </div>
                                    </div>
                                 </li>
                              </ul>
                           </li>
                           <li class=" has-coll">
                              <a href="<?php echo LINK_URL;?>/destinations/"><img src="<?php echo STATIC_URL;?>assets/front/images/menu-location.webp"><span>Explore</span> <br><p> Mexico Dentistry</p></a>
                              
                           </li>

                           <hr>
                          
                                  <a class="btn btn-primary mb10 ml10 mb10 btn-lg pull-left  hidden-md hidden-sm  hidden-lg mar_res_top2 ml_res   get_started_btn" href="<?php echo LINK_URL;?>/contact-dayo-dental/?pref=get-started-dayo">Get started</a>
                                  

                              </div>
                              </ul>
                              </div>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
      </div> -->
    </div>
  </div>
</div>

<!-- begin SnapEngage code -->
<script type="text/javascript">
//   (function() {
//     var se = document.createElement('script'); se.type = 'text/javascript'; se.async = true;
//     se.src = '//storage.googleapis.com/code.snapengage.com/js/873305d8-7a14-43d8-96b7-00f4f7e780ac.js';
//     var done = false;
//     se.onload = se.onreadystatechange = function() {
//       if (!done&&(!this.readyState||this.readyState==='loaded'||this.readyState==='complete')) {
//         done = true;
//         /* Place your SnapEngage JS API code below */
//         /* SnapEngage.allowChatSound(true); Example JS API: Enable sounds for Visitors. */
//       }
//     };
//     var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(se, s);
//   })();






$(document).ready(function(){
        
        $('.marketingpg .mobile_tabs').bind('click',mobile_tabsClickHandler);
    });
    
    function mobile_tabsClickHandler(e){  
        var targetDiv = $(e.currentTarget).attr('data-rel'); 
        var targetDivTop = parseInt($(targetDiv).offset().top);  

         var targetDivHeight = $(targetDiv).height();
        /*if(targetDiv == '#reviews'){
          targetDivTop -= 20;
        }*/
         var tt=$(this).data('ps');;  
             var htd=$(this).height()+10; 


      
        if(!$(e.currentTarget).parents('.navy_bar').hasClass('is_stuck')){  
         /* targetDivTop = 570;*/
        }else{ 
           targetDivTop -= 30; 
        }
        

        $("html,body").animate({
             scrollTop: targetDivTop 
        }, 300);
    }



</script>
<!-- end SnapEngage code -->

<!-- start Session code -->
<?php
$ssid = "";
$fbclid = "";
$gclid = "";
$aw = "";
$awpl = "";
$awkw = "";

$tm = time();
if(isset($_GET['fbclid'])){
    $fbclid = "".$_GET['fbclid'];
    $_SESSION['fbclid'] = "fb.2.".$tm.".".$fbclid;
    $fbclid = $_SESSION['fbclid'];
}else{
    if(isset($_SESSION['fbclid'])) {
        $fbclid = $_SESSION['fbclid'];
    }
}

if(isset($_GET['gclid'])){
    $gclid = "".$_GET['gclid'];
    $_SESSION['gclid'] = $gclid;
}else{
    if(isset($_SESSION['gclid'])) {
        $gclid = $_SESSION['gclid'];
    }
}

if(isset($_GET['aw'])){
    $awid = "".$_GET['aw'];
    $_SESSION['aw'] = "aw.".$awid;
    $awid = $_SESSION['aw'];
}else{
    if(isset($_SESSION['aw'])) {
        $awid = $ssid.$_SESSION['aw'];
    }
}

if(isset($_GET['awpl'])){
    $awpl = "".$_GET['awpl'];
    $_SESSION['awpl'] = "awpl.".$awpl;
    $awpl = $_SESSION['awpl'];
}else{
    if(isset($_SESSION['awpl'])) {
        $awpl = $ssid.$_SESSION['awpl'];
    }
}

if(isset($_GET['awkw'])){
    $awkw = "".$_GET['awkw'];
    $_SESSION['awkw'] = "awkw.".$awkw;
    $awkw = $ssid.$_SESSION['awkw'];
}else{
    if(isset($_SESSION['awkw'])) {
        $awkw = $ssid.$_SESSION['awkw'];
    }
}

//$sid = session_id();
// ga.getAll()[0].get('clientId');
// echo("<span style='display: none' id='sid'>".$fbclid."|".$gclid."|".$awid."|".$awkw."|".$awpl."|tm.".$tm."</span>");
?>
<script>
var fbclid = '<?php echo($fbclid); ?>';
var gclid = '<?php echo($gclid); ?>';
var awid = isset($awid) ? $awid : ''; 
var awkw = '<?php echo($awkw); ?>';
var awpl = '<?php echo($awpl); ?>';
if (localStorage) {
	jQuery(window).load(function(){
		if(typeof(ga) != 'undefined' && ga !== null) { 
			gaid = ga.getAll()[0].get('clientId');
			localStorage.setItem('gaid',gaid);
			if(fbclid != ""){ localStorage.setItem('fbclid',fbclid); }
			if(gclid != ""){ localStorage.setItem('gclid',gclid); }
			if(awid != ""){ localStorage.setItem('awid',awid); }
			if(awkw != ""){ localStorage.setItem('awkw',awkw); }
			if(awpl != ""){ localStorage.setItem('awpl',awpl); }
		}
	});
}
</script>
<!-- end Session code -->
</body>
</html>
