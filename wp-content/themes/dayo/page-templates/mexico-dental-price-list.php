<?php 
   /** 
   * Template Name: Mexico Dental Price List Page 
   */ 
   get_header(); 
   global $post; 
   ?>

   <section class="container2"> <div class="border1b"></div> </section>
<div class="pb30 padd_none mar_top2 mar_big_top padd_big_bot">
   <!-- start main -->
   <div class="container">


      <div class="row">
         <div id="contactdoctor" class="col-md-12 content-wrapper mar_res_bot3 ">
            <div class="sec_bot mar_res_top1 mar_res_bot3 padd_res_top mexonot" id="Comparison">
            	<h1 class="review-main cre_full">Sample Dental Prices in Mexico</h1>
               <h2 class="why-main mb20"><?php the_field('table_title',$post->ID); ?></h2>

               <div class="">
               <div class="row ">
                  <div class="col-sm-12">

                  <table cellspacing="0" cellpadding="0" border="0" class="price_page  chart market_table pri_list price_pagelist">
                        <colgroup>
                           <col width="100" align="left">
                           <col width="200" align="center">
                           <col width="120" align="center">
                           <col width="100" align="center">
                           <col width="120" align="center">
                           <col width="100" align="center">
                           <col width="100" align="center" class="cost_none">
                        </colgroup>
                       
                           <tr  class="thead marhed navoi">
                              <td>ADA Code</td>
                              <td class=" text-left">Dental Procedure</td>
                              <td style="text-align: left;">Unit</td>
                              <td style="text-align: left;">US Prices</td>
                              <td class="dayoji" style="text-align: left;">Dayo Dental Preferred</td>
                              <td style="text-align: left;">Savings</td>
                              <td>% Savings</td>
                           </tr>
                        
                        
                     </table>
                     <div class="pricehead">
                     <table cellspacing="0" cellpadding="0" border="0" class="price_page  chart market_table pri_list mb50 price_pagelist1">
                        <colgroup>
                           <col width="125" align="left">
                           <col width="260" align="center">
                           <col width="160" align="center">
                           <col width="150" align="center">
                           <col width="130" align="center">
                           <col width="150" align="center">
                           <col width="90" align="center" class="cost_none">
                        </colgroup>
                       
                        <tbody class="">
                          <?php
                          if(have_rows('pricing_table',$post->ID)): 
                          while(have_rows('pricing_table',$post->ID)):the_row();
                          ?>
                           <tr>
                              <td colspan="6">
                                 <h3 class="featured_dentist_title text-left mexipolo  mar_top4 mar_res_top1 mar_mid_top2"><?php the_sub_field('title'); ?></h3>
                              </td>
                             
                           </tr>
                           <?php
                           $i=1;
                           if(have_rows('table',$post->ID)): 
                           while(have_rows('table',$post->ID)):the_row();
                           ?>
                           <tr class="<?php echo ($i%2==0)?'blue_row':'white_row'; ?> marden_imp navoi">
                              <td class="proced"><?php the_sub_field('ada_code'); ?></td>
                              <td class=""><?php the_sub_field('dental_procedure'); ?></td>
                              <td><?php the_sub_field('unit'); ?></td>
                              <td><?php the_sub_field('us_prices'); ?></td>
                              <td class="dayoji"><?php the_sub_field('dayo_dental_preferred'); ?></td>
                              <td><?php the_sub_field('savings'); ?></td>
                              <td><?php the_sub_field('%_savings'); ?></td>
                           </tr>
                           <?php
                           $i++;
                           endwhile; // endwhile table
                           endif; // endif table
                           
                           endwhile; // endwhile pricing_table
                           endif; // endif pricing_table
                           ?>
                        </tbody>
                     </table>
                     </div>

                     
                  </div>
               </div>
               </div>
            </div>
            <div class="clearfix"></div>
         </div>
      </div>
   </div>
</div>
<script src="<?php echo STATIC_URL; ?>assets/front/js/script.js"></script>
<?php get_footer(); ?>

