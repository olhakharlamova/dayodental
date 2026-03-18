<?php
/**
 * Template Name: Old Marketing Page
 */
?>
<?php get_header(); global $post; ?>
	<?php $id = get_the_id(); ?>
	<?php while ( have_posts() ) : the_post(); ?>
	<div class="main container-fluid">
		<div class="row">
			<div class="container">
			   <div class="col-md-12">
				<div class="row" id="diyo_today">
				<div class="col-md-12">  <h2 class="blog_title1"> <?php the_field('tag_line_title', $id); ?> </h2> </div>
				</div>
				<div class="row">
				<div class="col-md-7 col-sm-7  blog-wrapper">
					<div id="content1">
						<section id="top-block">
							<h4><?php the_field('tag_line_details'); ?></h4>
						</section>
						<?php 
							if( have_rows('service_benefits_list', $id) ):
								while ( have_rows('service_benefits_list', $id) ) : the_row(); ?>
									<div class="col-md-6 right-10">
										<div class="featured_dentist">
										   	<div class="featured_dentist_title">
										   		<?php $image = get_sub_field('icon'); ?>
										   		<?php if (!empty($image)) { ?>
										   			<img src="<?php echo $image; ?>">
										   		<?php } else { ?>
										  			<img src="<?php echo get_template_directory_uri(); ?>/images/icon-1.png">
									  			<?php } ?>
										      	<?php the_sub_field('title', false, false); ?>
									      	</div>
									      	<p><?php the_sub_field('details', false, false); ?></p>
								      	</div>
									</div>
							<?php endwhile;
							endif; 
						?>						 
					</div>
				</div>
				<div class="col-md-5">
					<div class="fly_form">
						<div class="formtext">
							<div class="formtitle">Get a free estimate today!</div>
							<span class="boat1">
								Complete the form below now and receive up to 7% off your dental work through Dayo’s 
								Preferred Pricing
							</span>
							<span class="boat2">Thank you!</span>
						</div>
						<form id="contact-me" action="" method="POST">
							<input type="hidden" name="location" value="<?php the_title(); ?>">
							<p class="input reque">
								<input type="text" name="pname" class="estimate-today" placeholder="Full Name" required>
							</p>
							<p class="input reque">
								<input id="phone" type="text" class="estimate-today" name="pphone" placeholder="Phone" required>
							</p>
							<p class="input reque">
								<input id="email" type="text" class="estimate-today" name="pemail" placeholder="Email" required>
							</p>
							<p class="input">
								<textarea id="" name="pmesage" rows="7" class="estimate-today" placeholder="Describe what you need" required></textarea>
							</p>
							 <input id="cat_button" class="cat_button" type="submit" name="submit" value="Submit"><p>
							 </p>
							<select id="" name="" title="Checked for Spam" hidden="hidden">
								<option value="">--None--</option>
								<option selected="selected" value="Yes">Yes</option>
							</select>
						</form>
					</div>
				</div>
				</div>

			 
					<nav id="navigation-menu" class="scrool-menu">
						 <ul>
							<li><a href="#why_dayo"> Why Choose Dayo </a></li>
							<li><a href="#overview">Client Testimonials</a></li>
							<li><a href="#credential">Documentary about Dayo Dental</a></li>
							<li><a href="#procedures">Sample Price Comparison</a></li>
							<li><a href="#reviews">Destinations</a></li>
							<li><a href="#practice">Featured Doctors</a></li>
							<li><a href="#diyo_today">SIGN UP!</a></li>
						</ul>
					</nav>

				 
				<div class="clear-both"> </div>
				  <div class="mobile-section" data-rel="#why_dayo">Why Choose Dayo</div>  
				
				<section id="why_dayo">
				<div class="col-md-12">	<h2 class="lang-title">Choose Dayo Dental?</h2> </div>
					  <div class="row1">
						<div class="col-md-12">
							<div class="whd">
								<?php
								if( have_rows('why_dayo') ):
									while ( have_rows('why_dayo') ) : the_row(); ?>
										<div class="choose-third">
											<div class="chose-wrap">
										   		<div class="h3"><?php the_sub_field('title', false, false); ?></div>
										   		<p><?php the_sub_field('details', false, false); ?></p>
								 			</div>
								 		</div>
									<?php endwhile; ?>
								<?php endif; ?>
							</div>
					 		 
					 	</div> 
					</div> 
				</section>
	 	<div class="mobile-section" data-rel="#overview">Review</div>  
			<div class="clear-both"> </div>
				<section id="overview">
					<div class="col-md-12"> <h2 class="lang-title"><?php the_title(); ?> Dental Reviews</h2> </div>
					<div class="row1">
					<div class="col-md-12">
						<div class="row1">
						<?php if( have_rows('dayo_review') ):
							while ( have_rows('dayo_review') ) : the_row(); ?>
							   	<div class="col-md-4">
								   	<div class="featured-testimonial ">
								   		<?php $url =  get_sub_field('youtube_url', false, false);
								   		$youtube_id = getYouTubeIdFromURL($url) ?>
								   		<iframe width="370" height="295" src="https://www.youtube.com/embed/<?php echo $youtube_id; ?>" frameborder="0" allowfullscreen></iframe>
									   	<div class="h3"><?php the_sub_field('title', false, false); ?></div>
									   	<p><?php the_sub_field('details', false, false); ?></p>
								   	</div>
							   	</div>

						   	<?php endwhile; ?>
					   	<?php endif; ?>
		

					</div> 
					</div>
					</div>
				</section> 

				  <div class="mobile-section" data-rel="#credential">Documentry</div>  
				<div class="clear-both"> </div>
		     	<section id="credential">
				 	<div class="col-md-12"> <h2 class="lang-title">Independent Documentary about Dayo Dental</h2> </div>
				 	<div class="row1">
					 <div class="col-md-12">
					 
					   		<?php if( have_rows('dayo_documentry') ):
								while ( have_rows('dayo_documentry') ) : the_row(); ?>
								   	<div class="col-md-6">
								  		<div class="featured-testimonial"><p><?php the_sub_field('title', false, false); ?></p>
								  			<?php $urln =  get_sub_field('youtube_url', false, false);
								   				$youtube_idn = getYouTubeIdFromURL($urln) ?>
							   				<iframe width="560" height="315" src="https://www.youtube.com/embed/<?php echo $youtube_idn; ?>" frameborder="0" allowfullscreen></iframe>
								   		</div>
								   	</div>
							   	<?php endwhile; ?>
						   	<?php endif; ?>
					   		 
						
						</div>
					</div>
					 
				</section>
 	     <div class="mobile-section" data-rel="#procedures">Prices</div>  
			<div class="clear-both"> </div>
				<section id="procedures">
		 	  	<div class="col-md-12"> <h2 class="lang-title"><?php the_field('cost_comperision_title'); ?></h2> </div>
		 	  		<div class="col-md-12">	  
		 	  		 <div class="col-md-12">	
					<table class="price_page chart table-striped" width="740" border="0" cellspacing="0" cellpadding="0">
						<colgroup>
							<col width="225" align="left">
							<col width="90" align="center">
							<col width="155" align="center">
							<col width="74" align="center">
							<col width="89" align="center">
						</colgroup>
						<tbody>
							<tr class="thead">
								<td style="text-align: left;">Common Treatments</td>
								<td style="text-align: center;">
									<img class="aligncenter size-full wp-image-2318" alt="tablelogo" src="<?php echo base_url();?>assets/images/logo.png" width="146" height="41">
								</td>
								<td style="text-align: center;">U.S. Price</td>
								<td class="dayo">Savings</td>
								<td style="text-align: center;">% Savings</td>
							</tr>
							<?php if( have_rows('price_lists') ):
								while ( have_rows('price_lists') ) : the_row(); ?>
									<tr>
										<?php 
											$dayo_price = get_sub_field('dayo_price');
											$us_price = get_sub_field('us_price');
											$saving = $us_price-$dayo_price;
										?>
										<td class="proced"><?php the_sub_field('treatment_name'); ?></td>
										<td>$<?php echo $dayo_price; ?></td>
										<td>$<?php echo $us_price; ?></td>
										<td class="dayo">$<?php echo $saving; ?></td>
										<td><?php echo round(($saving*100)/$us_price); ?>%</td>
									</tr>
								<?php endwhile;  ?>
							<?php endif; ?>
							 
						</tbody>
					</table>
					</div>
					</div>
				</section>
				  <div class="mobile-section" data-rel="#reviews">About <?php the_title(); ?></div> 
				<div class="clear-both"> </div>
				
				<section id="reviews">	 
                   <div class="col-md-12"> 	<h2 class="lang-title"><?php the_field('destinations_title'); ?></h2> </div>
					<div class="col-md-12">
                   		<div class="col-md-6">
                        	<div class="featured-testimonial">
                         		<a class="fancybox" href="" data-toggle="modal" data-target="#myModal">
                               		<?php $mapimage = get_field('destinations_map'); ?>
                               		<?php if (!empty($mapimage)) { ?>
                               			<img class="map-map" src="<?php echo $mapimage; ?>" alt="">
                               		<?php } else { ?>
                               			<img class="map-map" src="<?php echo base_url();?>assets/images/map_se5.png" alt="">
                               		<?php } ?>
                          		</a>
                         	</div>
                    	</div>
                        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                      		<div class="modal-dialog">
                            	<div class="modal-content">
                              		<div class="modal-header">
                                		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                			<span aria-hidden="true">&times;</span>
                            			</button>
                                	 
                              		</div>
                              		<div class="modal-body">
                                 		<?php $mapimage = get_field('destinations_map'); ?>
	                               		<?php if (!empty($mapimage)) { ?>
	                               			<img class="map-map" src="<?php echo $mapimage; ?>" alt="">
	                               		<?php } else { ?>
	                               			<img class="map-map" src="<?php echo base_url();?>assets/images/map_se5.png" alt="">
	                               		<?php } ?>
                              		</div>
                            	</div>
                          	</div>
                        </div>
                        <div class="col-md-6">
                        	<div class="featured-testimonial last">		
                          		<ul class="destinations_list">
                          			<li class="star">
                           				<a target="_blank" class="highlight" href="<?php the_permalink(); ?>">
                           					<?php the_field('location_name'); ?>
                       					</a>
                   					</li>
                           			<?php if( have_rows('location_route') ):
										while ( have_rows('location_route') ) : the_row(); ?>
		                           			<li class="dash">
		                           				<a target="_blank" href="<?php the_sub_field('url'); ?>">
		                           					<?php the_sub_field('instruction'); ?>
		                       					</a>
		                   					</li>
	                   					<?php endwhile; ?>
                   					<?php endif; ?>
                           			
                           		 
               					</ul>
                           	</div>
                        </div>
                    </div>
				</section>
				<?php $doctors_email = get_post_meta($id, 'doctor_list', TRUE); ?>
				<?php if (!empty($doctors_email)) { ?>
					  <div class="mobile-section" data-rel="#practice">Practice</div> 
					<div class="clear-both"> </div>
					<section id="practice" class="practice-wrapper">		
					<div class="col-md-12"> 
	                    <h2 class="lang-title">Featured Nogales Dentists </h2>
	                    <div class="col-md-12">
	                   	Dayo Dental Network is an exclusive group that includes the top 5% dentists in Mexico.
	                   	
	                   	<?php foreach ($doctors_email as $doctor_email) { $all_details = user_details(array('email' => $doctor_email)); //echo '<pre>'; print_r($all_details); ?>
		                    <div class="list_wrap">
		                    	<div class="col-md-12">
			                        	<div class="col-md-3">
			                          		<div class="side_wrap">
			                          			<div class="seal">
			                           				 <img src="<?php echo base_url(); ?>/assets/front/images/Dayo-SmallSeal.png" alt="dayodentalseal">
			                           			</div>
			                          			<div class="photo" >
			                          				<?php $pic = $all_details[0]['profile_img'] ?>
			                          				<?php if (empty($pic)) { ?>
			                          					<img src="<?php echo base_url(); ?>assets/images/profile.png" alt="<?php echo $all_details[0]['fullname']; ?>"
			                          				 	title="<?php echo $all_details[0]['fullname']; ?>">
			                          				<?php } else { ?>
			                          					<img src="<?php echo base_url() . 'upload/doctor/docprofile/' . $pic; ?>" alt="<?php echo $all_details[0]['fullname']; ?>"
			                          				 	title="<?php echo $all_details[0]['fullname']; ?>">
			                          				<?php } ?>
			                      				</div>
			                          		</div>
			                          	</div>
	                          			<div class="description">
			                          		<div class="col-md-5">
			                            		<div class="h3 doc_name"><b><?php echo $all_details[0]['fullname']; ?></b></div>
			                             		<div class="left_part1">
			                                 		<p><span>Location:</span><br>
			                                 			<a><?php echo $all_details[0]['contact_doctor'] ?></a>
			                             			</p>
			                                 		<p><span>Years of Experience:</span><br><?php echo $all_details[0]['year_of_passing'] ?></p>
			                                 		<?php $career_highlights = json_decode($all_details[0]['career_highlights']); //print_r($career_highlights); ?>
			                                 		<?php if (!empty($career_highlights)) { ?>
			                                 			<p><span>Career Highlights:</span></p>
				                                 		<ul class="areas">
				                                        	<?php foreach ($career_highlights as $career_highlight) { ?>
				                                        		<li><?php echo $career_highlight; ?></li>
				                                        	<?php } ?>
				                                        </ul>
			                                 		<?php } ?>
			                        			</div>
			                        		</div>
			                          		<div class="col-md-4">
			                          		<div class="h3 doc_name"><b> &nbsp </b></div>
			                          			<div style="">
			                        				<p><span>Position:</span><br><?php echo $all_details[0]['doctor_position'] ?></p>
			                        				<p><span>Dental Work Guarantee:</span><br> <?php echo $all_details[0]['year_of_guarantee'] ?> years</p>
			                        				<?php $all_experties = json_decode($all_details[0]['doctor_experties']); ?>
			                        				<?php if (!empty($all_experties)) { ?>
			                        					<p><span>Areas of Expertise:</span></p>
						                                <ul class="areas">
				                                        	<?php foreach ($all_experties as $all_expert) { ?>
				                                        		<li><?php echo $all_expert; ?></li>
				                                        	<?php } ?>
				                                        </ul>
			                        				<?php } ?>
			                        			</div>
			                        		</div>
			                        	</div>
			                        	<div class="clear-fix"></div>
		                        </div> <!-- end col-md-12-->
		                  	</div>
	                  	<?php } ?>

						<h2 class="bottom_header"><?php the_field('last_impresion_line_title'); ?></h2>
	                    <p style="font-size:16px;"><?php the_field('last_impression_content'); ?> <a class="button margin" href="<?php the_field('get_started_link'); ?>">GET STARTED NOW!</a>
	                    </p>
	                    </div>
	                    </div>
					</section>
				<?php } ?>
			</div>
		</div>
	   </div>
	</div> <!-- end main -->
	<?php endwhile; // end of the loop. ?>
 
<?php get_footer(); ?>
