<?php
/**
 * The template for displaying Category pages
 */
get_header();
global $post;

$category = get_the_category(); 
$catID = $category[0]->cat_ID;

 ?>

<div class="container2">
   <div class="border1b"></div>
</div>
<div>
   <div class="container">
      <div class="row">
         <div class="doctor-profile-sec md_dps pt30 mar_top1 pb50 tab_paddtop yamw ">
           
            <!-- Blog Post Content Column -->
            <div class="col-lg-9">


               <h1 class="h1-main mb0 bant_spemar "><a href="<?php echo LINK_URL.'/blog/';?>"> Dayo Dental Blog</a></h1>
               
               <?php
                  //$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                 /* query_posts(array(
                    'posts_per_page' => -1
                  ));*/
    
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
                  <div class="prevnt">
                    <div class="pagination ">
                       <?php pagination_bar(); ?>
                    </div>
                  </div>
                   <div class="marhabba catobi"> <span class="back_blog"><a class="btn btn-warning  btn-mobile-widt m-mb15 res_fright mar_res_bot mr30" href="<?php echo site_url('/blog/'); ?>"><i class="fa fa-home"></i> Back to Blog Home</a></span>
                      <a class="btn btn-warning  btn-mobile-widt  m-mb15 scrollup">Back to Top</a></div>
               </div>
            </div>
            <!-- Blog Sidebar Widgets Column -->
            <div class="col-md-3 blog-right-sidebar">
               <?php get_sidebar('blog'); ?>
            </div>
         </div>
      </div>
      <!-- /.row -->
   </div>
</div>
<script type="text/javascript">
    $(document).ready(function(){ 
 
        $(window).scroll(function(){
            if ($(this).scrollTop() > 100) {
                $('.scrollup').fadeIn();
            } else {
                $('.scrollup').fadeOut();
            }
        }); 
 
        $('.scrollup').click(function(){
            $("html, body").animate({ scrollTop: 0 }, 600);
            return false;
        });
 
    });
</script>
<?php get_footer();
