<?php
/**
 * Template Name: Single Destination Page
 */
get_header(); 
global $post;

$content = apply_filters('the_content', $post->post_content); 
$url = wp_get_attachment_url(get_post_thumbnail_id($post->ID));

$banner_lg = get_field('banner_image',$post->ID);
$banner_sm = get_field('mobile_banner_image',$post->ID);
?>
       <div class="banner container2 ">
         <div class="banner-image pb_img">
            <img itemprop="image" class="ban_ht" alt="<?php echo $banner_lg['alt']; ?>" src="<?php echo $banner_lg['url']; ?>">
            <img itemprop="image" class="ban_sm" alt="<?php echo $banner_sm['alt']; ?>" src="<?php echo $banner_sm['url']; ?>">
         </div>
         <div class="banner-text">
            <div class="banner-text-left  ">
               <h1 class="pb_txt"><?php the_field('banner_content', $post->ID); ?></h1>
            </div>
         </div>
      </div>
    <div>
 <div class="container">
<div class="row">
   <div class="col-md-12">
      <div class="doctor-profile-sec mar_top1 pb20 pb30res mar_res_top padd_mid_top2">
         <div class="row">
            <div class="col-md-8">
              
              <div class="comment-box mr30 mar_res_top mar_res_bot3 ">
                          <h2 class="h1-main locaion-icon-head mb10 ">
                          <img itemprop="image" alt="" src="<?php echo STATIC_URL; ?>assets/front/images/bollon.png" class="can_maprt">
                          <?php echo $post->post_title;?></h2>
                        <?php echo $content; ?>
                 
               <div class="row mt30 mar_res_top1">
                <!-- <div class="col-md-6 col-sm-6">
                  <h4 class="benisubtitel pt0 pl0">Dental procedures in Cancun</h4>
                  <ul class="price_bulate1">
                    <?php if( have_rows('dental_procedures',$post->ID) ):
                    while ( have_rows('dental_procedures',$post->ID) ) : the_row(); ?>
                       <li><?php the_sub_field('procedures'); ?></li>
                    <?php endwhile; endif; ?>
                  </ul> 

                  </div> -->
                 <!--  <div class="col-md-6 col-sm-6">
                   <h4 class="benisubtitel pt0 pl0">Specialists in Cancun</h4>
                  <ul class="price_bulate1">
                    <?php if( have_rows('cancun_specialists',$post->ID) ):
                    while ( have_rows('cancun_specialists',$post->ID) ) : the_row(); ?>
                       <li><?php the_sub_field('specialists'); ?></li>
                    <?php endwhile; endif; ?>
                 </ul> 

                  </div> -->
                   <div class="text-center"><a itemprop="url" href="<?php echo LINK_URL.'/find-mexico-dentists/'; ?>" class="btn btn-warning btn-lg  btn-mobile-widt m-mb15 mar_res_top1 mar_res_bot">Find a dentist</a></div>
                </div>
                 </div>
               </div>
            <aside class="col-md-4">
              <div class="side-bar">
                <div class="row">
                  <?php if( have_rows('side_images',$post->ID) ):
                    while ( have_rows('side_images',$post->ID) ) : the_row();
                    $image = get_sub_field('image');


                    if($image['url']){
                   ?>
                  <div class="col-md-12 col-sm-4">
                    <p><a href="javascript:void(0)"><img itemprop="image" class="img-responsive" src="<?php echo $image['url'];?>"  alt="<?php echo $image['alt'];?>" /></a></p>
                  </div>
                  <?php  }   endwhile; endif; ?>

              </div>
               
            </aside>
         </div>
      </div>
   </div>
</div>
</div>
</div>
<?php get_footer(); ?>