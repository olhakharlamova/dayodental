<?php
   /**
    * Template Name: What is dayo Page
    */
   get_header(); 
   global $post;
   ?>

<div class="clearfix"></div>

<!-- Include banner -->
<?php include 'what-is-dayo-banner.php'; ?>


<!-- Include menu bar -->
<?php include 'what-is-dayo-menu.php'; ?>

<div class="pb40 padd_none mar_top3 mar_res_top">
   <div class="container">
      <div class="row">
         <div class="col-md-12 content-wrapper mar_res_bot mar_res_top1" id="contactdoctor">
            <div class="clearfix"></div>
            <div class="container no_paddfit">
               <div class="why_padzero1">
                  <div class="row">
                     <div class="mar_top1 mar_res_top">
                        <div class="whoisd-con what_paddinfo">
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
            <div>
               <div class="container no_paddfit">
                  <div class="step-sec-con why_padzero padd_res_top">
                     <div class="row ">
                        <div class="col-md-12 text-center">
                           <div class="step-auto-con mb30 mar_res_bot">
                           </div>
                        </div>
                     </div>   
                     <div class="row p_vmidt">
                        <?php 
                           if( have_rows('video_section',$post->ID) ):
                           while ( have_rows('video_section') ) : the_row();
                           ?>
                        <div class="col-md-6 col-sm-6">
                           <div class="benifit mar_res_top vmidt">
                              <?php the_sub_field('content');?>
                           </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                           <div class="benifit mb0">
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
                     </div>
                  </div>
               </div>
            </div>
            <?php //the_sub_field('image');
               //the_sub_field('content');
               ?>
            <?php 
               if( have_rows('content_section',$post->ID) ):
               $i=1;
               while ( have_rows('content_section') ) : the_row();
               $content_img  = get_sub_field('image');
               if($i%2 != 0){
               ?>
            <div>
               <div class="container no_paddfit">
                  <div class="step-sec-con border1top  padd_res_top padd_res_bot">
                     <div class="row p_vmidt">
                        <div class="col-md-6 col-sm-6 pici">
                           <div class="benifit vmidt mar_res_top3">
                              <?php the_sub_field('content');?>
                           </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                           <div class="benifit vmid mb0">
                              <div class="side-images mar_res_top2">
                                 <img itemprop="image" class="img-responsive whoisd-border mobile-mb30" title="<?php echo $content_img['title']; ?>" alt="<?php echo $content_img['alt']; ?>" src="<?php echo $content_img['url']; ?>" />
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php } else {?>  
            <div>
               <div class="container no_paddfit">
                  <div class="step-sec-con  border1top ">
                     <div class="row p_vmidt">
                        <div class="col-md-6 col-sm-6 ">
                           <div class="benifit mb0 vmidt">
                              <?php the_sub_field('content');?>
                           </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                           <div class="benifit vmid mb0">
                              <div class="side-images ">
                                 <img itemprop="image" class="img-responsive mobile-mt30" title="<?php echo $content_img['title']; ?>" alt="<?php echo $content_img['alt']; ?>" src="<?php echo $content_img['url']; ?>" />
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php } $i++; endwhile;  endif; ?>
            <div>
               <div class="container no_paddfit">
                  <div class="step-sec-con border1top why_padzero1 padd_res_bot">
                     <div class="row tici">
                        <div class="col-sm-12"><h2 class="h1-main txtmini">Your Exclusive Benefits through Dayo Dental:</h2></div>
                        <?php 
                           if( have_rows('exclusive_benefits',$post->ID) ):
                           while ( have_rows('exclusive_benefits') ) : the_row();
                           ?>
                        <div class="col-sm-6 mar_top4 mid_tickbox">
                           <div class="row">
                              <div class="col-xs-2">
                                 <img itemprop="image" class="tick_mar" src="<?php echo STATIC_URL; ?>assets/front/images/why-img-tick.png" alt="">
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
                        
                        <div class="mar_top5 mar_res_top3">
                           <div class="whoisd-con what_paddinfo text-center">
                              <?php the_field('recommended_by'); ?>
                           </div>
                        </div>

                        
                           <div class="col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">
                              <a itemprop="url" href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=get-started-dayo'; ?>">
                                 <div class="alert alert-info alert-ne exc_view">
                                    <div class="whatis_bluebox">
                                        
                                       <div class="ri8-ben88 text-center excexam "> <span> <small> 
                                          <div class="dark_font"> Get Started <img itemprop="image" src="<?php echo STATIC_URL; ?>assets/front/images/tol-aro.png"></div> </small> </span> 
                                       </div>

                                       <div class="left-ben88 excexam dark_font popo"> 
                                          <div class="dark_font">Receive U.S.-quality care and save up to 70%</div>
                                       </div>
                                    </div>
                                 </div>
                              </a>
                           </div>
                      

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
