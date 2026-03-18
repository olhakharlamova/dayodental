<?php
   /**
    * Template Name: FAQ  Pages
    */
   get_header(); 
   global $post;
   
   ?>
<div class="container2">
   <!--div class="border1b"></div-->
</div>
<div class="faq_page mar_res_top5 mar_res_bot3 mt20">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <h1 class="h1 mar_top2"><?php echo $post->post_title;?></h1>
            <h2 class="h4 red_color"><?php echo $post->post_content;?></h2>
            <div id="accordion">
               <?php 
               if( have_rows('faq',$post->ID) ):
               while ( have_rows('faq') ) : the_row();
               ?>
               <div class="h3"><a href="javascript:void(0)"><?php the_sub_field('questions');?></a></div>
               <div>
                  <?php the_sub_field('answers');?>
               </div>
               <?php endwhile;  endif; ?>
            </div>
         </div>
      </div>
   </div>
</div>
<?php get_footer(); ?>
