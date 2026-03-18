<?php
namespace ElementorHelloWorld\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Elementor Hello World
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class Image_tab extends Widget_Base {

	/**
	 * Retrieve the widget name.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'image-tab';
	}

	/**
	 * Retrieve the widget title.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Image Tab', 'elementor-hello-world' );
	}

	/**
	 * Retrieve the widget icon.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-posts-ticker';
	}

	/**
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * Used to determine where to display the widget in the editor.
	 *
	 * Note that currently Elementor supports only one category.
	 * When multiple categories passed, Elementor uses the first one.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'general' ];
	}

	/**
	 * Retrieve the list of scripts the widget depended on.
	 *
	 * Used to set scripts dependencies required to run the widget.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget scripts dependencies.
	 */
	public function get_script_depends() {
		return [ 'elementor-hello-world' ];
	}

	/**
	 * Register the widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function register_controls() {

		$this->start_controls_section(
			'section_content_1',
			[
				'label' => __( 'Tab 1', 'elementor-hello-world' ),
			]
		);

          $this->add_control(
			'tab_1_thumb',
			[
				'label' => esc_html__( 'Thumbnail', 'elementor-hello-world' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

          $this->add_control(
			'tab_1_before',
			[
				'label' => esc_html__( 'Before', 'elementor-hello-world' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

          $this->add_control(
			'tab_1_after',
			[
				'label' => esc_html__( 'After', 'elementor-hello-world' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->end_controls_section();

          $this->start_controls_section(
			'section_content_2',
			[
				'label' => __( 'Tab 2', 'elementor-hello-world' ),
			]
		);

          $this->add_control(
			'tab_2_thumb',
			[
				'label' => esc_html__( 'Thumbnail', 'elementor-hello-world' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

          $this->add_control(
			'tab_2_before',
			[
				'label' => esc_html__( 'Before', 'elementor-hello-world' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

          $this->add_control(
			'tab_2_after',
			[
				'label' => esc_html__( 'After', 'elementor-hello-world' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);


		$this->end_controls_section();

          $this->start_controls_section(
			'section_content_3',
			[
				'label' => __( 'Tab 3', 'elementor-hello-world' ),
			]
		);

          $this->add_control(
			'tab_3_thumb',
			[
				'label' => esc_html__( 'Thumbnail', 'elementor-hello-world' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

          $this->add_control(
			'tab_3_before',
			[
				'label' => esc_html__( 'Before', 'elementor-hello-world' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

          $this->add_control(
			'tab_3_after',
			[
				'label' => esc_html__( 'After', 'elementor-hello-world' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);


		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			[
				'label' => __( 'Style', 'elementor-hello-world' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);



		$this->end_controls_section();
	}

	/**
	 * Render the widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		?>
          <div class="season_tabs">

    
          <div class="season_tab">
               <input type="radio" id="tab-1" name="tab-group-1" checked>
               <label for="tab-1"><img src="<?php echo esc_url($settings['tab_1_thumb']['url']); ?>" alt=""></label>
               
               <div class="season_content">
                    <div class="imag-before">
                         <img src="<?php echo esc_url($settings['tab_1_before']['url']); ?>" alt="">
                         <span>Before</span>
                    </div>
                    <div class="imag-before">
                         <img src="<?php echo esc_url($settings['tab_1_after']['url']); ?>" alt="">
                         <span>After</span>
                    </div>
               </div> 
          </div>
               
          <div class="season_tab">
               <input type="radio" id="tab-2" name="tab-group-1">
               <label for="tab-2"><img src="<?php echo esc_url($settings['tab_2_thumb']['url']); ?>" alt=""></label>
               
               <div class="season_content">
                    <div class="imag-before">
                         <img src="<?php echo esc_url($settings['tab_2_before']['url']); ?>" alt="">
                         <span>Before</span>
                    </div>
                    <div class="imag-before">
                         <img src="<?php echo esc_url($settings['tab_2_after']['url']); ?>" alt="">
                         <span>After</span>
                    </div>
               </div> 
          </div>
               
          <div class="season_tab">
               <input type="radio" id="tab-3" name="tab-group-1">
               <label for="tab-3"><img src="<?php echo esc_url($settings['tab_3_thumb']['url']); ?>" alt=""></label>
               
               <div class="season_content">
                    <div class="imag-before">
                         <img src="<?php echo esc_url($settings['tab_3_before']['url']); ?>" alt="">
                         <span>Before</span>
                    </div>
                    <div class="imag-before">
                         <img src="<?php echo esc_url($settings['tab_3_after']['url']); ?>" alt="">
                         <span>After</span>
                    </div>
               </div> 
          </div>


          
               
          </div>

 <style>

     .season_tabs {
          position: relative;   
          min-height: 720px;
          clear: both;
          margin: 25px 0;
          }

          .season_tab {
          float: right;  
          clear: both;
          width: 170px;
          }
          .season_tab label {
          background: #eee;
          padding: 10px;
          border: 1px solid #ccc;
          margin-left: -1px;
          font-size: 21px;
          vertical-align: middle;
          position: relative;
          left: 1px;
          width: 264px;
          height: 68px;
          display: table-cell;
          }
          .season_tab [type=radio] {
          display: none;   
          }
          .season_content {
               position: absolute;
               top: 0;
               left: 0;
               background: white;
               right: 0;
               bottom: 0;
               padding: 20px;
               border: 1px solid #ccc;
               width: calc(100% - 200px);
          }
          .season_content span {
          animation: 0.5s ease-out 0s 1 slideInFromTop; 
          }

          [type=radio]:checked ~ label ~ .season_content {
          z-index: 1;
          }



     .season_content {
     display: flex;
     align-items: center;
     justify-content: space-between;
     column-gap: 20px;
     border: none;
     height: 793px;
     text-align: center;
     }

     .season_tab label img {
     height: 230px;
     object-fit: cover;
     border: none;
     }

     .season_tab label {
     border: none;
     background: no-repeat;
     }

     .season_tabs [type=radio]:checked ~ label {
     border-bottom: none;
     }

     .season_content > div img {
     height: 715px;
     object-fit: cover;
     }

     .season_content img {
     height: 100%;
     }

     .season_content span {
     font-size: 44px;
     margin-top: 20px;
     display: inline-block;
     color: #333331;
     }


     @media screen and (max-width:767px) {
          .season_tabs {

          min-height: 260px;
          }
          .season_tab {
          width: 100px;
          }

          .season_tab label {

          width: 90px;
          height: 68px;
          }

          .season_tab label img {
          width: 90px;
          }

          .season_content {
          height: 266px;
          }

          .season_content > div img {
          height: 208px;
          }

          .season_content {
           width: calc(100% - 100px);
           padding:0
           }
          .season_tab label img {
               height: 54px;
          }

          .season_content span {
          font-size: 20px;
          margin-top: 10px;
          }

     }

 </style>

          <?php
	}

	/**
	 * Render the widget output in the editor.
	 *
	 * Written as a Backbone JavaScript template and used to generate the live preview.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function content_template() {}
}
