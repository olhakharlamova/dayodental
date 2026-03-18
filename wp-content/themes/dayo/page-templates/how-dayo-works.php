<?php
   /**
    * Template Name: How Dayo Works Page
    */
   get_header(); 
   global $post;
   $banner_lg = get_field('banner_image_lg',$post->ID);
   $banner_sm = get_field('banner_image_sm',$post->ID);
   ?>
<!-- <section class="container2">
   <div class="border1b"></div>
</section> -->
<div class="clearfix"></div>
<!-- Include banner -->
<?php //include 'what-is-dayo-banner.php'; ?>
<div class="padd_none anna">
   <div class="banner container2">
      <div class="banner-image pb_img">
         <img itemprop="image" class="ban_ht" alt="<?php echo $banner_lg['alt']; ?>" src="<?php echo $banner_lg['url']; ?>">
         <img itemprop="image" class="ban_sm" alt="<?php echo $banner_sm['alt']; ?>" src="<?php echo $banner_sm['url']; ?>">
      </div>
      <div class="banner-text what_dhob">
         <div class="banner-text-left">
            <h1 class="pb_txt who_weline"><?php the_field('banner_contentt',$post->ID); ?>
            </h1>
         </div>
      </div>
   </div>
</div>
<!-- Include menu bar -->
<?php include 'what-is-dayo-menu.php'; ?>
<div class="container2">
   <div class="step-sec mar_top3">
      <div class="row">
         <div class="col-md-12">
            <h3 class="con_subheading">STEP 1</h3>
            <h2 class="h1-main"><?php the_field('step_1_title',$post->ID);?></h2>
         </div>
      </div>
   </div>
</div>
<div class="container">
   <div class="step-sec-con padd_res_bot2">
      <div class="row">
         <div class="col-md-12">
            <div class="step-auto-con">
               <p class="con_subheading"><?php the_field('step_1_content',$post->ID);?></p>
               <div class="text-center"><a itemprop="url" href="<?php echo LINK_URL.'/contact-dayo-dental/'; ?>" class="btn btn-warning btn-lg  btn-mobile-widt mt30 m-mb15">Need help? Call us</a></div>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="container2 ">
   <div class="step-sec">
      <div class="row">
         <div class="col-md-12">
            <h3 class="con_subheading">STEP 2</h3>
            <h2 class="h1-main"><?php the_field('step_2_title',$post->ID);?></h2>
         </div>
      </div>
   </div>
</div>
<p class="clearfix">&nbsp;</p>
<div>
   <div class="container ">
      <div class="">
         <div class="row">
            <div class="col-md-12 text-center mar_top3 mar_res_top2">
               <div class="">
                  <p class="con_subheading"><?php the_field('step_2_subtitle',$post->ID);?></p>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?php 
   if( have_rows('step_2_content',$post->ID) ):
   $i=1;
   while ( have_rows('step_2_content') ) : the_row();
   $step2_icon = get_sub_field('icon');
   $step2_img  = get_sub_field('image');
   ?>
<div>
   <div class="container ">
      <div class="step-sec-con padd_res_bot <?php echo ($i!=1)?'border1top':''; ?>">
         <div class="row p_vmidt">
            <div class="col-md-6 col-sm-6 <?php echo ($i%2==0)?'pici':''; ?>">
               <div class="benifit vmidt">
                  <img itemprop="image" src="<?php echo $step2_icon['url']; ?>" alt="<?php echo $step2_icon['alt']; ?>">
                  <h3 class="benisubtitel mar_res_top3"><?php the_sub_field('title');?></h3>
                  <p class="con_subheading txtmini mar_res_bot3"><?php the_sub_field('content');?></p>
               </div>
            </div>
            <div class="col-md-6 col-sm-6">
               <div class="benifit mb0 mobnai">
                  <div class="side-images ">
                  <img itemprop="image" class="img-responsive" src="<?php echo $step2_img['url']; ?>" alt="<?php echo $step2_img['alt']; ?>">
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?php $i++; endwhile;  endif; ?>
<div class="container2 ">
   <div class="step-sec">
      <div class="row">
         <div class="col-md-12">
            <h3 class="con_subheading">STEP 3</h3>
            <h2 class="h1-main"><?php the_field('step_3_title',$post->ID);?></h2>
         </div>
      </div>
   </div>
</div>
<div class="">
   <div class="container ">
      <div class="step-sec-con ">
         <div class="row p_vmidt">
            <div class="col-md-7 col-sm-6">
               <div class="leftt-desp1 vmidt">
                  <div class="descp vlinenot scho">
                     <p><?php the_field('step_3_content',$post->ID);?>
                     </p>
                     <div class="text-center"><a itemprop="url" href="<?php echo LINK_URL.'/contact-dayo-dental/'; ?>" class="btn btn-warning btn-lg  btn-mobile-widt mt15 m-mb15">Need help? Call us</a></div>
                  </div>
               </div>
            </div>
            <div class="col-md-5 col-sm-6">
               <div class="benifit side-images mar_res_top2">
               <?php
               $step3_img  = get_field('step_3_image');
               ?>
               <img itemprop="image" class="img-responsive mobile-mb30" src="<?php echo $step3_img['url']; ?>" alt="<?php echo $step3_img['alt']; ?>">
               </div>
            </div>
         </div>
      </div>
   </div>
</div>


<div class="container">

<div class="border1b mb30 mar_res_top3"></div>

   <div class="row mt50">
      <div class="col-sm-12">
         <div class="dayo_work">
            How Dayo Dental Helps You
         </div>
      </div>
   </div>
   <div class="row mar_top5 pb10 mar_res_top1 padd_res_bot3 chok">
      <?php 
         if( have_rows('how_dayo_works',$post->ID) ):
         $w=1;
         while ( have_rows('how_dayo_works') ) : the_row();
         ?>
      

      <div class="col-sm-4 clear_full koko">
      <hr>
         <div class="dayo_wkleft"><img  itemprop="image" src="<?php echo STATIC_URL; ?>assets/front/images/Works_flow<?php echo $w;?>.jpg"> </div>
         <div class="dayo_wkright">
            <?php the_sub_field('content');?>
         </div>
      </div>
      <?php $w++; endwhile;  endif; ?>




   </div>

   <div class="col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2 mar_big_bot3 mt30">
      <a  itemprop="url" href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=get-started-dayo'; ?>">
         <div class="alert alert-info alert-ne exc_view">
            <div class="how_bluebox">
                
               <div class="ri8-ben88 text-center excexam "> <span> <small> 
                 <div class="dark_font"> Get Started <img itemprop="image" src="<?php echo STATIC_URL; ?>assets/front/images/tol-aro.png"></div> </small> </span> 
               </div>

               <div class="left-ben88 excexam dark_font popo"> 
                  <div class="dark_font">Get a free Mexico dental estimate now.</div>
               </div>
            </div>
         </div>
      </a>
   </div>

</div>
<?php get_footer(); ?>
<!-- Include menu bar scripts-->
<?php include 'what-is-dayo-menu-scripts.php'; ?>