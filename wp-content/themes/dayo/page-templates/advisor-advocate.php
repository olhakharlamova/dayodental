<?php
   /**
    * Template Name: Advisor and Advocate Page
    */
   get_header(); 
   global $post;
?>

<!-- <section class="container2">
   <div class="border1b"></div>
</section> -->

<div class="clearfix"></div>
<!-- Include banner -->
<?php include 'what-is-dayo-banner.php'; ?>

<!-- Include menu bar -->
<?php include 'what-is-dayo-menu.php'; ?>

<div class="padd_none mar_top3 mar_res_top">
   <div class="container">
      <div class="row">
         <div class="content-wrapper mar_res_bot mar_res_top1" id="contactdoctor">
            <div class="clearfix"></div>
            <div class="container">
               <div class="why_padzero1">
                  <div class="row">
                     <div class="col-md-12 mar_top1 mar_res_top">
                        <div class="whoisd-con ">
                           <?php
                           $content = $post->post_content;
                           $content = apply_filters('the_content', $content);
                           $content = str_replace(']]>', ']]&gt;', $content);
                           echo $content;
                           ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <?php 
            if( have_rows('content_section',$post->ID) ):
            $i=1;
            while ( have_rows('content_section') ) : the_row();
            $image = get_sub_field('image');
            if($i%2 != 0){
            ?>
            <div>
               <div class="container ">
                  <div class="step-sec-con <?php if($i==1){ echo 1;} ?>border1top why_padzero padd_res_top">

                     <div class="row">
                        <div class="col-md-12 text-center">
                           <div class="step-auto-con mb50 mar_res_bot">
                           </div>
                        </div>
                     </div>

                     <div class="row p_vmidt">
                        
                        <div class="col-md-6 col-sm-6">
                           <div class="benifit vmidt ">
                              <?php the_sub_field('content');?>
                           </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                           <div class="benifit vmid mb0 mar_res_top3">
                              <div class="side-images ">
                                <img itemprop="image" class="img-responsive mobile-mb30 mar_res_bot" alt="<?php echo $image['alt']; ?>" src="<?php echo $image['url']; ?>">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php } else {?> 
            <div>
               <div class="container ">
                  <div class="step-sec-con border1top padd_res_top padd_res_bot">
                     <div class="row p_vmidt">
                       
                        <div class="col-md-6 col-sm-6 pici">
                           <div class="benifit vmidt ">
                              <?php the_sub_field('content');?>
                           </div>
                        </div>

                         <div class="col-md-6 col-sm-6">
                           <div class="benifit vmid mb0 mar_res_top3">
                              <div class="side-images "><img itemprop="image" class="img-responsive mobile-mb30" alt="<?php echo $image['alt']; ?>" src="<?php echo $image['url']; ?>">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php } $i++; endwhile;  endif; ?>
            
            
</div>
</div>
</div>
</div>
</div>
               <div class="container ">
                  <div class="step-sec-con border1top why_padzero1">
                     <div class="row tici">
                        <?php the_field('pre_screening_content',$post->ID); ?>

                       <div class="clearfix"></div>



                       <?php 
                        if( have_rows('pre_screening_bullets',$post->ID) ):
                        while ( have_rows('pre_screening_bullets') ) : the_row();
                        ?>
                        <div class="col-sm-6 mar_top3 mid_tickbox1">
                           <div class="row">
                              <div class="col-xs-2">
                                 <img itemprop="image" src="<?php echo STATIC_URL;?>assets/front/images/why-img-tick.png" alt="">
                              </div>
                              <div class="col-xs-10">
                                 <h3 class="benisubtitel text-left why_marzero trul_colo"><?php the_sub_field('title'); ?></h3>
                                 <p class="con_subheading text-left mar_top1"><?php the_sub_field('description'); ?></p>
                              </div>
                           </div>
                        </div>
                         <?php endwhile;  endif; ?>
                        

                        <div class="clearfix"></div>


                        <div class="border1b mar_top4 mar_res_top3"></div>
                       <div class=" mar_top5 mar_res_top2"></div>


                        <div class="col-sm-12">
                           <div class="row">
                               <div class="benifit_go mar_top5 mb0 mar_res_bot padd_res_bot">
                                    <?php the_field('maintenance_standards_content',$post->ID); ?>


                                 </div>

                              <div class="col-sm-6">
                                 
                                 <?php 
                                 /*if( have_rows('maintenance_standards_bullets',$post->ID) ):
                                 while ( have_rows('maintenance_standards_bullets') ) : the_row();
                                 ?>
                                 <div class="row  mar_top3">
                                    <div class="col-xs-2">
                                       <img src="<?php echo base_url();?>assets/front/images/why-img-tick.png" alt="">
                                    </div>
                                    <div class="col-xs-10">
                                       <h3 class="benisubtitel text-left why_marzero"><?php //the_sub_field('title'); ?></h3>
                                       <p class="con_subheading text-left mar_top1"><?php //the_sub_field('description'); ?></p>
                                    </div>
                                 </div>
                                 <?php endwhile;  endif;*/ ?>

                              </div>
                              <!-- <div class="col-sm-6">
                                 <h3 class="benisubtitel text-center mar_top5">Featured Doctor </h3>
                              </div> -->


                              <div class="col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2 mar_big_bot3">
                                <a itemprop="url" href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=get-started-dayo'; ?>">
                                  <div class="alert alert-info alert-ne exc_view">
                                      <div class="advis_bluebox">
                                          
                                          <div class="ri8-ben88 text-center excexam mt0"> <span> <small> 
                                           <div class="dark_font"> Talk to Dayo Dental <img itemprop="image" src="<?php echo STATIC_URL;?>assets/front/images/tol-aro.png"></div> </small> </span> </div>

                                          <div class="left-ben88 excexam dark_font popo"> 
                                            <div class="dark_font">It's Free + Easy.</div>
                                          </div>
                                      </div>
                                  </div>
                                </a>
                            </div>




                         

                           </div>

                        </div>



                        <!-- <div class="col-md-12 mar_top8 pb50 mar_res_top3 padd_res_bot">
                           <div class="whoisd-con">
                              <?php //the_field('last_section'); ?>
                           </div>
                        </div> -->
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?php get_footer(); ?>

<!-- Include menu bar scripts-->
<?php include 'what-is-dayo-menu-scripts.php'; ?>

