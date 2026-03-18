<?php
   /**
    * Template Name: Destinations Map Page
    */
   get_header();
   global $post;
   
   $url = explode('/',$_SERVER['REQUEST_URI']);
   if($_SERVER['HTTP_HOST']=='beta3.dayodental.com'){
    $page = @$url[1];
   }else{
    $page = @$url[3];
   }

   $banner_lg = get_field('banner_image_lg',$post->ID);
   $banner_sm = get_field('banner_image_sm',$post->ID);
    ?>
<div class="banner container2 ">
   <div class="banner-image pb_img">
      <img itemprop="image" class="ban_ht" alt="<?php echo $banner_lg['alt']; ?>" src="<?php echo $banner_lg['url']; ?>">
      <img itemprop="image" class="ban_sm" alt="<?php echo $banner_sm['alt']; ?>" src="<?php echo $banner_sm['url']; ?>">
   </div>
   <div class="banner-text">
      <div class="banner-text-left pb_txt">
         <h1 class="pb_txt" ><?php the_field('banner_content',$post->ID); ?></h1>
      </div>
   </div>
</div>
<div class="main container-fluid min_height_auto mar_res_top2">
   <div class="row">
      <div class="container">
         <div class="col-md-12">
            <div class="contain-sec pb0 pt0 padd_res_top3">
               <div class="container test-widt">
                  <div class="">
                     <div class="mar_top5 mar_res_top">
                        <div class="whoisd-con">
                           <?php
                              $content = $post->post_content;
                              $content = apply_filters('the_content', $content);
                              $content = str_replace(']]>', ']]&gt;', $content);
                              echo $content;
                              ?>
                           <div class="row desti dusto mb50 mar_res_bot2">
                              <div class="col-xs-12 text-center">
                                 <a itemprop="url" class="btn btn-warning btn-lg  btn-mobile-widt mt30 m-mb15 desti_btn mar_res_top1  <?php echo ($page == 'destinations')?'btn-active':''; ?>" href="<?php echo LINK_URL.'/destinations/'; ?>">Locations <i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>
                                 </a>
                                 <a class="btn btn-warning btn-lg  btn-mobile-widt mt30 m-mb15 desti_btn mar_res_top1 btn-active <?php echo ($page == 'destinations-map')?'btn-active':''; ?>" href="javascript:void(0)">Map <i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>
                                 </a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="row">
      <div class="container">
         <div class="col-md-10 col-md-offset-1">
            <div class="map_wrapper mar_res_bot3">
               <img itemprop="image" class="desti_map" src="<?php echo STATIC_URL;?>assets/images/map.png">
               <a itemprop="url" class="maplink tijuana" href="<?php echo LINK_URL.'/destinations/tijuana/'; ?>">0</a>
               <a itemprop="url" class="maplink los-algodones" href="<?php echo LINK_URL.'/destinations/los-algodones/'; ?>">1</a>
               <a itemprop="url" class="maplink rocky-point" href="<?php echo LINK_URL.'/destinations/rocky-point/'; ?>">2</a> 
               <a itemprop="url" class="maplink nogales" href="<?php echo LINK_URL.'/destinations/nogales/'; ?>">3</a> 
               <a itemprop="url" class="maplink juarez" href="<?php echo LINK_URL.'/destinations/juarez/'; ?>">4</a>
               <a itemprop="url" class="maplink cancun" href="<?php echo LINK_URL.'/destinations/cancun/'; ?>">5</a>
            </div>
            <!-- <div class="map_wrapper">
               <img class="alignright hundred size-full wp-image-790" title="" alt="" src="http://wordpress-996390-3504739.cloudwaysapps.com/wp-content/uploads/2012/10/map_se5.png" width="1003" height="758" /> 
               <a class="maplink tijuana" href="tijuana/">0</a> 
               <a class="maplink los-algodones" href="los-algodones/">1</a> 
               <a class="maplink rocky-point" href="rocky-point/">2</a> 
               <a class="maplink nogales" href="nogales/">3</a> 
               <a class="maplink juarez" href="juarez/">4</a> 
               <a class="maplink cancun" href="cancun/">5</a>
               </div> -->
         </div>
      </div>
   </div>
</div>
<script type='text/javascript' src='http://wordpress-996390-3504739.cloudwaysapps.com/wp-content/themes/DayoDental/js/jquery.simpletip-1.3.1.js?ver=20120206'></script>


<script type="text/javascript">
   /*jQuery(document).ready(function($) {
   
   	$("a.tijuana").simpletip({
   	   fixed: true,
   	   content: 'Tijuana (near San Diego, CA)',
   	   position: [20, -20]
   	});
   	
   	$("a.los-algodones").simpletip({
   	   fixed: true,
   	   content: 'Los Algodones (near Yuma, AZ)',
   	   position: [20, -20]
   	});
   	
   	$("a.rocky-point").simpletip({
   	   fixed: true,
   	   content: 'Rocky Point (Puerto Penasco)',
   	   position: [20, -20]
   	});
   	
   	$("a.nogales").simpletip({
   	   fixed: true,
   	   content: 'Nogales (near Tucson, AZ)',
   	   position: [20, -20]
   	});
   	
   	$("a.juarez").simpletip({
   	   fixed: true,
   	   content: 'Juarez (near El Paso, TX)',
   	   position: [20, -20]
   	});
   	
   	$("a.cancun").simpletip({
   	   fixed: true,
   	   content: 'Cancun (Mexico Caribbean)',
   	   position: [-160, -20]
   	});
   	
   }); */
</script>
<?php get_footer(); ?>
