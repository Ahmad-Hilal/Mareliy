<?php

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;

/**
 *
 * Blog Post Widget .
 *
 */
class Techbiz_Blog_Post extends Widget_Base {

	public function get_name() {
		return 'techbizblogpost';
	}

	public function get_title() {
		return __('Blog Post', 'techbiz');
	}

	public function get_icon() {
		return 'eicon-code';
	}

	public function get_categories() {
		return ['techbiz'];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'blog_post_section',
			[
				'label' => __('Blog Post', 'techbiz'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'blog_post_style',
			[
				'label' 	=> __('Blog Style', 'techbiz'),
				'type' 		=> Controls_Manager::SELECT,
				'options'   => [
					'1'   		=> __('Style One', 'techbiz'),
					'2'   		=> __('Style Two', 'techbiz'),
					'3'   		=> __('Style Three', 'techbiz'),
					'4'   		=> __('Style Four', 'techbiz'),
					'5'   		=> __('Style Five', 'techbiz'),
					'6'   		=> __('Style Six', 'techbiz'),
				],
				'default'  	=> '1'
			]
		);

		$this->add_control(
			'blog_post_count',
			[
				'label' 	=> __('No of Post to show', 'techbiz'),
				'type' 		=> Controls_Manager::TEXT,
				'default'  	=> __('4', 'techbiz')
			]
		);

		$this->add_control(
			'title_count',
			[
				'label' 	=> __('Title Length', 'techbiz'),
				'type' 		=> Controls_Manager::TEXT,
				'default'  	=> __('4', 'techbiz'),
			]
		);

		$this->add_control(
			'excerpt_count',
			[
				'label' 	=> __('Excerpt Length', 'techbiz'),
				'type' 		=> Controls_Manager::TEXT,
				'default'  	=> __('15', 'techbiz'),
			]
		);

		$this->add_control(
			'blog_post_order',
			[
				'label' 	=> __('Order', 'techbiz'),
				'type' 		=> Controls_Manager::SELECT,
				'options'   => [
					'ASC'   	=> __('ASC', 'techbiz'),
					'DESC'   	=> __('DESC', 'techbiz'),
				],
				'default'  	=> 'DESC'
			]
		);

		$this->add_control(
			'blog_post_order_by',
			[
				'label' 	=> __('Order By', 'techbiz'),
				'type' 		=> Controls_Manager::SELECT,
				'options'   => [
					'ID'    	=> __('ID', 'techbiz'),
					'author'    => __('Author', 'techbiz'),
					'title'    	=> __('Title', 'techbiz'),
					'date'    	=> __('Date', 'techbiz'),
					'rand'    	=> __('Random', 'techbiz'),
				],
				'default'  	=> 'ID'
			]
		);

		$this->add_control(
			'exclude_cats',
			[
				'label' 		=> __('Exclude Categories', 'techbiz'),
				'type' 			=> Controls_Manager::SELECT2,
				'multiple' 		=> true,
				'options' 		=> $this->techbiz_get_categories(),
			]
		);

		$this->add_control(
			'exclude_tags',
			[
				'label' 		=> __('Exclude Tags', 'techbiz'),
				'type' 			=> Controls_Manager::SELECT2,
				'multiple' 		=> true,
				'options' 		=> $this->techbiz_get_tags(),
			]
		);

		$this->add_control(
			'exclude_post_id',
			[
				'label'         => __('Exclude Post', 'techbiz'),
				'type'          => Controls_Manager::SELECT2,
				'multiple'      => true,
				'options'       => $this->techbiz_post_id(),
			]
		);

		$this->add_control(
			'read_more_text',
			[
				'label' 	=> __('Read More Text', 'techbiz'),
				'type' 		=> Controls_Manager::TEXT,
				'default'  	=> __('Read More', 'techbiz'),
			]
		);

		$this->add_control(
			'btn_class',
			[
				'label' 	=> __('Button Class', 'techbiz'),
				'type' 		=> Controls_Manager::TEXT,
				'default'  	=> __('link-btn', 'techbiz'),
			]
		);

		$this->add_control(
			'background_image',
			[
				'label'   => esc_html__('Background Image', 'techbiz'),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'blog_post_style'    => '5'
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'slider_control_section',
			[
				'label' 		=> __('Slider Control', 'techbiz'),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'slide_to_show',
			[
				'label' 		=> __('Slide To Show', 'techbiz'),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' 	=> ['px'],
				'range' 		=> [
					'px' 			=> [
						'min' 			=> 0,
						'max' 			=> 10,
						'step'			=> 1,
					],
				],
				'default' 	=> [
					'unit' 		=> 'px',
					'size' 		=> 3,
				],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'post_title_style_section',
			[
				'label' 	=> __('Title', 'techbiz'),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'post_title_color',
			[
				'label' 		=> __('Title Color', 'techbiz'),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-blog .blog-title a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'post_title_color_hover',
			[
				'label' 		=> __('Title Color Hover', 'techbiz'),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-blog .blog-title a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'post_title_typography',
				'label' 	=> __('Title Typography', 'techbiz'),
				'selector' 	=> '{{WRAPPER}} .vs-blog .blog-title',
			]
		);

		$this->add_responsive_control(
			'post_title_margin',
			[
				'label' 		=> __('Title Margin', 'techbiz'),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> ['px', '%', 'em'],
				'selectors' 	=> [
					'{{WRAPPER}} .blog-grid .blog-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'post_title_padding',
			[
				'label' 		=> __('Title Padding', 'techbiz'),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> ['px', '%', 'em'],
				'selectors' 	=> [
					'{{WRAPPER}} .blog-grid .blog-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'meta_style',
			[
				'label' 	=> __('Meta', 'techbiz'),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'meta_color',
			[
				'label' 		=> __('Meta Color', 'techbiz'),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-blog .blog-meta a' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'meta_hover_color',
			[
				'label' 		=> __('Meta Hover Color', 'techbiz'),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-blog .blog-meta a:hover' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'meta_typography',
				'label' 	=> __('Meta Typography', 'techbiz'),
				'selector' 	=> '{{WRAPPER}} .vs-blog .blog-meta a',
			]
		);


		$this->add_control(
			'button_color',
			[
				'label' 		=> __('Button Color', 'techbiz'),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .link-btn,{{WRAPPER}} .vs-btn.style3' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'button_typography',
				'label' 	=> __('Button Typography', 'techbiz'),
				'selector' 	=> '{{WRAPPER}} .link-btn,{{WRAPPER}} .vs-btn.style3',
			]
		);

		$this->end_controls_section();
	}

	public function techbiz_get_categories() {
		$cats = get_terms(array(
			'taxonomy' => 'category',
			'hide_empty' => true,
		));

		$catarr = [];

		foreach ($cats as $singlecat) {
			$catarr[$singlecat->term_id] = __($singlecat->name, 'techbiz');
		}

		return $catarr;
	}

	public function techbiz_get_tags() {
		$cats = get_terms(array(
			'taxonomy' => 'post_tag',
			'hide_empty' => true,
		));

		$catarr = [];

		foreach ($cats as $singlecat) {
			$catarr[$singlecat->term_id] = __($singlecat->name, 'techbiz');
		}

		return $catarr;
	}

	// Get Specific Post
	public function techbiz_post_id() {
		$args = array(
			'post_type'         => 'post',
			'posts_per_page'    => -1,
		);

		$techbiz_post = new WP_Query($args);

		$postarray = [];

		while ($techbiz_post->have_posts()) {
			$techbiz_post->the_post();
			$postarray[get_the_Id()] = get_the_title();
		}
		wp_reset_postdata();
		return $postarray;
	}

	protected function render() {

		$settings = $this->get_settings_for_display();
		$exclude_post = $settings['exclude_post_id'];

		if (!empty($settings['exclude_cats']) && empty($settings['exclude_tags']) && empty($settings['exclude_post_id'])) {
			$args = array(
				'post_type'             => 'post',
				'posts_per_page'        => esc_attr($settings['blog_post_count']),
				'order'                 => esc_attr($settings['blog_post_order']),
				'orderby'               => esc_attr($settings['blog_post_order_by']),
				'ignore_sticky_posts'   => true,
				'category__not_in'      => $settings['exclude_cats']
			);
		} elseif (!empty($settings['exclude_cats']) &&  !empty($settings['exclude_tags']) && empty($settings['exclude_post_id'])) {
			$args = array(
				'post_type'             => 'post',
				'posts_per_page'        => esc_attr($settings['blog_post_count']),
				'order'                 => esc_attr($settings['blog_post_order']),
				'orderby'               => esc_attr($settings['blog_post_order_by']),
				'ignore_sticky_posts'   => true,
				'category__not_in'      => $settings['exclude_cats'],
				'tag__not_in'           => $settings['exclude_tags']
			);
		} elseif (!empty($settings['exclude_cats']) && !empty($settings['exclude_tags']) && !empty($settings['exclude_post_id'])) {
			$args = array(
				'post_type'             => 'post',
				'posts_per_page'        => esc_attr($settings['blog_post_count']),
				'order'                 => esc_attr($settings['blog_post_order']),
				'orderby'               => esc_attr($settings['blog_post_order_by']),
				'ignore_sticky_posts'   => true,
				'category__not_in'      => $settings['exclude_cats'],
				'tag__not_in'           => $settings['exclude_tags'],
				'post__not_in'          => $exclude_post
			);
		} elseif (!empty($settings['exclude_cats']) && empty($settings['exclude_tags']) && !empty($settings['exclude_post_id'])) {
			$args = array(
				'post_type'             => 'post',
				'posts_per_page'        => esc_attr($settings['blog_post_count']),
				'order'                 => esc_attr($settings['blog_post_order']),
				'orderby'               => esc_attr($settings['blog_post_order_by']),
				'ignore_sticky_posts'   => true,
				'category__not_in'      => $settings['exclude_cats'],
				'post__not_in'          => $exclude_post
			);
		} elseif (empty($settings['exclude_cats']) && !empty($settings['exclude_tags']) && !empty($settings['exclude_post_id'])) {
			$args = array(
				'post_type'             => 'post',
				'posts_per_page'        => esc_attr($settings['blog_post_count']),
				'order'                 => esc_attr($settings['blog_post_order']),
				'orderby'               => esc_attr($settings['blog_post_order_by']),
				'ignore_sticky_posts'   => true,
				'tag__not_in'           => $settings['exclude_tags'],
				'post__not_in'          => $exclude_post
			);
		} elseif (empty($settings['exclude_cats']) && !empty($settings['exclude_tags']) && empty($settings['exclude_post_id'])) {
			$args = array(
				'post_type'             => 'post',
				'posts_per_page'        => esc_attr($settings['blog_post_count']),
				'order'                 => esc_attr($settings['blog_post_order']),
				'orderby'               => esc_attr($settings['blog_post_order_by']),
				'ignore_sticky_posts'   => true,
				'tag__not_in'           => $settings['exclude_tags'],
			);
		} elseif (empty($settings['exclude_cats']) && empty($settings['exclude_tags']) && !empty($settings['exclude_post_id'])) {
			$args = array(
				'post_type'             => 'post',
				'posts_per_page'        => esc_attr($settings['blog_post_count']),
				'order'                 => esc_attr($settings['blog_post_order']),
				'orderby'               => esc_attr($settings['blog_post_order_by']),
				'ignore_sticky_posts'   => true,
				'post__not_in'          => $exclude_post
			);
		} else {
			$args = array(
				'post_type'             => 'post',
				'posts_per_page'        => esc_attr($settings['blog_post_count']),
				'order'                 => esc_attr($settings['blog_post_order']),
				'orderby'               => esc_attr($settings['blog_post_order_by']),
				'ignore_sticky_posts'   => true
			);
		}

		if ($settings['blog_post_style'] == '5' || $settings['blog_post_style']== '6') {
			$this->add_render_attribute('wrapper', 'class', 'row');
		} else {
			$this->add_render_attribute('wrapper', 'class', 'row vs-carousel');
			$this->add_render_attribute('wrapper', 'data-slick-arrows', 'true');
			$this->add_render_attribute('wrapper', 'data-slide-to-show', $settings['slide_to_show']['size']);
		}

		$blogpost = new WP_Query($args);

		if ($blogpost->have_posts()) {
			$index = 1;
			echo '<!-- blog Area -->';
			echo '<section class="vs-blog-wrapper">';
			echo '<div class="container">';
			echo '<div ' . $this->get_render_attribute_string('wrapper') . '>';
			while ($blogpost->have_posts()) {
				$blogpost->the_post();

				if ($settings['blog_post_style'] == '1' || $settings['blog_post_style'] == '2') {
					if ($settings['blog_post_style'] == '1') {
						$style_class = "blog-style1";
					} else {
						$style_class = "blog-style2";
					}
					echo '<div class="col-md-6">';
					echo '<div class="vs-blog ' . esc_html($style_class) . '">';
					echo '<div class="blog-img">';
					if (has_post_thumbnail()) {
						echo '<a href="' . esc_url(get_permalink()) . '">';
						the_post_thumbnail('home-slider-blog-image', array('class' => 'w-100'));
						echo '</a>';
					}
					echo '<div class="blog-content">';
					echo '<div class="blog-meta">';
					echo '<a href="' . esc_url(techbiz_blog_date_permalink()) . '"><i class="far fa-calendar"></i>';
					echo '<time datetime="' . esc_attr(get_the_date(DATE_W3C)) . '">' . esc_html(get_the_date()) . '</time>';
					echo '</a>';
					echo techbiz_anchor_tag(array(
						"text"  => wp_kses_post('<i class="fal fa-user"></i>' . ucwords(get_the_author())),
						"url"   => esc_url(get_author_posts_url(get_the_author_meta('ID')))
					));
					echo '</div>';
					echo '<h3 class="blog-title"><a href="' . esc_url(get_permalink()) . '">' . esc_html(wp_trim_words(get_the_title(), $settings['title_count'], '')) . '</a></h3>';
					if (!empty($settings['excerpt_count'])) {
						echo '<p class="blog-text">' . wp_kses_post(wp_trim_words(get_the_content(), $settings['excerpt_count'], '')) . '</p>';
					}
					echo '<a href="' . esc_url(get_permalink()) . '" class="' . esc_attr($settings['btn_class']) . '">' . esc_html($settings['read_more_text']) . '<i class="far fa-arrow-right"></i></a>';
					echo '</div>';
					echo '</div>';
					echo '</div>';
					echo '</div>';
				} elseif ($settings['blog_post_style'] == '3') {
					echo '<div class="col-md-6 col-lg-4 vs-blog blog-style3">';
					echo '<div class="blog-body">';
					if (has_post_thumbnail()) {
						echo '<div class="blog-img">';
						echo '<a href="' . esc_url(get_permalink()) . '">';
						the_post_thumbnail('home-slider-blog-image-three', array('class' => 'w-100'));
						echo '</a>';
						echo '</div>';
					}
					echo '<div class="blog-content">';
					echo '<div class="blog-meta">';
					echo '<a href="' . esc_url(techbiz_blog_date_permalink()) . '"><i class="far fa-calendar"></i>';
					echo '<time datetime="' . esc_attr(get_the_date(DATE_W3C)) . '">' . esc_html(get_the_date()) . '</time>';
					echo '</a>';
					echo techbiz_anchor_tag(array(
						"text"  => wp_kses_post('<i class="fal fa-user"></i>' . ucwords(get_the_author())),
						"url"   => esc_url(get_author_posts_url(get_the_author_meta('ID')))
					));
					echo '</div>';
					echo '<h3 class="blog-title h5"><a href="' . esc_url(get_permalink()) . '">' . esc_html(wp_trim_words(get_the_title(), $settings['title_count'], '')) . '</a></h3>';
					echo '<a href="' . esc_url(get_permalink()) . '" class="' . esc_attr($settings['btn_class']) . '">' . esc_html($settings['read_more_text']) . '<i class="far fa-arrow-right"></i></a>';
					echo '</div>';
					echo '</div>';
					echo '</div>';
				} elseif ($settings['blog_post_style'] == '4') {
					echo '<div class="col-md-6 col-lg-4 ">';
					echo '<div class="vs-blog blog-style4">';
					if (has_post_thumbnail()) {
						echo '<div class="blog-img">';
						echo '<a href="' . esc_url(get_permalink()) . '">';
						the_post_thumbnail('home-slider-blog-image-four', array('class' => 'w-100'));
						echo '</a>';
						echo '</div>';
					}

					echo '<div class="blog-content">';
					echo '<div class="blog-meta">';
					echo '<a href="' . esc_url(techbiz_blog_date_permalink()) . '"><i class="far fa-calendar"></i>';
					echo '<time datetime="' . esc_attr(get_the_date(DATE_W3C)) . '">' . esc_html(get_the_date()) . '</time>';
					echo '</a>';
					echo techbiz_anchor_tag(array(
						"text"  => wp_kses_post('<i class="fal fa-user"></i>' . ucwords(get_the_author())),
						"url"   => esc_url(get_author_posts_url(get_the_author_meta('ID')))
					));
					echo '</div>';
					echo '<h3 class="blog-title h5"><a href="' . esc_url(get_permalink()) . '">' . esc_html(wp_trim_words(get_the_title(), $settings['title_count'], '')) . '</a></h3>';
					echo '<a href="' . esc_url(get_permalink()) . '" class="' . esc_attr($settings['btn_class']) . '">' . esc_html($settings['read_more_text']) . '<i class="far fa-arrow-right"></i></a>';
					echo '</div>';
					echo '</div>';
					echo '</div>';
				} elseif ($settings['blog_post_style'] == '5') { ?>
					<div class="vs-blog <?php echo esc_attr(($index % 2 == 0) ? 'blog-tlbstyle8 background-image' : 'blog-tlbstyle7'); ?>" <?php if ($index % 2 == 0) : ?> style="background-image: url(<?php echo esc_url($settings['background_image']['url']); ?>)<?php endif; ?>;">
						<?php if (has_post_thumbnail()) {
							echo '<div class="blog-img">';
							echo '<a href="' . esc_url(get_permalink()) . '">';
							the_post_thumbnail('blog_thumb_485X220', array('class' => 'w-100'));
							echo '</a>';
							echo '</div>';
						}; ?>
						<div class="blog-content">
							<div class="blog-meta">
								<?php echo '<a href="' . esc_url(techbiz_blog_date_permalink()) . '">';
								echo '<time datetime="' . esc_attr(get_the_date(DATE_W3C)) . '">' . esc_html(get_the_date()) . '</time>'; ?>
								<?php echo techbiz_anchor_tag(array(
									"text"  => wp_kses_post('POST BY: ' . ucwords(get_the_author())),
									"url"   => esc_url(get_author_posts_url(get_the_author_meta('ID')))
								)); ?>
							</div>
							<h3 class="blog-title h5"><a href="<?php the_permalink(); ?>"><?php echo esc_html(wp_trim_words(get_the_title(), $settings['title_count'], '')); ?></a></h3>

							<a href="<?php the_permalink(); ?>" class="link-btn"><?php echo esc_html($settings['read_more_text']); ?></a>
						</div>
					</div>
				<?php
				} elseif ($settings['blog_post_style'] == '6') { ?>
					<div class="col-lg-4">
						<div class="vs-blog blog-tlbstyle9">
							<?php if (has_post_thumbnail()) {
								echo '<div class="blog-img">';
								echo '<a href="' . esc_url(get_permalink()) . '">';
								the_post_thumbnail('home-slider-blog-image', array('class' => 'w-100'));
								echo '</a>';
								echo '</div>';
							}; ?>
							<div class="blog-meta">
								<a class="blog-date" href="<?php echo esc_url(techbiz_blog_date_permalink()); ?>"><?php echo get_the_date('d') ?> <span><?php echo strtoupper(get_the_date("M")); ?></span></a>
								<?php echo techbiz_anchor_tag(array(
									"text"  => wp_kses_post('<i class="fas fa-user-tie"></i>' . ucwords(get_the_author())),
									"url"   => esc_url(get_author_posts_url(get_the_author_meta('ID')))
								)); ?>
							</div>
							<div class="blog-content">
								<h3 class="blog-title h5">
									<a href="<?php the_permalink(); ?>"><?php echo esc_html(wp_trim_words(get_the_title(), $settings['title_count'], '')); ?></a>
								</h3>
								<div class="blog-footer">
									<a href="<?php the_permalink(); ?>" class="link-btn">
										<?php echo esc_html($settings['read_more_text']); ?>
										<i class="fal fa-long-arrow-right"></i>
									</a>
									<a href="<?php comments_link(); ?>" class="blog-cmnt">
										<i class="fas fa-comments"></i>
										<?php comments_number(); ?>
									</a>
								</div>
							</div>
						</div>
					</div>
<?php }
				$index++;
			}
			wp_reset_postdata();
			echo '</div><!-- .row END -->';
			echo '</div><!-- .container END -->';
			echo '</section>';
			echo '<!-- blog Area end -->';
		}
	}
}
