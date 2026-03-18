<?php
$domain = defined('MY_DOMAIN') ? MY_DOMAIN : 'dayodental.com';
       // Ensure $url is an array
   $url = isset($url) && is_array($url) ? $url : [];

   // Determine host safely
   $host = $_SERVER['HTTP_HOST'] ?? '';


   if ($host === $domain){
      $page  = @$url[1];
      $child = @$url[2];
   }else{
      $page  = @$url[3];
      $child = @$url[4];
   }
?>
<div class="zuba_menu ">
   <div class="navbar-header ">
      <button type="button" id="navbarMenuBtn" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
         <span class="icon-bar"></span>
         <!-- <span class="icon-bar"></span>
            <span class="icon-bar"></span> -->
      </button>
      <a class="navbar-brand" href="#">What is Dayo Dental?</a>
   </div>
   <div class="collapse navbar-collapse">
      <nav  class="navy_bar whoisd menu">
         <ul>
            <li class="cost_none <?php echo ($page=='what-is-dayo-dental')?'activa':''; ?>"><a itemprop="url" href="<?php echo LINK_URL.'/what-is-dayo-dental/'; ?>" class="whatmo_tabs ">What is <br> Dayo Dental</a></li>
           <!--  <li class="whoisd_spe"><img class="arrow_nav" src="<?php //echo base_url();?>assets/front/images/arrow_nav.png"></li> -->
            <li <?php echo ($child=='trusted-dentists')?'class="activa"':''; ?>><a itemprop="url" href="<?php echo LINK_URL.'/how-dayo-dental-works/trusted-dentists/'; ?>" class="whatmo_tabs">Trusted Dentists</a></li>
            <li <?php echo ($child=='truly-affordable')?'class="activa"':''; ?>><a itemprop="url" href="<?php echo LINK_URL.'/how-dayo-dental-works/truly-affordable/'; ?>" class="whatmo_tabs">Truly Affordable</a></li>
            <li <?php echo ($child=='convenient-experience')?'class="activa"':''; ?>><a itemprop="url" href="<?php echo LINK_URL.'/how-dayo-dental-works/convenient-experience/'; ?>" class="whatmo_tabs">Convenient Experience </a></li>
            <li <?php echo ($page=='advisor-and-advocate')?'class="activa"':''; ?>><a itemprop="url" href="<?php echo LINK_URL.'/advisor-and-advocate/'; ?>" class="whatmo_tabs">Advisor and Advocate</a></li>
            <li <?php echo ($page=='how-dayo-dental-works' && $child=='')?'class="activa"':''; ?>><a itemprop="url" href="<?php echo LINK_URL.'/how-dayo-dental-works/'; ?>" class="whatmo_tabs">How Dayo Dental Works</a></li>
         </ul>
      </nav>
   </div>
   <!--/.nav-collapse -->
</div>