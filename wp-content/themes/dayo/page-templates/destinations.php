<?php
/**
 * Template Name: Destinations Page
 */
get_header(); 
global $post;

$domain = defined('MY_DOMAIN') ? MY_DOMAIN : 'dayodental.com';
       // Ensure $url is an array
   $url = isset($url) && is_array($url) ? $url : [];

   // Determine host safely
   $host = $_SERVER['HTTP_HOST'] ?? '';


   if ($host === $domain){
      $page  = @$url[1];
   }else{
      $page  = @$url[3];
   }

$banner_lg = get_field('banner_image_lg',$post->ID);
$banner_sm = get_field('banner_image_sm',$post->ID);
 ?>
 
<div class="banner container2 ">
   <div class="banner-image pb_img ">
      <img itemprop="image" class="ban_ht" alt="<?php echo $banner_lg['alt']; ?>" src="<?php echo $banner_lg['url']; ?>" />
      <img  itemprop="image" class="ban_sm" alt="<?php echo $banner_sm['alt']; ?>" src="<?php echo $banner_sm['url']; ?>" />
   </div>
   <div class="banner-text">
      <div class="banner-text-left ">
         <h1 class="pb_txt"><?php the_field('banner_content',$post->ID); ?></h1>
      </div>
   </div>
</div>
<div class="main container-fluid min_height_auto mar_res_top2">
 
  <div class="row">
  <div class="container">
  	<div class="col-md-12">
    	 <div class="contain-sec pt0 padd_res_top3 pb0">
         <div class="container test-widt">
            <div class="">
               <div class="mar_top5 mar_res_top">
            <div class="whoisd-con ">
            <?php
            $content = $post->post_content;
            $content = apply_filters('the_content', $content);
            $content = str_replace(']]>', ']]&gt;', $content);
            echo $content;
            ?>

            <div class="row desti dusto mb50 mar_res_bot2">
               <div class="col-xs-12 text-center">
               <a class="btn btn-warning btn-lg btn-mobile-widt mt30 m-mb15 desti_btn mar_res_top1 <?php echo ($page == 'destinations')?'btn-active':''; ?>" href="javascript:void(0)">Locations <i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>
               </a>
               <a class="btn btn-warning btn-lg btn-mobile-widt mt30 m-mb15 desti_btn mar_res_top1 <?php echo ($page == 'destinations-map')?'btn-active':''; ?>" href="<?php echo LINK_URL.'/destinations-map/'; ?>">Map <i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>
               </a>
               </div>

            </div>

            </div>
           
          </div>
               <?php 
                if( have_rows('locations',$post->ID) ):
                while ( have_rows('locations') ) : the_row();
                $dest_img = get_sub_field('destination_image');
                
               ?>
               <div class="col-md-4 col-sm-6 col-xs-6">
                  <div class="place-total ">
                     <a itemprop="url" href="<?php echo LINK_URL.'/destinations/'.get_sub_field('destination_page_link');?>">
                     <span class="home_imgtx"><?php the_sub_field('destination_name');?></span>
                     <img itemprop="image" alt="<?php echo $dest_img['alt']; ?>" src="<?php echo $dest_img['url']; ?>">
                     </a>
                  </div>
               </div>
               <?php endwhile; endif; ?>
               </div>
         </div>
      </div>
    </div>
  </div>
</div>
</div>
<?php get_footer(); ?>
