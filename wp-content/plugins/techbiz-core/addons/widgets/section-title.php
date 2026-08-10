<?php

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Utils;

/**
 *
 * Section Title Widget .
 *
 */
class Techbiz_Section_Title_Widget extends Widget_Base
{

	public function get_name()
	{
		return 'techbizsectiontitle';
	}

	public function get_title()
	{
		return __('Section Title', 'techbiz');
	}

	public function get_icon()
	{
		return 'eicon-code';
	}

	public function get_categories()
	{
		return ['techbiz'];
	}

	protected function register_controls()
	{

		$this->start_controls_section(
			'section_title_section',
			[
				'label'		 	=> __('Section Title', 'techbiz'),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'section_title_style',
			[
				'label' 	=> __('Title Style', 'techbiz'),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> '1',
				'options' 	=> [
					'1'  		=> __('Style One', 'techbiz'),
					'2' 		=> __('Style Two', 'techbiz'),
					'3' 		=> __('Style Three', 'techbiz'),
				],
			]
		);
		$this->add_control(
			'section_title',
			[
				'label' 	=> __('Section Title', 'techbiz'),
				'type' 		=> Controls_Manager::TEXTAREA,
				'default'  	=> __('Section Title', 'techbiz')
			]
		);
		$this->add_control(
			'section_title_tag',
			[
				'label' 	=> __('Title Tag', 'techbiz'),
				'type' 		=> Controls_Manager::SELECT,
				'options' 	=> [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
				],
				'default' => 'h3',
			]
		);
		$this->add_control(
			'icon_class',
			[
				'label' 	=> __('Section Subtitle Icon Class', 'techbiz'),
				'type' 		=> Controls_Manager::TEXTAREA,
				'default'  	=> __('Section Subtitle Icon Class', 'techbiz')
			]
		);
		$this->add_control(
			'section_subtitle',
			[
				'label' 	=> __('Section Subtitle', 'techbiz'),
				'type' 		=> Controls_Manager::TEXTAREA,
				'default'  	=> __('Section Subtitle', 'techbiz')
			]
		);

		$this->add_control(
			'section_subtitle_tag',
			[
				'label' 	=> __('Subitle Tag', 'techbiz'),
				'type' 		=> Controls_Manager::SELECT,
				'options' 	=> [
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
					'p'  => 'P',
				],
				'default' 	=> 'h2',
				'condition'	=> ['section_subtitle!' => '']
			]
		);

		$this->add_control(
			'section_description',
			[
				'label' 	=> __('Section Description', 'techbiz'),
				'type' 		=> Controls_Manager::TEXTAREA,
				'default'  	=> __('Section Description', 'techbiz')
			]
		);

		$this->add_responsive_control(
			'section_title_align',
			[
				'label' 		=> __('Alignment', 'techbiz'),
				'type' 			=> Controls_Manager::CHOOSE,
				'options' 		=> [
					'left' 	=> [
						'title' 		=> __('Left', 'techbiz'),
						'icon' 			=> 'eicon-text-align-left',
					],
					'center' 	=> [
						'title' 		=> __('Center', 'techbiz'),
						'icon' 			=> 'eicon-text-align-center',
					],
					'right' 	=> [
						'title' 		=> __('Right', 'techbiz'),
						'icon' 			=> 'eicon-text-align-right',
					],
				],
				'default' 	=> 'left',
				'toggle' 	=> true,
				'selectors' 	=> [
					'{{WRAPPER}} .title-area' => 'text-align: {{VALUE}};',
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_title_style_section',
			[
				'label' => __('Section Title Style', 'techbiz'),
				'tab' 	=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'section_wrapper_margin',
			[
				'label' 		=> __('Section Wrapper Margin', 'techbiz'),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> ['px', '%', 'em'],
				'selectors' 	=> [
					'{{WRAPPER}} .title-area' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->add_responsive_control(
			'section_wrapper_padding',
			[
				'label' 		=> __('Section Wrapper Padding', 'techbiz'),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> ['px', '%', 'em'],
				'selectors' 	=> [
					'{{WRAPPER}} .title-area' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'separator' 	=> 'after'
			]
		);

		$this->add_control(
			'section_title_color',
			[
				'label' 	=> __('Section Title Color', 'techbiz'),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .title-selector' => 'color: {{VALUE}}',
				],
				'condition' => [
					'section_title!'    => ''
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'section_title_typography',
				'label' 	=> __('Section Title Typography', 'techbiz'),
				'selector' 	=> '{{WRAPPER}} .title-selector',
				'condition' => [
					'section_title!'    => ''
				]
			]
		);

		$this->add_responsive_control(
			'section_title_margin',
			[
				'label' 		=> __('Section Title Margin', 'techbiz'),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> ['px', '%', 'em'],
				'selectors' 	=> [
					'{{WRAPPER}} .title-selector' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'section_title!'    => ''
				]
			]
		);

		$this->add_responsive_control(
			'section_title_padding',
			[
				'label' 		=> __('Section Title Padding', 'techbiz'),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> ['px', '%', 'em'],
				'selectors' 	=> [
					'{{WRAPPER}} .title-selector' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' 	=> [
					'section_title!'    => ''
				]
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'border',
				'label' 	=> __('Border', 'techbiz'),
				'selector' 	=> '{{WRAPPER}} .title-selector',
				'condition' => [
					'section_title!'    => ''
				],
				'separator' => 'after'
			]
		);

		$this->add_control(
			'section_subtitle_color',
			[
				'label' 		=> __('Section Subtitle Color', 'techbiz'),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .subtitle-selector' => 'color: {{VALUE}}',
				],
				'condition' 	=> [
					'section_subtitle!'    => ''
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'section_subtitle_typography',
				'label' 	=> __('Section Subtitle Typography', 'techbiz'),
				'selector' 	=> '{{WRAPPER}} .subtitle-selector',
				'condition' => [
					'section_subtitle!'    => ''
				],
			]
		);

		$this->add_responsive_control(
			'section_subtitle_margin',
			[
				'label' 		=> __('Section Subtitle Margin', 'techbiz'),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> ['px', '%', 'em'],
				'selectors' 	=> [
					'{{WRAPPER}} .subtitle-selector' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' => [
					'section_subtitle!'    => ''
				],
			]
		);
		$this->add_control(
			'section_description_color',
			[
				'label' 	=> __('Section Description Color', 'techbiz'),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .title-area .desc' => 'color: {{VALUE}}',
				],
				'condition' => [
					'section_description!'    => ''
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'section_description_typography',
				'label' 	=> __('Section Description Typography', 'techbiz'),
				'selector' 	=> '{{WRAPPER}} .title-area .desc',
				'condition' => [
					'section_description!'    => ''
				],
			]
		);

		$this->add_responsive_control(
			'section_description_margin',
			[
				'label' 		=> __('Section Description Margin', 'techbiz'),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> ['px', '%', 'em'],
				'selectors' 	=> [
					'{{WRAPPER}} .title-area .desc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition' 	=> [
					'section_description!'    => ''
				],
			]
		);
		$this->end_controls_section();
	}

	protected function render()
	{

		$settings = $this->get_settings_for_display();

		$this->add_render_attribute('wrapper', 'class', 'title-area');

		echo '<!-- Section Title -->';
		echo '<div ' . $this->get_render_attribute_string('wrapper') . ' >';
		if (!empty($settings['section_subtitle'])) {
			echo '<' . esc_attr($settings['section_subtitle_tag']) . ' class="sec-subtitle subtitle-selector">';
			if ($settings['section_title_style'] == '2') {
				echo '<i class="' . esc_attr($settings['icon_class']) . '"></i>';
			}
			if ($settings['section_title_style'] == '3') {
				echo '<i>:-:-:</i>';
			}
			echo wp_kses_post($settings['section_subtitle']) . '</' . esc_attr($settings['section_subtitle_tag']) . '>';
		}
		if (!empty($settings['section_title'])) {
			echo '<' . esc_attr($settings['section_title_tag']) . ' class="sec-title3 title-selector h1">' . wp_kses_post($settings['section_title']) . '</' . esc_attr($settings['section_title_tag']) . '>';
		}
		if (!empty($settings['section_description'])) {
			echo techbiz_paragraph_tag(array(
				'text'	=> wp_kses_post($settings['section_description']),
				'class'	=> 'desc'
			));
		}
		echo '</div>';
		echo '<!-- End Section Title -->';
	}
}
