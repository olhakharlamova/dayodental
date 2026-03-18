<style>
  figcaption{
   display: none !important;
  }
</style>
<article  itemscope itemtype="http://schema.org/Article" >
   <p class="lead1 nonedis mar_top mar_res_top1">
      <?php 
      $categories_list = get_the_category_list( __( ', ', 'dayo' ) );
      printf( __( '%1$s', 'dayo' ), $categories_list );
      //echo get_the_tag_list('',', ',''); ?>
   </p>
   <h3 itemprop="name" class="blog-titel head_toptext bant bantji  mar_res_top mt20"><a itemprop="url" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
   <!--  <hr> -->
   <!-- Date/Time -->
   <!-- <p>
     <span class="blog_date"><?php the_date(); ?></span>
      <span><a href="http://www.facebook.com/share.php?u=<?php the_permalink(); ?>&title=<?php the_title(); ?>" target="_blank"><img src="<?php echo base_url();?>assets/front/images/face-plug.png"  width="100"/></a></span> <span><a href="https://plus.google.com/share?url=<?php the_permalink(); ?>" target="_blank"><img src="<?php echo base_url();?>assets/front/images/g-plug.png" width="50"/></a></span> 
      <span class="lead99 byclear_just">by <?php the_author_posts_link(); ?></span>
   </p> -->
   <div>
      <div class="facebook pull-left">
         <div class="fb-like" data-href="<?php echo str_ireplace('https://', 'http://', get_the_permalink()); ?>" data-layout="button_count" data-action="like" data-size="small" data-show-faces="false" data-share="false"></div>
      </div>
      <div class="facebook pull-left gicon">
         <!-- Place this tag where you want the +1 button to render. -->
         <div class="g-plusone" data-size="medium"></div>
      </div>
      <div itemprop="author" class="lead99 byclear_just pull-left">by <?php the_author_posts_link(); ?></div>
      <div class="clearfix"></div>
   </p>
   <!--  <hr> -->
   <!-- Preview Image -->
   <?php 
      the_post_thumbnail_and_caption();
      //$url = wp_get_attachment_url(get_post_thumbnail_id($post->ID));
      //$caption = get_field('image_caption',$post->ID);
   ?>
   <!--<div class="fechuredimage mar_top3">
      <img alt="<?php //echo $caption; ?>" class="img-responsive" src="<?php //echo $url; ?>"><span class="caption mar_top2"><?php //echo $caption; ?></span> 
   </div> -->
   <div class="descp blog-text mar_top3 mar_res_top3 mar_res_bot">
      <!-- Post Content -->
      <?php 
         
         /*$content = get_the_content();
   		$content = preg_replace("/\[caption.*\[\/caption\]/", '', $content);
   		$content = str_replace(']]>', ']]&gt;', $content);
   		$content = apply_filters('the_content', $content);
   		$content = strip_tags($content,"<a><b><p>");
         echo substr($content, 0, 700).'… <a class="read-more" href="'.get_permalink($post->ID).'">Read More</a>'; */


         //the_excerpt();


         the_advanced_excerpt('length=130&length_type=words&no_custom=1&ellipsis=%26hellip;&exclude_tags=img,div,iframe,figure');
      ?> 

      
      </a>
      <div class="clearfix"></div>
   </div>
   </article>
   <hr>
