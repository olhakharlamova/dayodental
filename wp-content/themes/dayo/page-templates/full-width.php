<?php
   /**
    * Template Name: Full Width Page
    */
   get_header(); 
   global $post;
   ?>
<div class="container2">
   <div class="border1b"></div>
</div>
<div class="faq_page mar_res_top3 mar_top2">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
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
<?php get_footer(); ?>