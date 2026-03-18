<?php
/**
 * Template Name: Steps Page
 */
get_header(); 
global $post;


 ?>
      <section class="banner container2">
         <div class="banner-image">
            <img itemprop="image" src="<?php the_field('banner_image', $post->ID); ?>" alt="banner" titel="banner1" />
         </div>
         <div class="banner-text">
            <div class="banner-text-left mar_top6">
               <h1 class="who_weline12">
                <?php the_field('banner_content', $post->ID); ?>
               </h1>
            </div>
         </div>
      </section>

      <section class="container2">
        <div class="step-sec">
        <div class="row">
          <div class="col-md-12">
            <h3 class="con_subheading">STEP 1</h3>
            <h2 class="h1-main"><?php the_field('step1_title', $post->ID); ?></h2>
          </div>
        </div>
      </div>
    </section>

      <section class="container">
        <div class="step-sec-con">
        <div class="row">
          <div class="col-md-12">
            <div class="step-auto-con">
            <p class="con_subheading"><?php the_field('step1_content', $post->ID); ?></p>
<div class="text-center"><a href="#" class="btn btn-warning btn-lg  btn-mobile-widt mt30 m-mb15">Need help? Call us</a></div>
            </div>
           
          </div>
        </div>
      </div>
      </section>

      <section class="container2 ">
        <div class="step-sec">
        <div class="row">
          <div class="col-md-12">
            <h3 class="con_subheading">STEP 2</h3>
            <h2 class="h1-main"><?php the_field('step2_title', $post->ID); ?></h2>
          </div>
        </div>
      </div>
      </section>

      <section>
       <div class="container ">
          <div class="">
            <div class="row">
              <div class="col-md-12 text-center">
            <div class="step-auto-con">
            <p> &nbsp; </p><p> &nbsp; </p>
            <p class="con_subheading"><?php the_field('step2_tagline', $post->ID); ?></p>
            </div>
          </div>
         </div>
      </div></div>
</section>

<?php if( have_rows('step_2_details',$post->ID) ):
      $i=1;
      while ( have_rows('step_2_details',$post->ID) ) : the_row(); 
    ?>
      <section>
       <div class="container ">
          <div class="step-sec-con <?php if($i != 1){ echo 'border1top'; }?>">
            <div class="row">
               <div class="col-md-6 col-sm-6">
                  <?php if($i%2 != 0){?>
                  <div class="benifit mb0">
                     <img itemprop="image" class="icon" src="<?php the_sub_field('icon'); ?>">
                     <h3 class="benisubtitel"><?php the_sub_field('icon_title'); ?></h3>
                     <p class="con_subheading"><?php the_sub_field('content'); ?>
                     </p>
                  </div>
                  <?php } ?>
                  <?php if($i%2 == 0){?>
                  <div class="benifit mb0">
                    <div class="side-images "><img itemprop="image" class="img-responsive" titel="hgg" alt="df" src="<?php the_sub_field('image'); ?>">
                    </div>
                  </div>
                  <?php } ?>
               </div>
               <div class="col-md-6 col-sm-6">
                <?php if($i%2 != 0){?>
                <div class="benifit mb0">
                  <div class="side-images "><img itemprop="image" class="img-responsive" titel="hgg" alt="df" src="<?php the_sub_field('image'); ?>">
                  </div>
               </div>
               <?php } ?>
               <?php if($i%2 == 0){?>
               <div class="benifit mb0">
                   <img itemprop="image" class="icon" src="<?php the_sub_field('icon'); ?>">
                   <h3 class="benisubtitel"><?php the_sub_field('icon_title'); ?></h3>
                   <p class="con_subheading"><?php the_sub_field('content'); ?>
                   </p>
                </div>
                <?php } ?>
            </div>
         </div>
      </div></div>
</section>
<?php $i++; endwhile; endif; ?>
     

<section class="container2 ">
        <div class="step-sec">
        <div class="row">
          <div class="col-md-12">
            <h3 class="con_subheading">STEP 3</h3>
            <h2 class="h1-main"><?php the_field('step3_title', $post->ID); ?></h2>
          </div>
        </div>
      </div>
      </section>

<section class="">
        <div class="container ">
          <div class="step-sec-con">
          
            <div class="row">
               <div class="col-md-7 col-sm-6">
                  <div class="leftt-desp1 ">
                     <div class="descp">
                        
                        <p><?php the_field('step3_content', $post->ID); ?></p>
                        <div class="text-center"><a href="#" class="btn btn-warning btn-lg  btn-mobile-widt mt15 m-mb15">Need help? Call us</a></div>
                     </div>
                  </div>
               </div>
               <div class="col-md-5 col-sm-6">
                  <div class="side-images "><img itemprop="image" class="img-responsive" title="" alt="" src="<?php the_field('Step3_image', $post->ID); ?>">
               </div>
            </div>
         </div>
       </div>
      </div>
  </section>

<?php get_footer(); ?>