<?php
   /**
    * The Template for displaying all single posts
    */
   get_header();
   global $post;
   $author_avatar = get_avatar_url($post->post_author, ['size' => '170']);
?>

   <div class="container single-post">
      <div class="row">
         <div class="col-md-12">
            <ul class="breadcrumb mt30">
               <li>
                  <a href="<?php echo LINK_URL; ?>">Home</a>
               </li>
               <li>
               <a href="<?php echo LINK_URL; ?>/blog"><?php 
                     $category = get_the_category();
                     echo $category[0]->cat_name;?></a>
               
               </li>
               <li class="active"><?php the_title(); ?></li>
         </div>
      </div>
      <div class="row">
         <div class="doctor-profile-sec pb50  yamw">
            <div class="col-md-2">
               <div class="sticky-left-panel">
                  <div class="toc-panel">
                     <?php dynamic_sidebar( 'sidebar-toc' ); ?>
                  </div>
                  <div class="social-share">
                     <!-- AddToAny BEGIN -->
                     <div class="a2a_kit a2a_kit_size_32 a2a_default_style">
                     <a class="a2a_button_facebook"></a>
                     <a class="a2a_button_twitter"></a>
                     </div>
                     <script>
                     var a2a_config = a2a_config || {};
                     a2a_config.num_services = 2;
                     </script>
                     <script async src="https://static.addtoany.com/menu/page.js"></script>
                     <!-- AddToAny END -->
                  </div>
                  <div class="back-link-sidebar">
                     <a href="javascript:void(0)"><i class="fa fa-chevron-up"></i> Back to Top</a>
                  </div>
               </div>
            </div>
            <!-- Blog Post Content Column -->
            <div class="col-lg-7 col-md-7 yanee"   itemscope itemtype="http://schema.org/Article" >
               <?php while ( have_posts() ) : the_post(); ?>
               <article type="article">
                  <h1 itemprop="name" url="<?php the_permalink(); ?>" class="blog-titel "><?php the_title(); ?></h1>
                  <div class="blog-post-excerpt">
                     <?php the_excerpt(); ?>
                  </div>
                  <!-- Author -->
                  <p class="author lead99" itemprop="author">
                     by <?php the_author(); ?> <span>|</span> <span>Updated on <span><?php the_modified_time('j F Y'); ?>
                  </p>
                
                  <!-- Preview Image -->
                  <?php if ( has_post_thumbnail() ) {?>
                  <div class="blog-post-featured-image">
                     <?php echo get_post_featured_image( get_the_ID(), 'large', true ); ?>
                  </div>
                  <?php } ?>
                  
                  <div class="descp blog-text fechuredimage-blog  mar_top3 abc blg_del">
                     <!-- Post Content -->  
                     <?php the_content(); ?>
                </div>
                <div class="clearfix"></div>
                <div class="ab-social">
                  <ul class="followus-ui">
                              <li>
                              <a href="https://www.facebook.com/dayodentalsmile/" title="Facebook" target="_blank">
                              <i class="fa fa-facebook"></i>
                  </a>
                           </li>
                           <li>
                              <a href="https://twitter.com/dayodental" title="Twitter/X" target="_blank">
                              <i class="fa fa-twitter"></i>
                  </a>
                           </li>
                           <li>
                              <a href="https://www.instagram.com/dayodental/" title="Instagram" target="_blank">
                              <i class="fa fa-instagram"></i>
                  </a>
                           </li>
                           <li>
                              <a href="https://www.tiktok.com/@dayodental" title="TikTok" target="_blank">
                              <i class="fa fa-video-camera"></i>
                  </a>
                           </li>
                           <li>
                              <a href="https://www.youtube.com/@SmarterDentalCare" title="YouTube" target="_blank">
                              <i class="fa fa-youtube"></i>
                  </a>
                           </li>
                           <li>
                              <a href="https://ph.linkedin.com/company/dayodental" title="LinkedIn" target="_blank">
                              <i class="fa fa-linkedin"></i>
                  </a>
                           </li>
                           <li>
                              <a href="https://maps.app.goo.gl/VLvyJjn1863g59Rf9" title="Google My Business" target="_blank">
                              <i class="fa fa-google"></i>
                  </a>
                           </li>
                  </ul>
               </div>
                <div class="blog-author">
                        <div class="blog-author-title">About the Company</div>
                        <div class="author-block">
                           <div class="author-img">
                              <img src="<?php echo $author_avatar;?>" alt="<?php echo $author_name; ?>" width="170" height="170">
                           </div>
                           <div class="author-description">
                                 <p class="author-title"><?php the_author(); ?></p>
                                 <p><?php the_author_meta('description'); ?></p>
                                 <a href="<?php echo LINK_URL; ?>/dental-tourism-company/" class="main-btn">Know More About Dayo Dental</a>
                           </div>
                        </div>
                     </div>
                     <div class="article-nav">
                     <div class="prevnt prev-next"> <?php next_post_link('%link', 'Next Post') ?> 
                        <?php previous_post_link('%link', 'Previous Post') ?>
                     </div> 

                       <div class="prevnt marhabba"><span class="back_blog"><a class="btn btn-warning  btn-mobile-widt m-mb15 res_fright mar_res_bot mr10" href="<?php echo site_url('/blog/'); ?>"><i class="fa fa-home"></i> Back to Blog Home</a></span>
                      <a class="btn btn-warning  btn-mobile-widt  m-mb15 scrollup">Back to Top</a></div>
                  
                   <div class="clearfix"></div>
                     </div>
            </article>
            <?php endwhile; ?>
             </div> 

            <div class="col-md-3 blog-right-sidebar">
            <?php get_sidebar('blog'); ?>
           </div>
         </div>
         <!-- Blog Sidebar Widgets Column -->
         
      </div>
 </div>
 
 <?php wcr_related_posts(); ?>
   <!-- /.row -->
   <?php include_once( 'page-templates/footer-cto.php' );?>

<script src="<?php echo STATIC_URL; ?>assets/front/js/script.js"></script>
<script type="text/javascript">
    $(document).ready(function(){ 
 
        $(window).scroll(function(){
            if ($(this).scrollTop() > 100) {
                $('.scrollup').fadeIn();
            }      
            else {
                $('.scrollup').fadeOut();
            }

            if($(this).scrollTop() > 4000) {
               if(!$(".page-popup").hasClass("visited")) {
                  $(".page-popup, .page-popup-shadow").addClass("active");
                }
                else {
                  
                } 
            }
        }); 
 
        $('.scrollup').click(function(){
            $("html, body").animate({ scrollTop: 0 }, 600);
            return false;
        });
        
        $(".close-popup").click(function() {
            $(".page-popup, .page-popup-shadow").removeClass("active").addClass("visited");
        })
    });
</script>

<?php get_footer(); ?>
