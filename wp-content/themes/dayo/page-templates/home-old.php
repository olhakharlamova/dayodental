<?php
   /**
    * Template Name: Home Page
    */
   get_header(); 
   global $post;
   
   $content = apply_filters('the_content', $post->post_content); 
   $url = wp_get_attachment_url(get_post_thumbnail_id($post->ID));

   $banner_lg = get_field('banner_image',$post->ID);
   $banner_sm = get_field('mobile_banner_image',$post->ID);
   
    ?>

<section class="banner container2 bant bant_spemar">
   <div class="banner-image">
      <img class="ban_ht" alt="<?php echo $banner_lg['alt']; ?>" src="<?php echo $banner_lg['url']; ?>">
      <img class="ban_sm" alt="<?php echo $banner_sm['alt']; ?>" src="<?php echo $banner_sm['url']; ?>">
   </div>
   <div class="banner-text-home banner-text">
      <div class="banner-text-center">
         <h1 class="mar_res_top1">
            <p><?php the_field('banner_content', $post->ID); ?></p>
         </h1>
      </div>
      <div class="text-center"><a class="btn btn-warning btn-lg  btn-mobile-widt mt15 m-mb15 top_btndown banti mar_res_top mar_mid_top" href="<?php echo site_url('/contact-dayo-dental/')?>">Get a free dental estimate</a></div>
   </div>
</section>
<section class="">
   <div class="contain-sec1 padd_res_top2 padd_res_bot3">
      <div class="container">
         <div class="row mar_top2 bant mar_res_top">
            <div class="col-md-7 col-sm-6">
               <div class="leftt-desp1 ">
                  <div class="descp ">
                     <?php echo $content; ?>
                  </div>
               </div>
            </div>
            <div class="col-md-5 col-sm-6">
               <div class="side-images bant_spemar padd_res_top2"><img src="<?php echo $url; ?>" alt="" title="" class="img-responsive"</div>
            </div>
         </div>
      </div>
   </div>
</section>
<section class="container2">
   <div class="client-sapa">
      <div id="demo">
         <div class="container">
            <div class="row">
               <div class="span12">
                  <div id="owl-demo" class="owl-carousel">
                     <?php if( have_rows('client_logos',$post->ID) ):
                        while ( have_rows('client_logos',$post->ID) ) : the_row(); 
                        $logo = get_sub_field('logo');
                        ?>
                     <div class="item">
                        <img src="<?php echo $logo['url']; ?>" alt="<?php echo $logo['alt']; ?>" class="lazyOwl"/>
                     </div>
                     <!-- <div class="item">
                        <img src="<?php echo $logo['url']; ?>" alt="<?php echo $logo['alt']; ?>" class="lazyOwl"/>
                     </div> -->
                     <?php endwhile; endif; ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<section class="contain-sec pb50 padd_res_top2 pb30res padd_res_bot">
   <div class="container">
      <div class="row">
         <div class="col-md-12 text-center">
            <h2 class="h1-main mb15 mar_res_bot">The Dayo Dental Promise</h2>
         </div>
         <?php if( have_rows('dayo_dental_promise',$post->ID) ):
            while ( have_rows('dayo_dental_promise',$post->ID) ) : the_row();
            $icon_img = get_sub_field('icon');
             ?>
         <div class="col-md-6 col-sm-6 col-xs-12 mar_res_bot0 mar_top3">
            <div class="benifit">
               <img src="<?php echo $icon_img['url']; ?>" alt="<?php echo $icon_img['alt']; ?>" class="icon"/>
               <h3 class="benisubtitel"><?php the_sub_field('title'); ?></h3>
               <p class="beni-decsp">
                  <?php the_sub_field('description'); ?>
               </p>
               <div class="clearfix"></div>
               <a href="<?php the_sub_field('url'); ?>" class="learn-link mt5">Learn more</a>
            </div>
         </div>
         <?php endwhile; endif; ?>
         <div class="homogap"></div>
      </div>
   </div>
</section>
<section class="vation-sec">
   <div class="container2">
      <div class="vation-sec-con">
         <div class="row">
            <div class="col-md-5">
               <?php
               $dest_img = get_field('destination_image',$post->ID);
               ?>
               <img src="<?php echo $dest_img['url']; ?>" alt="<?php echo $dest_img['alt']; ?>" class="img-responsive mar_midauto"/>
            </div>
            <div class="col-md-7 text-center">
               <div class="right-desp p15 padd_zero padd_res_top">
                  <div class="descp ">
                     <div class="col-md-12 text-center">
                        <h2 class="h1-main white-text mar_top4 mar_res_top3 mar_mid_top mar_mid_bot"><?php the_field('destination_title',$post->ID); ?></h2>
                     </div>
                     <p class="white-text">
                        <?php the_field('destination_content',$post->ID); ?>
                     </p>
                     <div class="text-center"><a href="<?php echo site_url(); ?>/destinations/" class="btn btn-defult btn-lg  btn-mobile-widt mt15 m-mb15">Destinations</a></div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<section class="contain-sec pb0 padd_res_top3">
   <div class="container test-widt">
      <div class="row">
         <div class="col-md-12 text-center">
            <h2 class="h1-main mb15  mb30 brfind">Find beautiful smiles in beautiful places.</br> Choose your Mexico dental destination.</h2>
         </div>
         <?php if( have_rows('destinations',$post->ID) ):
            while ( have_rows('destinations',$post->ID) ) : the_row();
            $desti_logo = get_sub_field('image');
         ?>
         <div class="col-md-4 col-sm-6 col-xs-6">
            <div class="place-total ">
               <a href="<?php echo site_url().'/destinations/'.get_sub_field('page_link'); ?>">
               <span class="home_imgtx"><?php the_sub_field('title'); ?></span>
               <img src="<?php echo $desti_logo['url']; ?>" alt="<?php echo $desti_logo['alt']; ?>"/>
               </a>
            </div>
         </div>
         <?php endwhile; endif; ?>
      </div>
   </div>
</section>
<section class="container2">
   <div class=" client-sapa pb30res">
      <div class="row">
         <div class="col-md-12 text-center">
            <h2 class="h1-main mb15  mb30">What others are saying about Dayo Dental</h2>
            <?php if( have_rows('testimonials',$post->ID) ):
               $i=1;
               while ( have_rows('testimonials',$post->ID) ) : the_row(); ?>
            <div class="col-md-6  col-sm-6 col-xs-12 text-center">
               <div class="comment-box  <?php if($i==1){ echo 'ml23'; } else{ echo 'mr30'; } ?>">
                  <p>
                     <?php the_sub_field('message'); ?>
                     <span class="pull-right author"><?php the_sub_field('author'); ?></span>
                  </p>
                  <div class="arrow-down"></div>
               </div>
            </div>
            <?php $i++; endwhile; 
               endif; ?>
         </div>
      </div>
   </div>
</section>
<section>
   <div class="contain-sec  padd_res_top2 padd_res_bot3">
   <div class="container">
      <div class="row">
         <div class="col-md-6 col-sm-6">
            <div class="leftt-desp ">
               <div class="descp">
                  <h2 class="h1-main"><?php the_field('last_section_title',$post->ID); ?></h2>
                  <p><?php the_field('last_section_content',$post->ID); ?></p>
                  <div class="text-center"><a class="btn btn-defult btn-lg  btn-mobile-widt mt15 m-mb15" href="<?php echo site_url('/how-dayo-works/optional-transporation/')?>">Learn more</a></div>
               </div>
            </div>
         </div>
         <div class="col-md-6 col-sm-6">
            <div class="side-images ">
            <?php
            $last_image = get_field('last_section_image',$post->ID);
            ?>
            <img src="<?php echo $last_image['url']; ?>" alt="<?php echo $last_image['alt']; ?>" class="img-responsive"/></div>
         </div>
      </div>
   </div>
</section>
<?php get_footer(); ?>