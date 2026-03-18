<?php
$url = explode('/',$_SERVER['REQUEST_URI']);

if($_SERVER['HTTP_HOST']=='beta3.dayodental.com'){
$page  = @$url[1];
$child = @$url[2];
}else{
$page  = @$url[3];
$child = @$url[4];
}

$banner_lg = get_field('banner_image_lg',$post->ID);
$banner_sm = get_field('banner_image_sm',$post->ID);
?>
<div class="padd_none anna">
   <div class="banner container2">
      <div class="banner-image pb_img">
         <img itemprop="image" class="ban_ht" alt="<?php echo $banner_lg['alt']; ?>" src="<?php echo $banner_lg['url']; ?>">
         <img itemprop="image" class="ban_sm" alt="<?php echo $banner_sm['alt']; ?>" src="<?php echo $banner_sm['url']; ?>">
      </div>
      <div class="banner-text what_dhob">
         <div class="banner-text-left ">
            <h1 class="pb_txt who_weline <?php if($child == 'truly-affordable'){echo 'darkbl';}?>"><?php the_field('banner_content',$post->ID); ?>
            </h1>
         </div>
      </div>
   </div>
</div>