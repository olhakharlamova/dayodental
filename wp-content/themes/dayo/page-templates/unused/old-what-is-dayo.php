<?php
/**
 * Template Name: Old What Is Dayo
 */
global $post;
get_header(); ?>
<div class="main container-fluid">
  <div class="row">
  	 <div class="container">
          <div class="col-md-12">
            <div id="content">
              <div class="row">
    	  			<div class="col-md-2 col-sm-4 force-mar15">
          				<div class="left-sidebar sidebar-option" id="navigation-menu">
            				<?php wp_nav_menu( array( 'theme_location' => 'what-is-dayo-sidebar', 'menu_class' => '' ) ); ?>
                   <div class="h3">Meet Us</div>
                    <?php wp_nav_menu( array( 'menu' => 'meet_us', 'menu_class' => '' ) ); ?>
          				</div>
        			</div>
        			<div class="col-md-10 col-sm-8">
          				<div class="save-up">
            				
            				<div class="section how-helps ">
                    <?php the_content(); ?>
            				</div>
          				</div>
        			</div>
    			</div>
	  		</div>
  		</div>
	</div>
</div>
</div>
<?php get_footer(); ?>
