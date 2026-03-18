<script type="text/javascript">
var scWidth='';
var scWidth = Math.max(document.documentElement.clientWidth, window.innerWidth || 0);

   // Create a clone of the menu, right next to original.
   $('.menu').addClass('original').clone().insertAfter('.menu').addClass('cloned').css('position','fixed').css('top','0').css('margin-top','0').css('z-index','500').removeClass('original').hide();
   
   scrollIntervalID = setInterval(stickIt, 10);
   
   
   function stickIt() {
   
   var orgElementPos = $('.original').offset();
   if(orgElementPos) {
    orgElementTop = orgElementPos.top;               
   
   if ($(window).scrollTop() >= (orgElementTop)) {
     // scrolled past the original position; now only show the cloned, sticky element.
   
     // Cloned element should always have same left position and width as original element.     
     orgElement = $('.original');
     coordsOrgElement = orgElement.offset();
     leftOrgElement = coordsOrgElement.left;  
     widthOrgElement = orgElement.css('width');
    
      if(scWidth > 766){
        $('#header').hide();
      }
         
     
     $('.cloned').css('left',leftOrgElement+'px').css('top',0).css('width',widthOrgElement).show();
     $('.original').css('visibility','hidden');
     } else {
     // not scrolled past the menu; only show the original menu.
     if(scWidth > 766){
        $('#header').show();
      }
     //$('#header').show();
     $('.cloned').hide();
     $('.original').css('visibility','visible');
   }
   }
   }

    /* CODE BY ATANU */
    $(document).ready(function(){
      /*$('#navbarMenuBtn').css({'background': 'url("../assets/front/images/up_arrow.png") no-repeat'});*/
      $('#navbarMenuBtn').bind('click',navbarMenuBtnClickHandler);
    });

    function navbarMenuBtnClickHandler(){
      if($(this).parents('.zuba_menu ').find('.navbar-collapse').hasClass('in')){
        $(this).css({'background': 'url("<?php echo STATIC_URL;?>assets/front/images/up_arrow.png") no-repeat'});
      }else{
        $(this).css({'background': 'url("<?php echo STATIC_URL;?>assets/front/images/do-aro.png") no-repeat'});
      }
    }
    /* END OF CODE BY ATANU */
   
</script>