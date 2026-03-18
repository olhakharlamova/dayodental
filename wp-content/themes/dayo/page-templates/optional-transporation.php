<?php
   /**
    * Template Name: Optional Transporation Page
    */
   get_header(); 
   global $post;

   $banner_lg = get_field('banner_image_lg',$post->ID);
   $banner_sm = get_field('banner_image_sm',$post->ID);
   ?>
<div class="banner container2">
   <div class="banner-image pb_img">
      <img itemprop="image" class="ban_ht" alt="<?php echo $banner_lg['alt']; ?>" src="<?php echo $banner_lg['url']; ?>">
      <img itemprop="image" class="ban_sm" alt="<?php echo $banner_sm['alt']; ?>" src="<?php echo $banner_sm['url']; ?>">
   </div>
   <div class="banner-text what_dhob">
      <div class="banner-text-left">
         <h1 class="pb_txt who_weline"><?php the_field('banner_content',$post->ID); ?></h1>
      </div>
   </div>
</div>
<div>
<div class="container">
<div class="row">
   <div class="col-md-12">
      <!-- <div class="doctor-profile-sec pt50 pb30 pb30res"> -->
      <div class="doctor-profile-sec mar_top1 pb30res padd_mid_top2">
         <div class="row">
            <div class="col-md-8">
               <div class="comment-box mr30 mar_res_top mar_res_bot">
                  <h2 class="h1-main locaion-icon-head mb10 "><?php echo $post->post_title;?></h2>
                  <?php
                     $content = $post->post_content;
                     $content = apply_filters('the_content', $content);
                     $content = str_replace(']]>', ']]&gt;', $content);
                     echo $content;
                     ?>
               </div>
               <div class="step-sec-con why_padzero padd_res_top flt_none">
                  <div class="row">
                     <div class="col-md-12 col-sm-12 col-xs-12">
                        <h3 class="optin-main pb10 text-left"><?php the_field('first_table_title',$post->ID); ?></h3>
                        <!-- <div class="benifit mb0"> -->
                        <div class="mb0">
                           <div class="side-images ">
                              <table cellspacing="0" cellpadding="0" border="0" class="price_page chart optra_txleft">
                                 <tbody>
                                    <tr class="thead opt_trans">
                                       <td style="text-align: left;">&nbsp</td>
                                       <td style="text-align: left;">Regular Round Trip</td>
                                       <td style="text-align: left;">Extended Stay Round Trip</td>
                                    </tr>
                                    <?php 
                                       if( have_rows('first_table',$post->ID) ):
                                       $i=1;
                                       while ( have_rows('first_table') ) : the_row();
                                       ?>
                                    <tr class="<?php echo ($i%2==0)?'blue_row optrans':'white_row optrans1'; ?>">
                                       <td class="proced"><?php the_sub_field('fee');?></td>
                                       <td><?php the_sub_field('regular_round_trip');?></td>
                                       <td><?php the_sub_field('extended_stay_round_trip');?></td>
                                    </tr>
                                    <?php $i++; endwhile;  endif; ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-12 col-sm-12 col-xs-12 mt30 mar_res_top1">
                        <h3 class="optin-main pb10 text-left"><?php the_field('second_table_title',$post->ID); ?></h3>
                        <!-- <div class="benifit mb0"> -->
                        <div class="mb0">
                           <div class="side-images ">
                              <table cellspacing="0" cellpadding="0" border="0" class="price_page chart optra_txleft">
                                 <tbody>
                                    <tr class="thead opt_trans">
                                       <td style="text-align: left;">&nbsp</td>
                                       <td style="text-align: left;">Regular Round Trip</td>
                                       <td style="text-align: left;">Extended Stay Round Trip</td>
                                    </tr>
                                    <?php 
                                       if( have_rows('second_table_copy',$post->ID) ):
                                       $j=1;
                                       while ( have_rows('second_table_copy') ) : the_row();
                                       ?>
                                    <tr class="<?php echo ($j%2==0)?'blue_row optrans':'white_row optrans1'; ?>">
                                       <td class="proced"><?php the_sub_field('location');?></td>
                                       <td><?php the_sub_field('regular_round_trip');?></td>
                                       <td><?php the_sub_field('extended_stay_round_trip');?></td>
                                    </tr>

                                    

                                    <?php $j++; endwhile;  endif; ?>

                                    <tr>
                                       <td class="text-left" colspan="3"><br>*Arrival times may vary depending on traffic conditions and border crossing lines.</td>
                                    </tr>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>

                     <div class="col-md-12 mar_top2 pull-left text-left">Call us (877-987-3296) or <a itemprop="url" href="<?php echo LINK_URL.'/contact-dayo-dental/?pref=get-started-dayo'; ?>">Sign Up</a> To reserve a bus or van trip to the dentist in Los Algodones, Mexico.</div>
                  </div>
               </div>
            </div>
            <aside class="col-md-4">
               <div class="side-bar">
                  <div class="row">

                     <?php 
                        if( have_rows('video_section',$post->ID) ):
                        while ( have_rows('video_section') ) : the_row();
                        ?>
                     <div class="col-md-12 col-sm-4">
                        <p><?php the_sub_field('video_iframe');?></p>                          
                     </div>
                     <?php endwhile; endif; ?>

                     <?php if( have_rows('side_images',$post->ID) ):
                        while (have_rows('side_images',$post->ID) ) : the_row();
                        $side_img = get_sub_field('image');
                     ?>
                     <div class="col-md-12 col-sm-4">
                        <p><a href="javascript:void(0)"><img itemprop="image" src="<?php echo $side_img['url']; ?>"  alt="<?php echo $side_img['url']; ?>" class="img-responsive"/></a></p>
                     </div>
                     <?php endwhile; endif; ?> 

                  </div>
                  </div>
            </aside>
            </div>
         </div>
      </div>
   </div>
</div>
<div>
</div>
<?php get_footer(); ?>