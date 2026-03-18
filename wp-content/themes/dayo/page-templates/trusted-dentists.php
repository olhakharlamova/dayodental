<?php
   /**
    * Template Name: Trusted Dentists Page
    */
   get_header(); 
   global $post;
   ?>

<div class="clearfix"></div>
<!-- Include banner -->
<?php include 'what-is-dayo-banner.php'; ?>

<!-- Include menu bar -->
<?php include 'what-is-dayo-menu.php'; ?>
<div class="padd_none mar_top3 mar_res_top">
   <div class="container">
      <div class="row">
         <div class="col-md-12 content-wrapper mar_res_bot mar_res_top1" id="contactdoctor">
            <div class="clearfix"></div>
            <div class="">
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
            $content_img  = get_sub_field('image');
            
            $ser_url=LINK_URL.'/';
           $imgl=str_replace($ser_url, STATIC_URL, $content_img['url']);
          
            if($i%2 != 0){
            ?>
            <div>
               <div class="grp ">
                  <div class="step-sec-con <?php if($i==1){ echo 1;} ?>border1top padd_res_top">
                     <div class="row p_vmidt" >
                        
                        <div class="col-md-6 col-sm-6 ">
                           <div class="benifit vmidt  ">
                              <?php the_sub_field('content');?>
                           </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                           <div class="benifit vmid mb0">
                              <div class="side-images mar_res_top3">
                                <img itemprop="image" class="img-responsive mobile-mb30 mar_res_bot" alt="<?php echo $content_img['title']; ?>" src="<?php echo $imgl; ?>" />
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php } else {?> 
            <div>
               <div class=" grp ">
                  <div class="step-sec-con border1top padd_res_top padd_res_bot">
                     <div class="row p_vmidt" >
                       
                        <div class="col-md-6 col-sm-6 pici ">
                           <div class="benifit vmidt ">
                              <?php the_sub_field('content');?>
                           </div>
                        </div>

                         <div class="col-md-6 col-sm-6">
                           <div class="benifit vmid mb0">
                              <div class="side-images mar_res_top3"><img  itemprop="image" class="img-responsive mobile-mb30"  alt="<?php echo $content_img['title']; ?>" src="<?php echo $content_img['url']; ?>" />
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
                  <div class="step-sec-con border1top why_padzero1 padd_res_bot2">
                     <div class="row tici">
                        
                        <?php the_field('pre_screening_content',$post->ID); ?>

                       <div class="clearfix"></div>


                     <ul class="trus_tist">
                       <?php 
                        if( have_rows('pre_screening_bullets',$post->ID) ):
                        while ( have_rows('pre_screening_bullets') ) : the_row();
                        ?>

                        
                        <li>
                        <div class="col-sm-12 mar_top3 mid_tickbox">
                           <div class="row">
                              <div class="col-xs-2">
                                 <img itemprop="image" src="<?php echo STATIC_URL; ?>assets/front/images/why-img-tick.png" alt="">
                              </div>
                              <div class="col-xs-10">
                                 <h3 class="benisubtitel text-left why_marzero trul_colo"><?php the_sub_field('title'); ?></h3>
                                 <p class="con_subheading text-left mar_top1"><?php the_sub_field('description'); ?></p>
                              </div>
                           </div>
                        </div>
                        </li>
                      

                         <?php endwhile;  endif; ?>
                      </ul>

                        <div class="clearfix"></div>



                       <div class="border1b mar_top4 mar_res_top3"></div>


                        <div class="col-sm-12 mar_top2 mar_res_top1">
                           <div class="row">
                               

                              <div class="col-sm-6">
                                 <div class="benifit_go mar_top5 padd_res_bot chanchun ">
                                    <?php the_field('maintenance_standards_content',$post->ID); ?>
                                 </div>
                                 
                                 <?php 
                                 if( have_rows('maintenance_standards_bullets',$post->ID) ):
                                 while ( have_rows('maintenance_standards_bullets') ) : the_row();
                                 ?>
                                 <div class="row  mar_top3">
                                    <div class="col-xs-2">
                                       <img itemprop="image" src="<?php echo STATIC_URL; ?>assets/front/images/why-img-tick.png" alt="">
                                    </div>
                                    <div class="col-xs-10">
                                       <h3 class="benisubtitel text-left why_marzero"><?php the_sub_field('title'); ?></h3>
                                       <p class="con_subheading text-left mar_top1"><?php the_sub_field('description'); ?></p>
                                    </div>
                                 </div>
                                 <?php endwhile;  endif; ?>

                              </div>
                              <div class="col-sm-5 col-sm-offset-1">
                                 <div class="col-md-12 col-sm-12"><h3 class="benisubtitel mb30 text-left mar_top2">Featured Doctor </h3></div>
                                 <?php 
                                    $all_details = user_details(array('id' => 243)); 
                                    $profile_img = user_details_image(array('commonname' => $all_details[0]['commonname'],'profile'=>1)); 
                                 ?>
                                 <div class="col-md-4 col-sm-4 col-xs-4">
                                    <?php 
                                    if (!empty($profile_img)) { 
                                       echo '<img itemprop="image" src="'.STATIC_URL . 'upload/doctor/' . $profile_img[0]['img_name'].'" alt="'.$all_details[0]['fullname'].'" class="img-responsive img-circle" title="'.$all_details[0]['fullname'].'"/>';
                                    
                                    } else { 
                                       echo '<img itemprop="image" src="'.STATIC_URL.'assets/front/images/Dayo-SmallSeal.jpg" alt="'.$all_details[0]['fullname'].'" class="img-responsive img-circle" title="'.$all_details[0]['fullname'].'" />';  
                                    } ?>
                                 </div>
                                 <div class="col-md-8 col-sm-8 col-xs-8 text-left">
                                    <div class="h3 doc_name search_listx">
                                       <b><?php echo $all_details[0]['fullname']; ?></b>
                                    </div>
                                    <p  class="ninoa">
                                       <span><?php echo $all_details[0]['year_of_passing'] ?> years experience</span><br />
                                    </p>
                                 </div>
                                 <div class="col-md-12 col-sm-12">
                                    <?php 
                                    $career_highlights = json_decode($all_details[0]['career_highlights']);
                                    if (!empty($career_highlights)) { 
                                       echo '<ul class="areas text-left">';
                                       foreach ($career_highlights as $career_highlight) { 
                                        echo '<li>'.$career_highlight.'</li>';
                                        }
                                        echo '</ul>';
                                    } ?>
                                 </div>

                              </div>
                           </div>

                        </div>

                        <div class="clearfix"></div>

                        <div class="border1b mar_top4 mar_res_top3"></div>


                        <div class="col-md-12 mar_top5  mar_res_top3 padd_res_bot">
                           <div class="whoisd-con">
                              <?php the_field('last_section'); ?>
                           </div>
                        </div>

                        <div class="col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2 mar_big_bot3">
                           <a itemprop="url" href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=get-started-dayo'; ?>">
                             <div class="alert alert-info alert-ne exc_view">
                                 <div class="trus_bluebox">
                                     
                                     <div class="ri8-ben88 text-center excexam "> <span> <small> 
                                      <div class="dark_font"> Talk to Dayo Dental <img itemprop="image" src="<?php echo STATIC_URL; ?>assets/front/images/tol-aro.png"></div> </small> </span> </div>

                                     <div class="left-ben88 excexam dark_font popo"> 
                                       <div class="dark_font">Avoid guesswork. Choose trusted dentistry.</div>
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

