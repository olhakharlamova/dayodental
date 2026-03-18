<?php
/**
 * The template for displaying Search Results pages
 */
get_header();
global $post; ?>

<div class="container2">
   <div class="border1b"></div>
</div>
<div>
   <div class="container">
      <div class="row">
         <div class="doctor-profile-sec md_dps pt30 mar_top1 pb50 tab_paddtop yamw ">
           
            <!-- Blog Post Content Column -->
            <div class="col-lg-9">


               <h1 class="h1-main mb0 bant_spemar "><?php printf( __( 'Search Results for: %s', 'twentyfourteen' ), get_search_query() ); ?></h1>
               
               
               <?php
                  if ( have_posts() ) : 
                  while ( have_posts() ) : the_post();
                  
                  include 'page-templates/each-post.php';

                  endwhile;?>
               <div class="clearfix"></div>
               
                <?php
                else :
                    // If no content, include the "No posts found" template.
                    echo 'There is no Articles By ' . get_the_author(); 
                endif;
                ?>
               <div class="clearfix"></div>
               <div class="blog_pagi mb10 mt20">
                  <div class="pagination ">
                     <?php //pagination_bar(); ?>
                  </div>
               </div>
            </div>
            <!-- Blog Sidebar Widgets Column -->
            <div class="col-md-3">
               <?php get_sidebar('blog'); ?>
            </div>
         </div>
      </div>
      <!-- /.row -->
   </div>
</div>

<?php get_footer(); ?>
