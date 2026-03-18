<?php
   /**
    * Template Name: Thank You Page
    */
   get_header(); 
   global $post;
   
   $content = apply_filters('the_content', $post->post_content); 
   $url = wp_get_attachment_url(get_post_thumbnail_id($post->ID));
   ?>
<div class="container2">
   <div class="border1b"></div>
</div>
<div>
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div class="doctor-profile-sec pt0">
               <div class="row">
                  <div class="col-md-6 head_toptext11">
                     <h1 class="benisubtitel-ore color-ore pt0 pb0 pl0 mt30 mb10 blue_dip">Thank you for your sign up</h1>
                     <div class="descp  col-md-offset-0"><?php echo $content; ?></div>
                     <div class="">
                        <p class="benisubtitel-ore color-ore pt0 pb0 pl0 mt30 mb10 blue_dip mar_res_top2">What’s Next…</p>
                        <ul class="price_bulate">
                           <?php 
                              if(have_rows('what_next',$post->ID)):
                              while(have_rows('what_next',$post->ID)): the_row();
                              ?>
                           <li><?php the_sub_field('bullets'); ?></li>
                           <?php 
                              endwhile;
                              endif;
                              ?>
                        </ul>
                     </div>
                     <div class="mb50 mar_res_bot mar_mid_bot">
                        <p class="benisubtitel-ore color-ore pt0 pb0 pl0 mt30 blue_dip mar_res_top1">We look forward to speaking to you.</p>
                        <p>   <img src="<?php echo $url; ?>" alt="smile_blue" class="thank_img text-left"></p>
                     </div>
                     </form>
                     <!--<div class="msg-icon"><i class="fa fa-envelope"></i></div>-->
                  </div>
                  <div class="col-md-5 col-md-offset-1">
                     <article id="highlights">
                        <div class="profile-fsat-sec mobile-padi-top">
                           <?php the_field('refer_friend',$post->ID); ?>
                           <div class="right_side">
                           </div>
                        </div>
                     </article>
                     <div>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-12 col-md-offset-0 text-center">
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?php get_footer(); ?>