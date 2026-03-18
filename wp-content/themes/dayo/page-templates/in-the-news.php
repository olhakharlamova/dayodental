<?php
   /**
    * Template Name: In the News
    */
   get_header();
   global $post; 
   ?>
<div class="container2">
   <div class="row">
      <div class="banner_bg mar_res_top5 darkbg">
         <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="banner-text-center mar_top8 mar_res_top1">
               <h1>
               <span><?php the_field('banner_content',$post->ID); ?></span>
               </h1>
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
<div>
<div class="container">
   <div class="row">
      <div class="col-md-12">
         <div class="doctor-profile-sec pt30 pb20 pb30res padd_mid_top2">
            <div class="row">
               <div class="col-md-8">
                  <div class="comment-box mr30 mar_res_top mar_res_bot3">
                     <h2 class="h1-main locaion-icon-head mb0 "><?php echo $post->post_title; ?></h2>
                     <div class="clearfix"></div>
                     <div class="col_two_thirds_sp mar_top2 mar_res_top">
                        <article class="post-54 page type-page status-publish" id="post-54">
                           <div class="entry-content mar_res_top">
                              <div class="col_full in-the-news">
                                 <div class="innews_main pb20 padd_res_top1">Featured US News</div>
                                 <div class="clear"></div>
                                 <?php 
                                 if( have_rows('featured_us_news',$post->ID) ):
                                 while ( have_rows('featured_us_news',$post->ID) ) : the_row();
                                 $us_img = get_sub_field('image');
                                 

                                 ?>
                                 <a  itemprop="url" class="source loko" href="<?php echo LINK_URL.'/in-the-news/'.get_sub_field('page_link')?>">
                                 <img itemprop="image" alt="<?php echo $us_img['alt'];?>" src="<?php echo $us_img['url'];?>">
                                 </a>
                                <?php endwhile;  endif; ?>

                                
                                 <div class="clear border"></div>
                                 <div class="innews_main pb20 padd_res_top">Featured Canadian News</div>
                                 <div class="clear"></div>
                                 <?php 
                                 if( have_rows('featured_canadian_news',$post->ID) ):
                                 while ( have_rows('featured_canadian_news',$post->ID) ) : the_row();
                                 $canadian_img = get_sub_field('image');
                                 ?>
                                 <a itemprop="url" class="source edmo loko" href="<?php echo LINK_URL.'/in-the-news/'.get_sub_field('page_link')?>">
                                 <img itemprop="image" alt="<?php echo $canadian_img['alt'];?>" src="<?php echo $canadian_img['url'];?>">
                                 </a>
                                <?php endwhile;  endif; ?>
                                 
                                 <div class="clear border"></div>
                                 <div class="innews_main pb20 padd_res_top">Other News</div>
                                 <div class="clear"></div>
                                 <?php 
                                 if( have_rows('other_news',$post->ID) ):
                                 while ( have_rows('other_news',$post->ID) ) : the_row();
                                 $other_img = get_sub_field('image');
                                 ?>
                                 <a itemprop="url" class="source loko" href="<?php echo LINK_URL.'/in-the-news/'.get_sub_field('page_link')?>">
                                 <img itemprop="image" alt="<?php echo $other_img['alt'];?>" src="<?php echo $other_img['url'];?>">
                                 </a>
                                <?php endwhile;  endif; ?>
                                 <div class="clear border"></div>
                              </div>
                           </div>
                           <!-- .entry-content -->
                        </article>
                        <!-- #post -->
                     </div>
                  </div>
               </div>
               <aside class="col-md-4">
                  <div class="side-bar">
                     <div class="row">
                        <?php if(have_rows('side_videos',$post->ID) ):
                          while (have_rows('side_videos',$post->ID) ) : the_row();
                          $side_vids = get_sub_field('video');
                           ?>
                        <div class="col-md-12 col-sm-4">
                          <p><a href="javascript:void(0)">
                          <!-- <img class="img-responsive" alt="<?php echo $side_img['alt'];?>" src="<?php echo $side_img['url'];?>"/></a> -->
                          <?php echo $side_vids?>
                          </p>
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