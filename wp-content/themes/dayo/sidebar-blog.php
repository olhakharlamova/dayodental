<?php
/**
 * The Blog Sidebar
 */
?>
<div class="well">
    <div class="div-h4">Recent Posts</div>
    <div class="blog_line"></div>
    <div class="row">
        
        <div class="col-lg-12">
            <ul class="list-unstyled list-unstyled1 recent-post">
                <?php
				$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
				query_posts(array(
					'posts_per_page'=>3,
					'post_type'=>'post',
					'paged' => $paged
				));
			    while ( have_posts() ) : the_post();
				?>
				<li><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail()?><?php the_title(); ?></a></li>
			   <?php endwhile; ?>
            </ul>
        </div>
    </div>
    <!-- /.row -->
</div>
<div class="well follow-us">
    <div class="div-h4">Follow us</div>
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
<div class="well signup-box">
    <div class="well-overlay">
    <iframe
  src="https://link.dayodental.com/widget/form/og7X9Pmkxf78kHf5IJhV"
  style="width:100%;height:100%;border:none;border-radius:0px"
  id="inline-og7X9Pmkxf78kHf5IJhV" 
  data-layout="{'id':'INLINE'}"
  data-trigger-type="alwaysShow"
  data-trigger-value=""
  data-activation-type="alwaysActivated"
  data-activation-value=""
  data-deactivation-type="neverDeactivate"
  data-deactivation-value=""
  data-form-name="Newsletter Form"
  data-height="380"
  data-layout-iframe-id="inline-og7X9Pmkxf78kHf5IJhV"
  data-form-id="og7X9Pmkxf78kHf5IJhV"
  title="Newsletter Form"
      >
</iframe>
<script src="https://link.dayodental.com/js/form_embed.js"></script>
        <!-- <div class="div-h4">Get Our Mexico Dentistry Newsletter!</div>
        <div class="blog_line"></div>
        <div class="row">
            
            <div class="col-lg-12">
            <form>
                    <input type="email" name="email" placeholder="Enter your email">
                    <button>Signup</button>
                </form>
            </div>
        </div> -->
    <!-- /.row -->
    </div>
</div>

<!-- Blog Search Well -->
                

                

                 

                