<?php
   /**
    * Template Name: Truly Affordable Page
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
         <div class="col-md-12 content-wrapper mar_res_top1" id="contactdoctor">
            <div class="clearfix"></div>
            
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
           
                  <div class="step-sec-con mar_top3 why_padzero padd_res_top mar_res_top">
                     <div class="row p_vmidt">
                        
                        <div class="col-md-5 col-lg-5 col-sm-6">
                           <div class="benifit vmidt">
                              <?php the_field('first_section_content',$post->ID);?>
                           </div>
                        </div>
                        <div class="col-md-7 col-lg-7 col-sm-6">
                           <div class="mb0 vmid mar_res_top3">
                              <div class="side-images ">
                                 <table cellspacing="0" cellpadding="0" border="0" class="price_page chart trulyhide">
                                    <colgroup>
                                       <col align="left" width="225">
                                       <col align="left" width="155">
                                       <col align="left" width="80">
                                       <!-- <col align="center" width="74"> -->
                                       <col align="center" width="99">
                                    </colgroup>
                                    <tbody>
                                       <tr class="thead">
                                          <td style="text-align: left;">Common Treatments</td>
                                          <td class="text-left">U.S. Price</td>
                                          <td class="dayo text-left"><img itemprop="image" src="<?php echo STATIC_URL; ?>assets/front/images/logo-priceno.png" alt="tablelogo" class="aligncenter size-full wp-image-2318"></td>
                                          <!-- <td class="dayo text-center">Savings</td> -->
                                          <td style="text-align: center;">% Savings</td>
                                       </tr>
                                       <?php 
                                          if( have_rows('first_section_table',$post->ID) ):
                                              $i=1;
                                          while ( have_rows('first_section_table') ) : the_row();
                                          ?>
                                       <tr   itemscope itemtype="http://schema.org/IndividualProduct" itemid="#<?php the_sub_field('common_treatments');?>"  class="<?php echo ($i%2==0)?'blue_row optrans':'white_row optrans1'; ?>">

                                          <td itemprop="name" class="proced"><?php the_sub_field('common_treatments');?></td>
                                          <td>
                                         
                                          <?php the_sub_field('dayo_price');?>
                                            
                                          </td>
                                          <td class="dayo" itemprop="offers" itemscope itemtype="http://schema.org/AggregateOffer" >
                                             <link itemprop="additionalType" href="<?php echo STATIC_URL; ?>/how-dayo-dental-works/truly-affordable/" />
                                          <span itemprop="lowPrice">
                                          <?php the_sub_field('us_price');?>
                                           </span>
                                             
                                          </td>
                                          <!-- <td class="dayo"><?php the_sub_field('savings');?></td> -->
                                          <td><?php the_sub_field('%_savings');?></td>
                                       </tr>
                                       <?php $i++; endwhile;  endif; ?>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
             
            
                  <div class="step-sec-con border1top padd_res_top padd_res_bot">
                     <div class="row p_vmidt">
                        <div class="col-md-5 col-lg-5 col-sm-6 pici">
                           <div class="benifit vmidt ">
                              <?php the_field('second_section_content',$post->ID);?>
                           </div>
                        </div>
                        <div class="col-md-7 col-lg-7 col-sm-6">
                           <div class="vmid mb0 mar_res_top3 mar_res_bot3">
                              <div class="side-images ">
                                 <table cellspacing="0" cellpadding="0" border="0" class="price_page chart trulyhide">
                                    <colgroup>
                                       <col align="left" width="225">
                                       <col align="left" width="155">
                                       <col align="left" width="80">
                                       <!-- <col align="center" width="74"> -->
                                       <col align="left" width="99">
                                    </colgroup>
                                    <tbody>
                                       <tr class="thead">
                                          <td style="text-align: left;">Common Treatments</td>
                                          <td class="text-left">Dentist's Typical Price</td>
                                          <td class="dayo text-left"><img  itemprop="image" src="<?php echo STATIC_URL; ?>assets/front/images/logo-priceno.png" alt="tablelogo" class="aligncenter size-full wp-image-2318"></td>
                                          <!-- <td class="dayo text-center">Savings</td> -->
                                          <td>% Savings</td>
                                       </tr>
                                       <?php 
                                          if( have_rows('second_section_table',$post->ID) ):
                                             $i=0;
                                          while ( have_rows('second_section_table') ) : the_row();
                                          ?>
                                       <tr itemscope itemtype="http://schema.org/IndividualProduct" itemid="#<?php the_sub_field('common_treatments');?>"  class="<?php echo ($i%2==0)?'blue_row optrans':'white_row optrans1'; ?>">
                                          <td itemprop="name" class="proced"><?php the_sub_field('common_treatments');?></td>
                                          <td><?php the_sub_field('dayo_price');?></td>
                                          <td class="dayo" itemprop="offers" itemscope itemtype="http://schema.org/AggregateOffer" >
                                             <link itemprop="additionalType" href="<?php echo STATIC_URL; ?>/how-dayo-dental-works/truly-affordable/" />
                                          <span itemprop="lowPrice">
                                          <?php the_sub_field('us_price');?>
                                           </span>
                                             
                                          </td>
                                          
                                          <td><?php the_sub_field('%_savings');?></td>
                                       </tr>
                                       <?php $i++; endwhile;  endif; ?>
                                    </tbody>
                                 </table>

                                 <div class="mar_top1 trully_texti">* Prices and discounts vary for different dental practices and procedures. See individual doctor profile for prices per location.</div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
              
            
                  <div class="step-sec-con  border1top ">
                     <div class="row p_vmidt">
                        <div class="col-md-6 col-sm-6 ">
                           <div class="benifit mb0 vmidt">
                              <?php the_field('third_section_content',$post->ID);?>
                           </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                           <div class="benifit mb0 vmid mar_res_top3">
                              <div class="side-images">
                              <?php
                              $third_img = get_field('third_section_image',$post->ID);
                              ?>
                              <img itemprop="image" class="img-responsive mobile-mt30" alt="<?php echo $third_img['alt'];?>" src="<?php echo $third_img['url'];?>"/>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               
            
                  <div class="step-sec-con border1top padd_res_top padd_res_bot">
                     <div class="row p_vmidt">
                        <div class="col-md-6 col-sm-6 pici vmidt">
                           <div class="benifit mar_top5 mar_res_top3">
                              <?php the_field('fourth_section_content',$post->ID);?>
                           </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                           <div class="benifit mb0 vmid mar_res_top3">
                              <div class="side-images">
                              <?php
                              $fourth_img = get_field('fourth_section_image',$post->ID);
                              ?>
                              <img itemprop="image" class="img-responsive mobile-mb30 mar_res_bot" alt="<?php echo $fourth_img['alt'];?>" src="<?php echo $fourth_img['url'];?>">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               
            <div>
            </div>
            <div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<div class="container ">
   <div class="step-sec-con border1top why_padzero1 pb30res">
      <div class="row tici">
          <div class="col-sm-12"><h2 class="h1-main">Your Exclusive Savings Benefits Through Dayo Dental:</h2></div>
         <div class="clearfix"></div>
         <?php 
            if( have_rows('fifth_section_bullets',$post->ID) ):
            $j=1;
            while ( have_rows('fifth_section_bullets') ) : the_row();
            ?>
         <div class="col-sm-6 mar_top3 mid_tickbox">
            <div class="row">
               <div class="col-xs-2">
                  <img itemprop="image" src="<?php echo STATIC_URL; ?>assets/front/images/why-img-tick.png" alt="">
               </div>
               <div class="col-xs-10">
                  <h3 class="benisubtitel text-left why_marzero trul_colo"><?php the_sub_field('title');?></h3>
                  <p class="con_subheading text-left mar_top1"><?php the_sub_field('description');?></p>
               </div>
            </div>
         </div>
         <?php 
            if($j%2==0){
               echo '<div class="clearfix"></div>';
            }
            $j++; endwhile;  endif; ?>

         <div class="border1b mar_top4 mar_res_top3"></div>   
            
         <div class="col-md-12 mar_top5 mar_res_top3 padd_res_bot">
            <div class="whoisd-con">
               <?php the_field('last_section',$post->ID);?>
            </div>
         </div>

          <div class="col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2 mar_big_bot3">
            <a itemprop="url" href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=get-started-dayo'; ?>">
              <div class="alert alert-info alert-ne exc_view">
                  <div class="whatis_bluebox">
                      
                      <div class="ri8-ben88 text-center excexam "> <span> <small> 
                       <div class="dark_font"> Get Started <img itemprop="image" src="<?php echo STATIC_URL; ?>assets/front/images/tol-aro.png"></div> </small> </span> </div>

                      <div class="left-ben88 excexam dark_font popo"> 
                        <div class="dark_font">Get the smile you want, at a price you can afford.</div>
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