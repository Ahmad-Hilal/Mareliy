<?php

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Background;

/**
 *
 * Service Box Widget .
 *
 */
class Techbiz_Service_Box extends Widget_Base {

	public function get_name() {
		return 'techbizservicebox';
	}

	public function get_title() {
		return __('Service Box', 'techbiz');
	}


	public function get_icon() {
		return 'eicon-code';
	}


	public function get_categories() {
		return ['techbiz'];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'counter_section',
			[
				'label' 	=> __('Service Box', 'techbiz'),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'service_style',
			[
				'label' 	=> __('Service Style', 'techbiz'),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> '1',
				'options' 	=> [
					'1'  		=> __('Style One', 'techbiz'),
					'2' 		=> __('Style Two', 'techbiz'),
					'3' 		=> __('Style Three', 'techbiz'),
					'4' 		=> __('Style Four', 'techbiz'),
					'5' 		=> __('Style Five', 'techbiz'),
					'6' 		=> __('Style Six', 'techbiz'),
				],
			]
		);
		$this->add_control(
			'service_icon',
			[
				'label' 	=> esc_html__('Service Icon', 'techbiz'),
				'type' 		=> Controls_Manager::MEDIA,
				'default' 	=> [],
				'condition'	=> ['service_style' => ['6']],
			]

		);
		$this->add_control(
			'service_icon_bg',
			[
				'label' 	=> esc_html__('Service Icon BG', 'techbiz'),
				'type' 		=> Controls_Manager::MEDIA,
				'default' 	=> [],
				'condition'	=> ['service_style' => ['6']],
			]

		);
		$this->add_control(
			'service_image',
			[
				'label' 	=> esc_html__('Service Image', 'techbiz'),
				'type' 		=> Controls_Manager::MEDIA,
				'default' 	=> [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_control(
			'service_bg_image',
			[
				'label' 	=> esc_html__('Service Bg Image', 'techbiz'),
				'type' 		=> Controls_Manager::MEDIA,
				'default' 	=> [
					'url' => Utils::get_placeholder_image_src(),
				],
				'condition'	=> ['service_style' => ['2', '3', '4', '6']]
			]
		);
		$this->add_control(
			'service_image_bg_hover',
			[
				'label' 	=> esc_html__('Service Bg Hover Image ', 'techbiz'),
				'type' 		=> Controls_Manager::MEDIA,
				'default' 	=> [
					'url' => Utils::get_placeholder_image_src(),
				],
				'condition'	=> ['service_style' => ['6']]
			]
		);

		$this->add_control(
			'service_numbering',
			[
				'label' 	=> __('Service Number', 'techbiz'),
				'type' 		=> Controls_Manager::TEXTAREA,
				'default'   => __('01', 'techbiz'),
				'condition'	=> ['service_style' => ['2', '5']]
			]
		);

		$this->add_control(
			'service_title',
			[
				'label' 	=> __('Service Title', 'techbiz'),
				'type' 		=> Controls_Manager::TEXTAREA,
				'default'   => __('Development Services', 'techbiz'),
			]
		);

		$this->add_control(
			'service_url',
			[
				'label' 	=> __('Service Url', 'techbiz'),
				'type' 		=> Controls_Manager::TEXTAREA,
				'default'   => __('#', 'techbiz'),
			]
		);

		$this->add_control(
			'service_description',
			[
				'label' 	=> __('Service Description', 'techbiz'),
				'type' 		=> Controls_Manager::TEXTAREA,
				'default'   => __('Completely implement via highly efficient process improvements. engage high value before progressive data.', 'techbiz'),
			]
		);

		$this->add_control(
			'button_text',
			[
				'label' 	=> __('Button Text', 'techbiz'),
				'type' 		=> Controls_Manager::TEXTAREA,
				'default'   => __('Read More', 'techbiz'),
			]
		);

		$this->add_responsive_control(
			'service_align',
			[
				'label' 		=> __('Service Alignment', 'techbiz'),
				'type' 			=> Controls_Manager::CHOOSE,
				'options' 		=> [
					'left' 			=> [
						'title' 		=> __('Left', 'techbiz'),
						'icon' 			=> 'eicon-text-align-left',
					],
					'center' 		=> [
						'title' 		=> __('Center', 'techbiz'),
						'icon' 			=> 'eicon-text-align-center',
					],
					'right' 	=> [
						'title' 		=> __('Right', 'techbiz'),
						'icon' 			=> 'eicon-text-align-right',
					],
				],
				'default' 		=> 'left',
				'toggle' 		=> true,
				'selectors' 	=> [
					'{{WRAPPER}} .service-align-wrapper' => 'text-align: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'service_style_section',
			[
				'label' => __('Service Box Number Style', 'techbiz'),
				'tab' 	=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' 		=> 'background',
				'label' 	=> __('Background', 'techbiz'),
				'types' 	=> ['classic', 'gradient', 'video'],
				'selector' 	=> '{{WRAPPER}} .feature-style1,{{WRAPPER}} .service-style2 .service-content,{{WRAPPER}} .service-style1',
			]
		);

		$this->add_control(
			'service_title_color',
			[
				'label' 	=> __('Service Title Color', 'techbiz'),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .feature-style1 .feature-title a,{{WRAPPER}} .service-style2 .service-title a,{{WRAPPER}} .service-style1 .service-title a,{{WRAPPER}} .service-tb8 .service-front .service-title' => 'color: {{VALUE}}!important',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'service_title_typography',
				'label' 	=> __('Service Title Typography', 'techbiz'),
				'selector' 	=> '{{WRAPPER}} .feature-style1 .feature-title a,{{WRAPPER}} .service-style2 .service-title a,{{WRAPPER}} .service-style1 .service-title a,{{WRAPPER}} ..service-tb8 .service-front .service-title',
			]
		);

		$this->add_control(
			'service_desc_color',
			[
				'label' 	=> __('Service Desc Color', 'techbiz'),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .feature-style1 .feature-text,{{WRAPPER}} .service-style2 .service-text,{{WRAPPER}} .service-style1 .service-text,{{WRAPPER}} .service-tb8 .service-front .service-text' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'service_text_typography',
				'label' 	=> __('Service Box Text Typography', 'techbiz'),
				'selector' 	=> '{{WRAPPER}} .feature-style1 .feature-text,{{WRAPPER}} .service-style2 .service-text,{{WRAPPER}} .service-style1 .service-text,{{WRAPPER}} .service-tb8 .service-front .service-text',
			]
		);
	}

	protected function render() {

		$settings = $this->get_settings_for_display();

		if ($settings['service_style'] == '1') {
			echo '<div class="feature-style1 service-align-wrapper">';
			if (!empty($settings['service_image']['url'])) {
				echo '<div class="feature-icon">';
				echo techbiz_img_tag(array(
					'url'	=> esc_url($settings['service_image']['url'])
				));
				echo '</div>';
			}
			if (!empty($settings['service_title'])) {
				echo '<h3 class="feature-title h5">';
				echo '<a class="text-inherit" href="' . esc_url($settings['service_url']) . '">' . esc_html($settings['service_title']) . '</a>';
				echo '</h3>';
			}
			if (!empty($settings['service_description'])) {
				echo '<p class="feature-text">' . esc_html($settings['service_description']) . '</p>';
			}
			if (!empty($settings['button_text'])) {
				echo '<a href="' . esc_url($settings['service_url']) . '" class="vs-btn style3">' . esc_html($settings['button_text']) . '<i class="far fa-long-arrow-right"></i></a>';
			}
			echo '</div>';
		} elseif ($settings['service_style'] == '2') {
			echo '<div class="service-style2 service-align-wrapper">';
			echo '<div class="service-img">';
			if (!empty($settings['service_numbering'])) {
				echo '<span class="service-number">' . esc_html($settings['service_numbering']) . '</span>';
			}
			if (!empty($settings['service_image']['url'])) {
				echo techbiz_img_tag(array(
					'url'	=> esc_url($settings['service_image']['url'])
				));
			}
			echo '</div>';
			echo '<div class="service-content">';
			echo '<div class="service-shape" data-bg-src="' . esc_url($settings['service_bg_image']['url']) . '"></div>';
			if (!empty($settings['service_title'])) {
				echo '<h3 class="service-title h5"><a href="' . esc_url($settings['service_url']) . '">' . esc_html($settings['service_title']) . '</a></h3>';
			}
			if (!empty($settings['service_description'])) {
				echo '<p class="service-text">' . esc_html($settings['service_description']) . '</p>';
			}
			if (!empty($settings['button_text'])) {
				echo '<a href="' . esc_url($settings['service_url']) . '" class="link-btn">' . esc_html($settings['button_text']) . '<i class="far fa-arrow-right"></i></a>';
			}
			echo '</div>';
			echo '</div>';
		} elseif ($settings['service_style'] == '3' || $settings['service_style'] == '4') {
			if ($settings['service_style'] == '3') {
				$class = 'layout2';
			} else {
				$class = '';
			}
			echo '<div class="service-style1 service-align-wrapper ' . esc_attr($class) . '">';
			echo '<div class="service-bg" data-bg-src="' . esc_url($settings['service_bg_image']['url']) . '"></div>';
			if (!empty($settings['service_image']['url'])) {
				echo '<div class="service-icon">';
				echo techbiz_img_tag(array(
					'url'	=> esc_url($settings['service_image']['url'])
				));
				echo '</div>';
			}
			if (!empty($settings['service_title'])) {
				echo '<h3 class="service-title h5">';
				echo '<a href="' . esc_url($settings['service_url']) . '">' . esc_html($settings['service_title']) . '</a>';
				echo '</h3>';
			}
			if (!empty($settings['service_description'])) {
				echo '<p class="service-text">' . esc_html($settings['service_description']) . '</p>';
			}
			if (!empty($settings['button_text'])) {
				echo '<a href="' . esc_url($settings['service_url']) . '" class="vs-btn style3">' . esc_html($settings['button_text']) . '<i class="far fa-long-arrow-right"></i></a>';
			}
			echo '</div>';
		} elseif ($settings['service_style'] == '5') {
			echo '<div class="feature-style4">';
			if (!empty($settings['service_image']['url'])) {
				echo '<div class="feature-icon">';
				echo techbiz_img_tag(array(
					'url'	=> esc_url($settings['service_image']['url'])
				));
				echo '</div>';
			}
			if (!empty($settings['service_title'])) {
				echo '<h3 class="feature-title h5">';
				echo '<a class="text-inherit" href="' . esc_url($settings['service_url']) . '">' . esc_html($settings['service_title']) . '</a>';
				echo '</h3>';
			}
			if (!empty($settings['service_description'])) {
				echo '<p class="feature-text">' . esc_html($settings['service_description']) . '</p>';
			}
			if (!empty($settings['service_numbering'])) {
				echo '<span class="feature-number">' . esc_html($settings['service_numbering']) . '</span>';
			}
			echo '</div>';
		} elseif ($settings['service_style'] == '6') { ?>
			<div class="service-tb8">
				<div class="service-front">
					<div class="service-content" data-bg-src="<?php echo esc_url($settings['service_bg_image']['url']); ?>">
						<?php if (!empty($settings['service_icon'] || $settings['service_icon_bg'])) : ?>
							<div class="service-icon">
								<?php if (!empty($settings['service_icon'])) : ?>
									<i>
										<?php echo techbiz_img_tag(array(
											'url'	=> esc_url($settings['service_icon']['url'])
										)); ?>
									</i>
								<?php endif; ?>
								<?php if (!empty($settings['service_icon_bg'])) : ?>
									<?php echo techbiz_img_tag(array(
										'url'	=> esc_url($settings['service_icon_bg']['url']),
										'class' => esc_attr('shape'),
									)); ?>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if (!empty($settings['service_title'])) {
							echo '<h3 class="service-title h6">';
							echo '<a href="' . esc_url($settings['service_url']) . '">' . esc_html($settings['service_title']) . '</a>';
							echo '</h3>';
						} ?>
						<?php if (!empty($settings['service_description'])) {
							echo '<p class="service-text">' . esc_html($settings['service_description']) . '</p>';
						}; ?>
						<?php if ($settings['service_url']) : ?>
							<a class="service-link" href="<?php echo esc_url($settings['service_url']) ?>">
								<svg width="9" height="12" viewBox="0 0 9 12" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M2.65909 11.52L0.871094 9.732L4.96309 5.76L0.871094 1.788L2.65909 0L8.43109 5.76L2.65909 11.52Z" fill="#071A3E" />
								</svg>
							</a>
						<?php endif; ?>
					</div>
					<?php if (!empty($settings['service_image'])) : ?>
						<div class="service-img">
							<?php echo techbiz_img_tag(array(
								'url'	=> esc_url($settings['service_image']['url']),
								'class' => esc_attr('w-100'),
							)); ?>
						</div>
					<?php endif; ?>
				</div>
				<div class="service-back" data-bg-src="<?php echo esc_url($settings['service_image_bg_hover']['url']); ?>">
					<div class="service-content">

						<?php if (!empty($settings['service_icon'] || $settings['service_icon_bg'])) : ?>
							<div class="service-icon">
								<?php if (!empty($settings['service_icon'])) : ?>
									<i>
										<?php echo techbiz_img_tag(array(
											'url'	=> esc_url($settings['service_icon']['url'])
										)); ?>
									</i>
								<?php endif; ?>
								<?php if (!empty($settings['service_icon_bg'])) : ?>
									<?php echo techbiz_img_tag(array(
										'url'	=> esc_url($settings['service_icon_bg']['url']),
										'class' => esc_attr('shape'),
									)); ?>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if (!empty($settings['service_title'])) {
							echo '<h3 class="service-title h6">';
							echo '<a href="' . esc_url($settings['service_url']) . '">' . esc_html($settings['service_title']) . '</a>';
							echo '</h3>';
						}; ?>
						<?php if (!empty($settings['service_description'])) {
							echo '<p class="service-text">' . esc_html($settings['service_description']) . '</p>';
						}; ?>

						<div class="service-divider">
							<span></span>
						</div>
						<?php if ($settings['service_url']) : ?>
							<div class="d-flex justify-content-center service-footer">
								<a href="<?php echo esc_url($settings['service_url']); ?>" class="vs-btn style14"><?php echo esc_html($settings['button_text']) ?></a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
<?php }
	}
}
