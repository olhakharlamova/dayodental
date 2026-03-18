<?php
   /**
    * Template Name: Reviews Page
    */
   get_header(); 
   global $post;
   ?>
<!-- new_add(start) -->
<div class="container2">
   <div class="row">
      <div class="banner_bg mar_res_top5 darkbg">
         <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="banner-text-center mar_top7 mar_res_top1">
               <h1>
               <span><?php the_field('banner_content',$post->ID); ?></span>
            </div>
         </div>
         <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="benifit pull-right">
               
               <?php
                  global $post; // ensure $post is defined
                  $iframe = get_field('banner_iframe', $post ? $post->ID : get_the_ID());

                  if (!empty($iframe)) {
                     // allow iframe HTML
                     $allowed_html = [
                        'iframe' => [
                              'src' => true,
                              'width' => true,
                              'height' => true,
                              'frameborder' => true,
                              'allow' => true,
                              'allowfullscreen' => true,
                        ],
                     ];

                     echo wp_kses($iframe, $allowed_html);
                  }
               ?>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- new_add(end) -->
<div>
<div class="container">
<div class="row">
   <div class="col-md-12">
      <div class="doctor-profile-sec mar_top1 pb30 pb30res padd_mid_top2">
         <div class="row">
            <div class="col-md-8">
               <h2 class="h1-main locaion-icon-head mb10 "><?php echo $post->post_title; ?></h2>
               <div class="clearfix"></div>
               <?php 
                  if( have_rows('reviews',$post->ID) ):
                  $i=1;
                  while ( have_rows('reviews') ) : the_row();
                  ?>
               <div class="comment-box mr30 mar_res_top1 mar_res_bot deb_line">
                  <h4 class="benisubtitel pt0 pl0"><?php the_sub_field('name');?></h4>
                  <span class="revspan"><?php the_sub_field('location');?></span>
                  <p class="despi1"><?php the_sub_field('content');?>
                  </p>
                  <hr>
               </div>
               <?php $i++; endwhile;  endif; ?>
            </div>
            <aside class="col-md-4">
               <div class="side-bar">
                  <div class="row">
                     <?php if( have_rows('side_videos',$post->ID) ):
                        while ( have_rows('side_videos',$post->ID) ) : the_row(); ?>
                     <div class="col-md-12 col-sm-4">
                        <div class="mb30">
                           <div class="side-images mar_res_top2 video_ht">
                              
                              <?php 
                                 $iframe = get_sub_field('video_iframe');
                                 if (!empty($iframe)) {
                                    echo wp_kses($iframe, [
                                       'iframe' => [
                                             'src' => true,
                                             'width' => true,
                                             'height' => true,
                                             'frameborder' => true,
                                             'allow' => true,
                                             'allowfullscreen' => true,
                                       ]
                                    ]);
                                 }
                               ?>
                           </div>
                        </div>
                     </div>
                     <?php endwhile; endif; ?>
            </aside>
            </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?php get_footer(); ?>