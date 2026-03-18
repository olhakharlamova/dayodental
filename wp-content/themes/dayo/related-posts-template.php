<?php if (!empty($related_posts)) { ?>
    <div class="container by-topic">
        <div class="blog_post_h2"><?php _e('Related Pages', 'Dayo Dental'); ?></div>
        <div class="row">
            <?php
            foreach ($related_posts as $post) {
                setup_postdata($post);
            ?>
            <div class="col-lg-4 col-md-6 col-12" itemscope itemtype="https://schema.org/Article">
                <div class="blog_page_item" itemprop="url" onclick="location.href='<?php the_permalink(); ?>';">
                    <div class="blog_page_item_img">
                        <?php
                        echo get_post_featured_image( get_the_ID(), 'large', true );
                        ?>
                    </div>
                    <div class="blog_page_item_info">
                        <?php
                        $categories = get_categories( [
                        'taxonomy'     => 'category',
                        'type'         => 'post',
                        'object_ids'   => $post->ID,
                        'parent' => 56
                        ]);
                        $categories_str = '';
                        foreach ($categories as $category) {
                            $categories_str .= $category->name . ', ';
                        }
                        $categories_str = rtrim($categories_str, ', ');
                        ?>
                        <div class="blog_page_h3 type_four" itemprop="articleSection"><?php echo $categories_str;?></div>
                        <div class="blog_page_h4" itemprop="headline"><?php the_title(); ?></div>
                        <div class="blog_page_item_text" itemprop="articleBody"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="clearfix"></div>
    </div>
<?php
}