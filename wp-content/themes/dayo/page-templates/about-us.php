<?php
/**
 * Template Name: About US Page
 */
get_header(); 
global $post;
$url = wp_get_attachment_url(get_post_thumbnail_id($post->ID));

$banner_lg = get_field('banner_image_lg',$post->ID);
$banner_sm = get_field('banner_image_sm',$post->ID);

 ?>

 
       <div class="banner container2">
         <div class="banner-image pb_img">
            <img itemprop="image" class="ban_ht" alt="<?php echo $banner_lg['alt']; ?>" src="<?php echo $banner_lg['url']; ?>">
            <img itemprop="image" class="ban_sm" alt="<?php echo $banner_sm['alt']; ?>" src="<?php echo $banner_sm['url']; ?>">
         </div>
         <div class="banner-text">
            <div class="banner-text-left ">
               <h1 class="pb_txt who_weline"><?php the_field('banner_content',$post->ID); ?>
                 
               </h1>
            </div>
         </div>
      </div>
    <div>
 <div class="container">
<div class="row">
   <div class="col-md-12">
      <div class="doctor-profile-sec pt30 pb40 doc-who-we">
         <div class="row">
            <div class="col-md-8">
              
              <div class="comment-box mr30 mar_res_bot3">
                  <?php
                  $content = $post->post_content;
                  $content = apply_filters('the_content', $content);
                  $content = str_replace(']]>', ']]&gt;', $content);
                  echo $content;
                  ?>
                 </div>
               </div>
            <aside class="col-md-4">
              <div class="side-bar">
                <div class="row">
                  <div class="col-md-12 col-sm-8">
              <p class="mb0"><a href="#"><img itemprop="image" src="<?php echo $url; ?>"  alt="" titel="" class="img-responsive "/></a></p>
            </div>
              </div>
            </aside>
         </div>
      </div>
   </div>
</div>
</div>
</div>

<div>
 <div class="container2">
<div class="row">
   <div class="col-md-12">
      <div class="border1top">
      </div>
    </div></div>
  </div>
  </div>

<div>
 <div class="container">
<div class="row">
   <div class="col-md-12">
      <div class="doctor-profile-sec mar_top3 pb20 doc-who-we mar_res_top1">
         <div class="row">
            <div class="col-md-8">
              
              <div class="comment-box mr30 mar_res_bot2">
                  <?php the_field('bottom_content',$post->ID); ?>
                 </div>
               </div>
            <aside class="col-md-4">
              <div class="side-bar">
                <div class="row">
                <?php 

                if( have_rows('side_images',$post->ID) ):
                while ( have_rows('side_images') ) : the_row();
                $image = get_sub_field('image');
                ?>
                  <div class="col-md-12 col-sm-4">
                    <p><a href="javascript:void(0)"><img itemprop="image" src="<?php echo $image['url'];?>"  alt="<?php echo $image['alt'];?>" class="img-responsive "/></a></p>
                  </div>
               <?php endwhile; endif; ?>

              </div>
               
            </aside>
         </div>
      </div>
   </div>
</div>
</div>
</div>
<?php get_footer(); ?>