<?php
   /**
    * Template Name: Blog Main Page
    */
   get_header(); 
   global $post;
   ?>

<div>
   <div class="container mar_top1 pt30">
      <div class="row">
            <div class="col-lg-12 col-md-12">
            <?php if(get_field('page_title')):?>
               <h1 class="h1-main"><?php the_field('page_title'); ?></h1>
            <?php endif;?>
            <?php if(get_field('page_description')):?>
               <p class="page-description"><?php the_field('page_description'); ?></p>
            <?php endif;?>
            </div>
      </div>
      <?php
            $result_main = wp_get_recent_posts( [
                'numberposts'      => 1,
                'orderby'          => 'post_date',
                'order'            => 'DESC',
                'post_type'        => 'post',
                'post_status'      => 'publish',
            ], OBJECT );
            $result_add = wp_get_recent_posts( [
                'numberposts'      => 3,
                'offset'           => 1,
                'orderby'          => 'post_date',
                'order'            => 'DESC',
                'post_type'        => 'post',
                'post_status'      => 'publish',
            ], OBJECT );
            ?>
             <?php if ($result_main || $result_add) { ?>
                <div class="blog_page_most_recent">
                        <div class="row">
                            <?php if ($result_main) { ?>
                                <?php foreach( $result_main as $post ) {
                                    setup_postdata( $post );
                                    ?>
                                <div class="col-xl-8 col-lg-7 col-12 pr-xl-0" itemscope itemtype="http://schema.org/Article">
                                    <div class="blog_page_big_item" onclick="location.href='<?php the_permalink(); ?>';" itemprop="url">
                                    <div class="blog_page_item_img" itemprop="image">
                                            <?php echo get_post_featured_image( get_the_ID(), 'large', true ); ?>
                                        </div>
                                        <div class="blog_page_item_info">
                                            <?php
                                            $categories = get_categories( [
                                                'taxonomy'     => 'category',
                                                'type'         => 'post',
                                                'object_ids'   => $post->ID,
                                                'parent' => 56
                                            ] );
                                            $categories_str = '';
                                            foreach ($categories as $category) {
                                                $categories_str .= $category->name . ', ';
                                            }
                                            $categories_str = rtrim($categories_str, ', ');
                                            ?>
                                            <div class="blog_page_h3 type_four" itemprop="articleSection"><?php echo $categories_str;?></div>
                                            <div class="blog_page_h4" itemprop="headline"><?php the_title(); ?></div>
                                            <p>By <span itemprop="author"><?php the_author(); ?></span></p>
                                            <div class="blog_page_item_text" itemprop="articleBody"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></div>
                                        </div>
                                    </div>
                                </div>
                                <?php }
                                wp_reset_postdata();
                                ?>
                            <?php } ?>
                            <?php if ($result_add) { ?>
                                <div class="col-xl-4 col-lg-5 col-12 pl-xl-0 blog_page_list">
                                    <div class="blog-side-panel">
                                        <div class="blog-side-panel-title">
                                            <?php if(get_field('resource_sidebar_title')):?>
                                            <div class="blog_page_h2__mod"><?php the_field('resource_sidebar_title'); ?></div>
                                            <?php endif;?>
                                            <?php if(get_field('resource_sidebar_link')):?>
                                            <a href="javascript:void(0)"><?php the_field('resource_sidebar_link'); ?></a>
                                            <?php endif;?>
                                        </div>
                                        <div class="blog_page_items">
                                        <?php foreach( $result_add as $post ) {
                                            setup_postdata( $post );
                                            ?>
                                            <div class="blog_page_item" itemscope itemtype="http://schema.org/Article" onclick="location.href='<?php the_permalink(); ?>';">
                                            <div class="blog_page_item_row">
                                                    <div class="blog_page_item_img">
                                                        <?php echo get_post_featured_image( get_the_ID(), 'large', true ); ?>
                                                    </div>
                                                    <div class="blog_page_item_info">
                                                        <?php
                                                        $categories = get_categories( [
                                                            'taxonomy'     => 'category',
                                                            'type'         => 'post',
                                                            'object_ids'   => $post->ID,
                                                            'parent' => 56
                                                        ] );
                                                        $categories_str = '';
                                                        foreach ($categories as $category) {
                                                            $categories_str .= $category->name . ', ';
                                                        }
                                                        $categories_str = rtrim($categories_str, ', ');
                                                        ?>
                                                        <div class="blog_page_h3 type_two" itemprop="articleSection"><?php echo $categories_str;?></div>
                                                        <div class="blog_page_h4" itemprop="headline" title="<?php the_title(); ?>"><?php the_title(); ?></div>
                                                    </div>
                                                </div>
                                                <div class="blog_page_item_text" itemprop="articleBody"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></div>
                                            </div>
                                        <?php }
                                        wp_reset_postdata();
                                        ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
            <?php } ?>
            <!-- End Recent -->
   </div> 
   <!-- Categories -->
            <?php
            $parent_cat_arg = array('hide_empty' => false, 'parent' => 56 );
            $parent_cat = get_terms('category',$parent_cat_arg);//category name

            if ($parent_cat) {
            ?>
                <div class="blog_page_resources">
                    <div class="container">
                        <?php if(get_field('topic_title')):?>
                            <div class="blog_page_h2"><?php the_field('topic_title'); ?></div>
                        <?php endif;?>
                        <div class="blog_page_tabs">
                            <ul class="nav nav-pills" id="blog_page_tab" role="tablist">
                                <li>
                                    <a class="blog_page_h3 active" id="article-tab" data-category="article">All</a>
                                </li>
                                <?php
                                foreach ($parent_cat as $index => $category) { ?>
                                    <li>
                                        <a class="blog_page_h3 type_<?= ($index + 1);?>" id="<?php echo $category->slug?>-tab"  data-category="<?php echo $category->slug?>"><?php echo $category->name?></a>
                                    </li>
                                <?php }
                                ?>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                                    <div class="row"></div>
                                    <?php if(get_field('view_more_button')):?>
                                        <div class="more-btn-wrap"><?php the_field('view_more_button'); ?></div>
                                    <?php endif;?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <!-- End Categories -->
            <?php include_once( 'footer-cto.php' );?>
            
</div>


<?php // get_footer(); ?>

<script src="<?php echo STATIC_URL; ?>assets/front/js/script.js"></script>

<?php get_footer(); ?>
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

<?php get_footer(); ?>

