<?php
/**
 * Builds the Mash Marketers Case Studies hub page (/case-studies/)
 * and 4 individual Case Study detail pages using 100% NATIVE Elementor
 * Flexbox/Grid Containers & native widgets (ZERO <style> / HTML widgets).
 * Idempotent: updates existing pages by slug/path instead of duplicating.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( "Run via: wp eval-file build_case_studies.php\n" );
}

$GLOBALS['mash_cs_seq'] = 1;
function mash_cs_id( $prefix = 'cs' ) {
	$n = $GLOBALS['mash_cs_seq']++;
	return substr( md5( $prefix . '_' . $n . '_mash_cs_native' ), 0, 7 );
}

function mash_cs_container( $settings, $elements = array() ) {
	$is_inner = ! empty( $settings['_is_inner'] );
	unset( $settings['_is_inner'] );
	return array(
		'id'       => mash_cs_id( 'con' ),
		'elType'   => 'container',
		'settings' => $settings,
		'elements' => $elements,
		'isInner'  => $is_inner,
	);
}

function mash_cs_widget( $type, $settings ) {
	return array(
		'id'         => mash_cs_id( $type ),
		'elType'     => 'widget',
		'settings'   => $settings,
		'elements'   => array(),
		'widgetType' => $type,
	);
}

function mash_cs_heading( $text, $tag = 'h2', $color = '#0C0C0C', $size = 36, $weight = '700', $extra = array() ) {
	$defaults = array(
		'title'                  => $text,
		'header_size'            => $tag,
		'title_color'            => $color,
		'typography_typography'  => 'custom',
		'typography_font_family' => 'Poppins',
		'typography_font_size'   => array( 'unit' => 'px', 'size' => $size, 'sizes' => array() ),
		'typography_font_weight' => $weight,
		'typography_line_height' => array( 'unit' => 'em', 'size' => 1.24, 'sizes' => array() ),
	);
	return mash_cs_widget( 'heading', array_merge( $defaults, $extra ) );
}

function mash_cs_text( $html, $color = '#4B5563', $size = 15, $extra = array() ) {
	$defaults = array(
		'editor'                 => $html,
		'text_color'             => $color,
		'typography_typography'  => 'custom',
		'typography_font_family' => 'Poppins',
		'typography_font_size'   => array( 'unit' => 'px', 'size' => $size, 'sizes' => array() ),
		'typography_font_weight' => '400',
		'typography_line_height' => array( 'unit' => 'em', 'size' => 1.65, 'sizes' => array() ),
	);
	return mash_cs_widget( 'text-editor', array_merge( $defaults, $extra ) );
}

function mash_cs_button( $text, $url, $variant = 'primary', $extra = array() ) {
	$base = array(
		'text'                          => $text,
		'link'                          => array( 'url' => $url, 'is_external' => '', 'nofollow' => '', 'custom_attributes' => '' ),
		'typography_typography'         => 'custom',
		'typography_font_family'        => 'Poppins',
		'typography_font_size'          => array( 'unit' => 'px', 'size' => 14, 'sizes' => array() ),
		'typography_font_weight'        => '600',
		'border_radius'                 => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
		'text_padding'                  => array( 'unit' => 'px', 'top' => '14', 'right' => '26', 'bottom' => '14', 'left' => '26', 'isLinked' => false ),
		'button_text_color'             => '#FFFFFF',
		'background_color'              => '#007BFF',
		'button_background_hover_color' => '#0C0C0C',
		'hover_color'                   => '#FFFFFF',
		'hover_animation'               => 'grow',
		'border_border'                 => 'solid',
		'border_width'                  => array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ),
		'border_color'                  => '#007BFF',
		'button_hover_border_color'     => '#0C0C0C',
	);
	if ( $variant === 'primary-on-dark' ) {
		$base['button_background_hover_color'] = '#FFFFFF';
		$base['hover_color']                   = '#0C0C0C';
		$base['button_hover_border_color']     = '#FFFFFF';
	}
	return mash_cs_widget( 'button', array_merge( $base, $extra ) );
}

function mash_cs_eyebrow( $label, $on_dark = false ) {
	$color = $on_dark ? '#66B2FF' : '#007BFF';
	return mash_cs_container( array(
		'content_width'    => 'full',
		'flex_direction'   => 'row',
		'flex_align_items' => 'center',
		'flex_wrap'        => 'nowrap',
		'flex_gap'         => array( 'column' => '12', 'row' => '0', 'isLinked' => false, 'unit' => 'px', 'size' => 12 ),
		'padding'          => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
		'_is_inner'        => true,
	), array(
		mash_cs_widget( 'divider', array(
			'text'                 => 'Divider',
			'color'                => '#007BFF',
			'weight'               => array( 'unit' => 'px', 'size' => 2, 'sizes' => array() ),
			'width'                => array( 'unit' => 'px', 'size' => 36, 'sizes' => array() ),
			'gap'                  => array( 'unit' => 'px', 'size' => 0, 'sizes' => array() ),
			'_element_width'       => 'initial',
			'_element_custom_width'=> array( 'unit' => 'px', 'size' => 36, 'sizes' => array() ),
		) ),
		mash_cs_heading( strtoupper( $label ), 'div', $color, 12, '600', array(
			'typography_letter_spacing' => array( 'unit' => 'px', 'size' => 1.1, 'sizes' => array() ),
			'typography_line_height'    => array( 'unit' => 'em', 'size' => 1.2, 'sizes' => array() ),
			'_element_width'            => 'auto',
		) ),
	) );
}

function mash_cs_badge( $label, $on_dark = false ) {
	return mash_cs_widget( 'heading', array(
		'title'                     => strtoupper( $label ),
		'header_size'               => 'div',
		'title_color'               => $on_dark ? '#7CC0FF' : '#0056B3',
		'typography_typography'     => 'custom',
		'typography_font_family'    => 'Poppins',
		'typography_font_size'      => array( 'unit' => 'px', 'size' => 11, 'sizes' => array() ),
		'typography_font_weight'    => '600',
		'typography_letter_spacing' => array( 'unit' => 'px', 'size' => 0.7, 'sizes' => array() ),
		'typography_line_height'    => array( 'unit' => 'em', 'size' => 1.2, 'sizes' => array() ),
		'_background_background'    => 'classic',
		'_background_color'         => $on_dark ? 'rgba(0, 123, 255, 0.16)' : '#EBF5FF',
		'_border_border'            => 'solid',
		'_border_width'             => array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ),
		'_border_color'             => $on_dark ? 'rgba(0, 123, 255, 0.45)' : '#BFDBFE',
		'_border_radius'            => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
		'_padding'                  => array( 'unit' => 'px', 'top' => '6', 'right' => '12', 'bottom' => '6', 'left' => '12', 'isLinked' => false ),
		'_element_width'            => 'auto',
		'_flex_align_self'          => 'flex-start',
	) );
}

function mash_cs_grid( $cols_desktop, $cols_tablet, $cols_mobile, $gap, $elements ) {
	return mash_cs_container( array(
		'content_width'        => 'full',
		'container_type'       => 'grid',
		'grid_columns_grid'    => array( 'unit' => 'fr', 'size' => $cols_desktop ),
		'grid_columns_grid_tablet' => array( 'unit' => 'fr', 'size' => $cols_tablet ),
		'grid_columns_grid_mobile' => array( 'unit' => 'fr', 'size' => $cols_mobile ),
		'grid_rows_grid'       => array( 'unit' => 'fr', 'size' => 1 ),
		'grid_gaps'            => array( 'column' => (string) $gap, 'row' => (string) $gap, 'isLinked' => true, 'unit' => 'px' ),
		'grid_justify_items'   => 'stretch',
		'grid_align_items'     => 'stretch',
		'padding'              => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
		'_is_inner'            => true,
	), $elements );
}

function mash_cs_hover_card_settings( $bg, $border_top_w, $border_top_color, $border_side_color, $hover_border_color, $hover_bg, $shadow_color, $lift_px = -5, $pad = 30 ) {
	return array(
		'content_width'                 => 'full',
		'flex_direction'                => 'column',
		'flex_gap'                      => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px', 'size' => 14 ),
		'background_background'         => 'classic',
		'background_color'              => $bg,
		'background_hover_background'   => 'classic',
		'background_hover_color'        => $hover_bg,
		'background_hover_transition'   => array( 'unit' => 's', 'size' => 0.25, 'sizes' => array() ),
		'border_border'                 => 'solid',
		'border_width'                  => array( 'unit' => 'px', 'top' => (string) $border_top_w, 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => false ),
		'border_color'                  => $border_side_color,
		'border_hover_border'           => 'solid',
		'border_hover_width'            => array( 'unit' => 'px', 'top' => (string) $border_top_w, 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => false ),
		'border_hover_color'            => $hover_border_color,
		'border_radius'                 => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
		'box_shadow_hover_box_shadow_type' => 'yes',
		'box_shadow_hover_box_shadow'   => array( 'horizontal' => 0, 'vertical' => 16, 'blur' => 36, 'spread' => 0, 'color' => $shadow_color ),
		'padding'                       => array( 'unit' => 'px', 'top' => (string) $pad, 'right' => (string) $pad, 'bottom' => (string) $pad, 'left' => (string) $pad, 'isLinked' => true ),
		'padding_mobile'                => array( 'unit' => 'px', 'top' => '22', 'right' => '20', 'bottom' => '22', 'left' => '20', 'isLinked' => false ),
		'_transform_translate_popover_hover' => 'transform',
		'_transform_translateY_effect_hover' => array( 'unit' => 'px', 'size' => $lift_px, 'sizes' => array() ),
		'_transform_transition_hover'   => array( 'unit' => 'ms', 'size' => 250, 'sizes' => array() ),
		'_is_inner'                     => true,
	);
}

function mash_cs_band( $bg, $inner_elements, $padding_y = 80, $bg_image = array() ) {
	$outer_settings = array(
		'content_width'         => 'full',
		'background_background' => 'classic',
		'background_color'      => $bg,
		'padding'               => array( 'unit' => 'px', 'top' => (string) $padding_y, 'right' => '24', 'bottom' => (string) $padding_y, 'left' => '24', 'isLinked' => false ),
		'padding_tablet'        => array( 'unit' => 'px', 'top' => '56', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ),
		'padding_mobile'        => array( 'unit' => 'px', 'top' => '44', 'right' => '16', 'bottom' => '44', 'left' => '16', 'isLinked' => false ),
		'flex_direction'        => 'column',
		'flex_align_items'      => 'center',
	);
	if ( ! empty( $bg_image['url'] ) ) {
		$outer_settings['background_image'] = array(
			'url'    => $bg_image['url'],
			'id'     => isset( $bg_image['id'] ) ? (int) $bg_image['id'] : '',
			'size'   => '',
			'alt'    => isset( $bg_image['alt'] ) ? $bg_image['alt'] : '',
			'source' => 'library',
		);
		$outer_settings['background_position']               = 'center center';
		$outer_settings['background_repeat']                 = 'no-repeat';
		$outer_settings['background_size']                   = 'cover';
		$outer_settings['background_overlay_background']     = 'gradient';
		$outer_settings['background_overlay_color']          = 'rgba(12, 12, 12, 0.90)';
		$outer_settings['background_overlay_color_b']        = 'rgba(12, 12, 12, 0.44)';
		$outer_settings['background_overlay_color_stop']     = array( 'unit' => '%', 'size' => 15, 'sizes' => array() );
		$outer_settings['background_overlay_color_b_stop']   = array( 'unit' => '%', 'size' => 100, 'sizes' => array() );
		$outer_settings['background_overlay_gradient_angle'] = array( 'unit' => 'deg', 'size' => 95, 'sizes' => array() );
		$outer_settings['background_overlay_opacity']        = array( 'unit' => 'px', 'size' => 1, 'sizes' => array() );
	}
	$inner = mash_cs_container( array(
		'content_width'  => 'boxed',
		'boxed_width'    => array( 'unit' => 'px', 'size' => 1200, 'sizes' => array() ),
		'flex_direction' => 'column',
		'flex_gap'       => array( 'column' => '22', 'row' => '22', 'isLinked' => true, 'unit' => 'px', 'size' => 22 ),
		'padding'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
		'_is_inner'      => true,
	), $inner_elements );
	return mash_cs_container( $outer_settings, array( $inner ) );
}

function mash_cs_cta_band() {
	return mash_cs_band( '#0C0C0C', array(
		mash_cs_eyebrow( 'Start a Project', true ),
		mash_cs_heading( 'Ready to create your next growth story?', 'h2', '#FFFFFF', 38, '700', array(
			'typography_font_size_tablet' => array( 'unit' => 'px', 'size' => 30, 'sizes' => array() ),
			'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 26, 'sizes' => array() ),
		) ),
		mash_cs_text( '<p>Tell us about your goals, audience, and market. Our team will build an integrated marketing plan focused on measurable outcomes.</p>', '#D1D5DB', 16, array(
			'_element_width'        => 'initial',
			'_element_custom_width' => array( 'unit' => 'px', 'size' => 680, 'sizes' => array() ),
		) ),
		mash_cs_button( 'Book a Consultation', home_url( '/contact-us/' ), 'primary-on-dark' ),
	), 72 );
}

function mash_cs_upsert_page( $slug, $title, $parent_id, $elementor_data, $seo_title, $seo_desc, $seo_kw, $schema ) {
	$path     = $parent_id ? get_post_field( 'post_name', $parent_id ) . '/' . $slug : $slug;
	$existing = get_page_by_path( $path, OBJECT, 'page' );

	$postarr = array(
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_parent'  => (int) $parent_id,
		'post_content' => '',
	);
	if ( $existing ) {
		$postarr['ID'] = $existing->ID;
		$pid           = wp_update_post( $postarr, true );
		$action        = 'UPDATED';
	} else {
		$pid    = wp_insert_post( $postarr, true );
		$action = 'CREATED';
	}
	if ( is_wp_error( $pid ) ) {
		fwrite( STDERR, "ERROR creating/updating $slug: " . $pid->get_error_message() . "\n" );
		return 0;
	}

	update_post_meta( $pid, '_wp_page_template', 'elementor_header_footer' );
	update_post_meta( $pid, '_astra_content_layout_flag', 'disabled' );
	update_post_meta( $pid, 'site-post-title', 'disabled' );
	update_post_meta( $pid, 'ast-site-content-layout', 'full-width-container' );
	update_post_meta( $pid, 'site-sidebar-layout', 'no-sidebar' );
	update_post_meta( $pid, '_elementor_edit_mode', 'builder' );
	update_post_meta( $pid, '_elementor_template_type', 'wp-page' );
	update_post_meta( $pid, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
	update_post_meta( $pid, '_elementor_data', wp_slash( wp_json_encode( $elementor_data ) ) );
	delete_post_meta( $pid, '_elementor_element_cache' );
	delete_post_meta( $pid, '_elementor_css' );

	update_post_meta( $pid, 'rank_math_title', $seo_title );
	update_post_meta( $pid, 'rank_math_description', $seo_desc );
	update_post_meta( $pid, 'rank_math_focus_keyword', $seo_kw );
	update_post_meta( $pid, '_mash_custom_schema', wp_slash( wp_json_encode( $schema ) ) );

	echo "$action PID=$pid SLUG=/$path/\n";
	return (int) $pid;
}

// =========================================================================
// CASE STUDIES DATA (sourced strictly from Case Studies.docx, agency voice)
// =========================================================================
$case_studies = array(
	array(
		'slug'       => 'lead-management-roi-optimization',
		'short'      => 'Lead Management & ROI',
		'index'      => '01',
		'hero_stat'  => '+30%',
		'hero_label' => 'Website Traffic',
		'category'   => 'Digital Marketing & Events',
		'title'      => 'Streamlined Lead Management Process for Optimizing ROI Across Digital Marketing and Event Campaigns',
		'summary'    => 'Rebuilt CRM integration, SEO/SEM campaigns, and event follow-up workflows for a technology solutions provider to lift lead quality and ROI.',
		'overview'   => 'We spearheaded strategic initiatives for a leading technology solutions provider to overcome challenges in lead quality, handling, and ROI tracking. Our digital marketing and operations framework delivered measurable improvements in lead management processes, campaign performance, and event-driven customer engagement.',
		'chips'      => array( '+30% Website Traffic', '+25% Conversion Rate', '+20% Event Conversions' ),
		'kpis'       => array(
			array( '+30%', 'Website Traffic' ),
			array( '+25%', 'Conversion Rate' ),
			array( '+20%', 'Event Conversions' ),
			array( '+20%', 'Social Media Reach' ),
			array( '+10%', 'Lead Acquisition' ),
		),
		'challenges' => array(
			array( 'Inefficient Lead Handling and Disjointed Integration', 'Disconnected CRM and marketing channels resulted in inconsistent lead quality, duplicate records, and missed opportunities for conversion.' ),
			array( 'Underperforming Digital Marketing Campaigns', 'SEO, SEM, and advertising efforts lacked optimization, leading to subpar website traffic, engagement, and reach.' ),
			array( 'Difficulty Measuring Marketing ROI', 'Inadequate tracking of lead generation and dollar-value contributions created uncertainty in campaign effectiveness.' ),
			array( 'Fragmented Lead Management Processes', 'Lack of standardization led to inefficiencies in capturing, cleaning, and consolidating leads, negatively impacting customer experience and sales conversion.' ),
		),
		'solutions'  => array(
			array( '1. Lead Handling Optimization', '<ul><li>Created a streamlined framework for lead capture and processing.</li><li>Ensured seamless CRM integration across digital platforms to improve efficiency.</li></ul>' ),
			array( '2. Digital Marketing Campaign Overhaul', '<ul><li>Enhanced SEO and SEM strategies to boost visibility and engagement.</li><li>Refined targeting, messaging, and UX design to improve conversion rates by 25%.</li><li>Leveraged advanced segmentation techniques for personalized customer journeys.</li></ul>' ),
			array( '3. Event-Specific Lead Management Strategy', '<ul><li>Developed a tailored approach for event leads, including:<ul><li><strong>Pre-event engagement tactics</strong> to build anticipation.</li><li><strong>Real-time lead tracking</strong> during events.</li><li>Personalized post-event follow-ups, thank-you emails, and nurturing sequences.</li></ul></li><li>Assigned dedicated sales representatives to ensure prompt follow-ups, increasing event lead conversions by 20%.</li></ul>' ),
		),
		'results'    => array(
			array( 'Digital Performance Gains', '<ul><li>30% increase in website traffic.</li><li>20% growth in social media reach.</li></ul>' ),
			array( 'Enhanced Lead Metrics', '<ul><li>10% rise in lead acquisition.</li><li>Improved lead quality and significant ROI enhancements.</li></ul>' ),
			array( 'Event Success', '<ul><li>Streamlined processes and personalized outreach drove a 20% boost in event-related conversions.</li></ul>' ),
		),
		'takeaway'   => 'This structured approach not only optimized ROI but also established scalable best practices for future campaigns and events.',
		'seo_title'  => 'Lead Management & ROI Case Study | Mash Marketers',
		'seo_desc'   => 'How we streamlined lead management, CRM integration, and event campaigns to drive +30% traffic, +25% conversion rate, and +20% event conversions.',
		'seo_kw'     => 'lead management ROI case study',
	),
	array(
		'slug'       => 'msg91-strategic-market-entry',
		'short'      => 'MSG91 Market Entry',
		'index'      => '02',
		'hero_stat'  => 'GTM',
		'hero_label' => 'Global Launch',
		'category'   => 'Go-To-Market & Growth',
		'title'      => 'Strategic Market Entry for a Startup Messaging Platform (MSG91.com)',
		'summary'    => 'Launched MSG91.com into a saturated global messaging market with integrated paid, inbound, SEO, ABM, and partnership programs on a startup budget.',
		'overview'   => 'We led the global market entry for MSG91.com, positioning the startup messaging platform as a competitive player in the global digital messaging industry. Our strategic execution maximized impact within a resource-constrained startup environment, resulting in rapid brand recognition and user acquisition.',
		'chips'      => array( 'Rapid Market Penetration', 'Strong User Base Growth', 'Optimized CAC & High ROI' ),
		'kpis'       => array(
			array( 'Rapid', 'Market Penetration' ),
			array( 'Strong', 'User Base Growth' ),
			array( 'Optimized', 'CAC & High ROI' ),
		),
		'challenges' => array(
			array( 'Breaking into a Competitive Market', 'Entering a highly saturated digital messaging industry with a new, unproven brand.' ),
			array( 'Resource Constraints', 'Leveraging limited budget and personnel for maximum market visibility and growth.' ),
		),
		'solutions'  => array(
			array( '1. Go-To-Market Strategy', '<ul><li>Developed and executed a comprehensive strategy incorporating:<ul><li><strong>Social media paid campaigns</strong> to drive immediate visibility.</li><li><strong>Google AdWords bidding</strong> to enhance search-based lead capture.</li><li>Industry-focused promotions targeting <strong>relevant groups and media outlets</strong> for credibility and reach.</li></ul></li></ul>' ),
			array( '2. Inbound and Outbound Marketing', '<ul><li>Deployed a mix of growth hacking initiatives, including:<ul><li><strong>Events, webinars, podcasts, videos, blogs, and email campaigns</strong> to nurture leads.</li><li><strong>PPC campaigns</strong> on platforms like Bing and Google to boost engagement.</li></ul></li></ul>' ),
			array( '3. Strategic Partnership Development', '<ul><li>Built partnerships with incubators, accelerators, and developer communities, expanding market reach and ecosystem influence.</li></ul>' ),
			array( '4. SEO Strategy', '<ul><li>Enhanced organic visibility by:<ul><li>Conducting <strong>keyword research</strong> to identify strategic content opportunities.</li><li>Resolving <strong>technical SEO issues</strong> to boost search engine rankings.</li></ul></li></ul>' ),
			array( '5. Collaboration with CRM & Sales Teams', '<ul><li>Partnered on <strong>Account-Based Marketing (ABM)</strong> campaigns, optimizing conversion points and improving lead quality and conversion rates.</li></ul>' ),
			array( '6. Marketing Automation and Data Analytics', '<ul><li>Integrated advanced tools to streamline marketing efforts, analyze campaign performance, and improve reporting.</li></ul>' ),
			array( '7. Team Structuring and Mentorship', '<ul><li>Structured and mentored the in-house marketing team, enhancing workflows, budget management, and overall productivity.</li></ul>' ),
		),
		'results'    => array(
			array( 'Rapid Market Penetration', '<ul><li>Established a strong market presence, achieving brand recognition and user acquisition in record time.</li></ul>' ),
			array( 'Growth in User Base', '<ul><li>Significant user base growth within the initial months post-launch.</li></ul>' ),
			array( 'Cost Optimization', '<ul><li>Optimized customer acquisition costs while maintaining high ROI.</li></ul>' ),
		),
		'takeaway'   => 'This comprehensive approach empowered MSG91.com to navigate a competitive landscape, achieve scalable growth, and position itself as a key player in the messaging industry.',
		'seo_title'  => 'MSG91 Market Entry Case Study | Mash Marketers',
		'seo_desc'   => 'How our go-to-market strategy launched MSG91.com globally with rapid market penetration, user base growth, and optimized customer acquisition costs.',
		'seo_kw'     => 'MSG91 market entry case study',
	),
	array(
		'slug'       => 'mobile-app-launch-scaling',
		'short'      => 'Mobile App Scaling',
		'index'      => '03',
		'hero_stat'  => '1,000+',
		'hero_label' => 'Downloads (3 Mo)',
		'category'   => 'Mobile App Marketing',
		'title'      => 'Launching and Scaling a Mobile Application in a Competitive Market',
		'summary'    => 'Combined launch campaigns, persona realignment, A/B testing, and monthly engagement plans to drive 1,000+ downloads and +40% user retention.',
		'overview'   => 'We planned and executed the launch and growth strategy for a mobile application entering a crowded market, combining persona realignment, iterative A/B testing, and monthly engagement campaigns to achieve 1,000+ downloads in the first three months and stronger user retention.',
		'chips'      => array( '1,000+ Downloads (3 Mo)', '+60% Brand Awareness', '+40% User Retention' ),
		'kpis'       => array(
			array( '1,000+', 'Downloads (First 3 Months)' ),
			array( '+60%', 'Brand Awareness' ),
			array( '+45%', 'User Interaction' ),
			array( '+40%', 'User Retention' ),
			array( '+35%', 'App Engagement' ),
			array( '+30%', 'Conversion Rate' ),
		),
		'challenges' => array(
			array( 'Crowded App Market', 'Establishing a significant presence and achieving user retention amidst intense competition.' ),
			array( 'Mismatched Target Personas', 'Initial marketing efforts revealed a gap between segmented personas and target audience expectations. For example, chefs\' fees were often too high for users/clients to afford, or users\' budgets were mismatched with available offerings, resulting in low conversion rates.' ),
		),
		'solutions'  => array(
			array( '1. App Launch and Marketing Strategy', '<ul><li>Led a dynamic digital marketing campaign that resulted in <strong>1,000+ downloads</strong> within the first three months post-launch.</li></ul>' ),
			array( '2. Persona Refinement and Alignment', '<ul><li>Conducted in-depth market research to redefine target personas, ensuring better alignment between user expectations and service providers.</li><li>Adjusted marketing messaging and segmentation strategies to improve conversion rates by <strong>30%</strong>.</li></ul>' ),
			array( '3. Product Testing and Development', '<ul><li>Employed <strong>A/B testing</strong> and iterative product enhancements, improving user retention rates by <strong>40%</strong>.</li></ul>' ),
			array( '4. Ongoing Engagement and Brand Building', '<ul><li>Developed and executed <strong>monthly marketing plans</strong>, achieving:<ul><li><strong>35% increase</strong> in app engagement.</li><li><strong>60% growth</strong> in brand awareness.</li><li><strong>45% rise</strong> in user interaction through targeted social media and content marketing campaigns.</li></ul></li></ul>' ),
			array( '5. Competitive Analysis and Strategic Insights', '<ul><li>Conducted in-depth competitive research to derive actionable insights, refining and optimizing marketing strategies for sustained growth.</li></ul>' ),
		),
		'results'    => array(
			array( 'Successful Launch', '<ul><li>Achieved an impressive user download rate, solidifying the app\'s presence in the market.</li></ul>' ),
			array( 'Improved Persona-Target Match', '<ul><li>Addressed mismatched pricing and budget expectations, leading to higher client satisfaction and stronger conversions.</li></ul>' ),
			array( 'Enhanced Engagement and Retention', '<ul><li>Improved retention metrics and established the app as a credible competitor in the digital landscape.</li></ul>' ),
			array( 'Increased Brand Recognition', '<ul><li>Boosted brand visibility and user interaction, driving long-term growth and loyalty.</li></ul>' ),
		),
		'takeaway'   => 'This case study highlights the importance of a well-coordinated launch strategy, refined persona alignment, and iterative development in addressing market gaps and achieving sustained growth.',
		'seo_title'  => 'Mobile App Launch & Scaling Case Study | Mash Marketers',
		'seo_desc'   => 'How our launch strategy, persona realignment, and A/B testing delivered 1,000+ downloads in 3 months, +60% brand awareness, and +40% retention.',
		'seo_kw'     => 'mobile app launch case study',
	),
	array(
		'slug'       => 'financial-services-marketing-operations',
		'short'      => 'Financial Services Ops',
		'index'      => '04',
		'hero_stat'  => '0',
		'hero_label' => 'Compliance Issues',
		'category'   => 'Marketing Operations & Compliance',
		'title'      => 'Streamlining Marketing Operations for a Financial Services Provider',
		'summary'    => 'Standardized creative briefs, compliance reviews, and vendor workflows to achieve zero compliance issues, 25% faster delivery, and 15% cost reduction.',
		'overview'   => 'We overhauled marketing operations, compliance workflows, and vendor management for a financial services provider operating in a highly regulated environment—eliminating compliance issues while reducing campaign delivery times by 25% and marketing costs by 15%.',
		'chips'      => array( 'Zero Compliance Issues', '25% Faster Delivery', '15% Cost Reduction' ),
		'kpis'       => array(
			array( 'Zero', 'Compliance Issues' ),
			array( '25%', 'Faster Campaign Delivery' ),
			array( '15%', 'Cost Reduction' ),
		),
		'challenges' => array(
			array( 'Inefficient Campaign Execution and High Marketing Costs', 'Struggled with project management inefficiencies, leading to delayed campaigns and increased operational expenses.' ),
			array( 'Compliance and Risk Mitigation Issues', 'Ineffective processes failed to minimize risks, negatively impacting brand reputation and operational efficiency.' ),
			array( 'Fragmented Creative Review and Approval Processes', 'Disjointed workflows between internal teams and external vendors caused delays due to inefficient review and feedback cycles, inconsistent messaging across social media, email, and traditional advertising, plus increased project costs and missed deadlines.' ),
		),
		'solutions'  => array(
			array( '1. Marketing Process Overhaul', '<ul><li>Developed and implemented a comprehensive strategy, including:<ul><li><strong>Standardized creative briefs, media plans, and traffic sheets</strong> to improve cross-functional collaboration.</li><li>Streamlined operations, reducing campaign delivery time by <strong>25%</strong> and enhancing project completion rates.</li></ul></li></ul>' ),
			array( '2. Compliance and Risk Management Improvements', '<ul><li>Enhanced compliance processes to mitigate risks effectively.</li><li>Achieved zero compliance issues, reducing marketing costs significantly.</li></ul>' ),
			array( '3. Vendor and Agency Management', '<ul><li>Centralized workflows and standardized approval processes using:<ul><li><strong>Unified brief templates</strong> for vendors and agencies.</li><li>Clear communication protocols to align cross-channel campaigns.</li></ul></li><li>Reduced project turnaround times and optimized resource allocation, driving a measurable increase in ROI.</li></ul>' ),
		),
		'results'    => array(
			array( 'Improved Efficiency', '<ul><li>Reduced campaign delivery times by 25%, increasing project completion rates.</li></ul>' ),
			array( 'Cost Savings', '<ul><li>Achieved a 15% reduction in marketing costs while maintaining compliance and mitigating risks.</li></ul>' ),
			array( 'Enhanced Vendor and Agency Collaboration', '<ul><li>Streamlined processes improved alignment across campaigns, boosting overall marketing effectiveness and ROI.</li></ul>' ),
		),
		'takeaway'   => 'These targeted organizational changes transformed the financial service provider\'s marketing operations, aligning brand messaging, improving compliance, and optimizing resource allocation. The result was a more agile, cost-effective, and efficient marketing strategy, essential for thriving in a highly regulated industry.',
		'seo_title'  => 'Financial Services Marketing Ops Case Study | Mash Marketers',
		'seo_desc'   => 'How we streamlined marketing operations and compliance for a financial services provider: zero compliance issues, 25% faster delivery, and 15% cost savings.',
		'seo_kw'     => 'financial services marketing operations case study',
	),
);

// =========================================================================
// 1. BUILD MAIN HUB PAGE (/case-studies/) — 100% NATIVE ELEMENTOR
// =========================================================================
$cards_els = array();
foreach ( $case_studies as $cs ) {
	$url = home_url( '/case-studies/' . $cs['slug'] . '/' );

	// Native stat header row
	$stat_row = mash_cs_container( array(
		'content_width'       => 'full',
		'flex_direction'      => 'row',
		'flex_justify_content'=> 'space-between',
		'flex_align_items'    => 'baseline',
		'border_border'       => 'solid',
		'border_width'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '1', 'left' => '0', 'isLinked' => false ),
		'border_color'        => '#E5E7EB',
		'padding'             => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '14', 'left' => '0', 'isLinked' => false ),
		'_is_inner'           => true,
	), array(
		mash_cs_container( array(
			'content_width'    => 'auto',
			'flex_direction'   => 'row',
			'flex_align_items' => 'baseline',
			'flex_gap'         => array( 'column' => '8', 'row' => '0', 'isLinked' => false, 'unit' => 'px', 'size' => 8 ),
			'padding'          => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
			'_is_inner'        => true,
		), array(
			mash_cs_heading( $cs['hero_stat'], 'div', '#007BFF', 34, '700', array( '_element_width' => 'auto', 'typography_line_height' => array( 'unit' => 'em', 'size' => 1, 'sizes' => array() ), '_padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '10', 'bottom' => '0', 'left' => '0', 'isLinked' => false ) ) ),
			mash_cs_heading( $cs['hero_label'], 'div', '#6B7280', 13, '500', array( '_element_width' => 'auto' ) ),
		) ),
		mash_cs_heading( $cs['index'], 'div', '#9CA3AF', 12, '600', array( '_element_width' => 'auto', 'typography_letter_spacing' => array( 'unit' => 'px', 'size' => 1, 'sizes' => array() ) ) ),
	) );

	// Native KPI chips row
	$chip_widgets = array();
	foreach ( $cs['chips'] as $chip ) {
		$chip_widgets[] = mash_cs_widget( 'heading', array(
			'title'                  => $chip,
			'header_size'            => 'div',
			'title_color'            => '#0C0C0C',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Poppins',
			'typography_font_size'   => array( 'unit' => 'px', 'size' => 12, 'sizes' => array() ),
			'typography_font_weight' => '600',
			'typography_line_height' => array( 'unit' => 'em', 'size' => 1.3, 'sizes' => array() ),
			'_background_background' => 'classic',
			'_background_color'      => '#F3F4F6',
			'_border_border'         => 'solid',
			'_border_width'          => array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true ),
			'_border_color'          => '#E5E7EB',
			'_padding'               => array( 'unit' => 'px', 'top' => '6', 'right' => '10', 'bottom' => '6', 'left' => '10', 'isLinked' => false ),
			'_element_width'         => 'auto',
		) );
	}
	$chips_row = mash_cs_container( array(
		'content_width'  => 'full',
		'flex_direction' => 'row',
		'flex_wrap'      => 'wrap',
		'flex_gap'       => array( 'column' => '8', 'row' => '8', 'isLinked' => true, 'unit' => 'px', 'size' => 8 ),
		'padding'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '8', 'left' => '0', 'isLinked' => false ),
		'_is_inner'      => true,
	), $chip_widgets );

	$card_settings = mash_cs_hover_card_settings( '#FFFFFF', 3, '#0C0C0C', '#E5E7EB', '#007BFF', '#FFFFFF', 'rgba(12, 12, 12, 0.12)', -6, 32 );
	$card_settings['border_color'] = '#E5E7EB';
	$card_settings['flex_justify_content'] = 'space-between';

	$cards_els[] = mash_cs_container( $card_settings, array(
		mash_cs_container( array(
			'content_width'  => 'full',
			'flex_direction' => 'column',
			'flex_gap'       => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px', 'size' => 14 ),
			'padding'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
			'_is_inner'      => true,
		), array(
			$stat_row,
			mash_cs_badge( $cs['category'], false ),
			mash_cs_heading( $cs['title'], 'h2', '#0C0C0C', 21, '600', array(
				'typography_line_height' => array( 'unit' => 'em', 'size' => 1.32, 'sizes' => array() ),
			) ),
			mash_cs_text( '<p>' . esc_html( $cs['summary'] ) . '</p>', '#4B5563', 14 ),
			$chips_row,
		) ),
		mash_cs_button( 'View Case Study →', $url, 'primary', array(
			'_margin' => array( 'unit' => 'px', 'top' => '12', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ),
		) ),
	) );
}

$hub_hero_bg  = array();
$hub_hero_att = get_posts( array(
	'post_type'      => 'attachment',
	'posts_per_page' => 1,
	'post_status'    => 'inherit',
	'orderby'        => 'ID',
	'order'          => 'DESC',
	'meta_key'       => '_wp_attached_file',
	'meta_value'     => 'cs-hero-hub',
	'meta_compare'   => 'LIKE',
) );
if ( ! empty( $hub_hero_att ) ) {
	$hub_hero_bg = array(
		'id'  => $hub_hero_att[0]->ID,
		'url' => wp_get_attachment_url( $hub_hero_att[0]->ID ),
		'alt' => get_post_meta( $hub_hero_att[0]->ID, '_wp_attachment_image_alt', true ),
	);
	echo "HUB_HERO_BG_MATCHED => ID=" . $hub_hero_att[0]->ID . "\n";
}

$hub_elements = array(
	mash_cs_band( '#0C0C0C', array(
		mash_cs_eyebrow( 'Initiatives and Achievements', true ),
		mash_cs_heading( 'Case Studies', 'h1', '#FFFFFF', 52, '700', array(
			'typography_font_size_tablet' => array( 'unit' => 'px', 'size' => 42, 'sizes' => array() ),
			'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 34, 'sizes' => array() ),
		) ),
		mash_cs_text( '<p>Explore how Mash Marketers solves complex growth challenges across digital acquisition, product launches, mobile scaling, and regulated marketing operations.</p>', '#D1D5DB', 17, array(
			'_element_width'        => 'initial',
			'_element_custom_width' => array( 'unit' => 'px', 'size' => 760, 'sizes' => array() ),
		) ),
	), 96, $hub_hero_bg ),
	mash_cs_band( '#F8F9FB', array(
		mash_cs_eyebrow( 'Selected Work', false ),
		mash_cs_grid( 2, 1, 1, 28, $cards_els ),
	), 80 ),
	mash_cs_cta_band(),
);

$hub_items_ld = array();
foreach ( $case_studies as $idx => $cs ) {
	$hub_items_ld[] = array(
		'@type'    => 'ListItem',
		'position' => $idx + 1,
		'name'     => $cs['title'],
		'url'      => home_url( '/case-studies/' . $cs['slug'] . '/' ),
	);
}
$hub_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'       => 'CollectionPage',
			'@id'         => home_url( '/case-studies/#webpage' ),
			'url'         => home_url( '/case-studies/' ),
			'name'        => 'Case Studies | Mash Marketers',
			'description' => 'Explore Mash Marketers case studies across digital marketing, go-to-market launches, mobile app scaling, and regulated marketing operations.',
			'mainEntity'  => array( '@type' => 'ItemList', 'itemListElement' => $hub_items_ld ),
		),
	),
);

$hub_id = mash_cs_upsert_page(
	'case-studies',
	'Case Studies',
	0,
	$hub_elements,
	'Case Studies | Mash Marketers',
	'Explore Mash Marketers case studies across digital marketing, go-to-market launches, mobile app scaling, and regulated marketing operations.',
	'marketing case studies',
	$hub_schema
);

// =========================================================================
// 2. LOOKUP MSG91 LOGO & 4 HERO BACKGROUND ATTACHMENTS
// =========================================================================
$msg91_logo_id  = 0;
$msg91_logo_url = '';
$msg91_att      = get_posts( array(
	'post_type'      => 'attachment',
	'posts_per_page' => 1,
	'post_status'    => 'inherit',
	'meta_key'       => '_wp_attached_file',
	'meta_value'     => 'client-logo-4',
	'meta_compare'   => 'LIKE',
) );
if ( ! empty( $msg91_att ) ) {
	$msg91_logo_id  = $msg91_att[0]->ID;
	$msg91_logo_url = wp_get_attachment_url( $msg91_logo_id );
}
echo "MSG91_LOGO_URL=$msg91_logo_url\n";

$hero_bg_files = array(
	'lead-management-roi-optimization'        => 'cs-hero-lead-management',
	'msg91-strategic-market-entry'            => 'cs-hero-msg91-market-entry',
	'mobile-app-launch-scaling'               => 'cs-hero-mobile-app-scaling',
	'financial-services-marketing-operations' => 'cs-hero-financial-operations',
);
$hero_bg_map = array();
foreach ( $hero_bg_files as $slug_key => $base_name ) {
	$att = get_posts( array(
		'post_type'      => 'attachment',
		'posts_per_page' => 1,
		'post_status'    => 'inherit',
		'orderby'        => 'ID',
		'order'          => 'DESC',
		'meta_key'       => '_wp_attached_file',
		'meta_value'     => $base_name,
		'meta_compare'   => 'LIKE',
	) );
	if ( ! empty( $att ) ) {
		$hero_bg_map[ $slug_key ] = array(
			'id'  => $att[0]->ID,
			'url' => wp_get_attachment_url( $att[0]->ID ),
			'alt' => get_post_meta( $att[0]->ID, '_wp_attachment_image_alt', true ),
		);
		echo "HERO_BG_MATCHED $slug_key => ID=" . $att[0]->ID . "\n";
	}
}

// =========================================================================
// 3. BUILD 4 INDIVIDUAL DETAIL PAGES — 100% NATIVE ELEMENTOR
// =========================================================================
foreach ( $case_studies as $cs ) {
	// KPI Strip (native Elementor Grid + interactive hover lift)
	$kpi_cards = array();
	$kpi_count = count( $cs['kpis'] );
	$kpi_cols  = ( $kpi_count >= 5 ) ? 5 : $kpi_count;
	foreach ( $cs['kpis'] as $kpi ) {
		$k_set = mash_cs_hover_card_settings( '#141418', 3, '#007BFF', 'rgba(255,255,255,0.12)', '#007BFF', '#1A1A22', 'rgba(0, 123, 255, 0.22)', -4, 22 );
		$k_set['border_color'] = 'rgba(255,255,255,0.12)';
		$k_set['flex_gap']     = array( 'column' => '6', 'row' => '6', 'isLinked' => true, 'unit' => 'px', 'size' => 6 );
		$kpi_cards[] = mash_cs_container( $k_set, array(
			mash_cs_heading( $kpi[0], 'div', '#FFFFFF', 28, '700', array( 'typography_line_height' => array( 'unit' => 'em', 'size' => 1.15, 'sizes' => array() ) ) ),
			mash_cs_heading( $kpi[1], 'div', '#D1D5DB', 13, '400', array( 'typography_line_height' => array( 'unit' => 'em', 'size' => 1.4, 'sizes' => array() ) ) ),
		) );
	}

	// Challenges (native 2-col Grid + hover lift)
	$ch_cards = array();
	foreach ( $cs['challenges'] as $ci => $ch ) {
		$num = sprintf( '%02d', $ci + 1 );
		$c_set = mash_cs_hover_card_settings( '#FFFFFF', 2, '#E5E7EB', '#E5E7EB', '#007BFF', '#FAFCFF', 'rgba(12, 12, 12, 0.09)', -4, 28 );
		$ch_cards[] = mash_cs_container( $c_set, array(
			mash_cs_heading( 'CHALLENGE ' . $num, 'div', '#007BFF', 12, '700', array( 'typography_letter_spacing' => array( 'unit' => 'px', 'size' => 1.2, 'sizes' => array() ) ) ),
			mash_cs_heading( $ch[0], 'h3', '#0C0C0C', 19, '600' ),
			mash_cs_text( '<p>' . esc_html( $ch[1] ) . '</p>', '#4B5563', 15 ),
		) );
	}

	// Solutions (native left-accent cards + hover tint & shadow)
	$sol_cards = array();
	foreach ( $cs['solutions'] as $sol ) {
		$s_set = mash_cs_hover_card_settings( '#FFFFFF', 1, '#E5E7EB', '#E5E7EB', '#007BFF', '#F8FBFF', 'rgba(12, 12, 12, 0.08)', -3, 28 );
		$s_set['border_width']       = array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '4', 'isLinked' => false );
		$s_set['border_hover_width'] = array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '4', 'isLinked' => false );
		$sol_cards[] = mash_cs_container( $s_set, array(
			mash_cs_heading( $sol[0], 'h3', '#0C0C0C', 19, '600' ),
			mash_cs_text( $sol[1], '#4B5563', 15 ),
		) );
	}

	// Results (native dark Grid + hover glow & lift)
	$res_cols  = ( count( $cs['results'] ) === 4 ) ? 2 : 3;
	$res_cards = array();
	foreach ( $cs['results'] as $res ) {
		$r_set = mash_cs_hover_card_settings( '#141418', 2, 'rgba(255,255,255,0.12)', 'rgba(255,255,255,0.12)', '#007BFF', '#1A1A22', 'rgba(0, 123, 255, 0.2)', -4, 26 );
		$res_cards[] = mash_cs_container( $r_set, array(
			mash_cs_heading( $res[0], 'h3', '#FFFFFF', 18, '600' ),
			mash_cs_text( $res[1], '#D1D5DB', 15 ),
		) );
	}

	// More Case Studies (native 3-col Grid + hover lift)
	$more_cards = array();
	foreach ( $case_studies as $other ) {
		if ( $other['slug'] === $cs['slug'] ) { continue; }
		$other_url = home_url( '/case-studies/' . $other['slug'] . '/' );
		$m_set     = mash_cs_hover_card_settings( '#F8F9FB', 2, '#E5E7EB', '#E5E7EB', '#007BFF', '#FFFFFF', 'rgba(12, 12, 12, 0.1)', -5, 24 );
		$m_set['flex_justify_content'] = 'space-between';
		$more_cards[] = mash_cs_container( $m_set, array(
			mash_cs_container( array(
				'content_width'  => 'full',
				'flex_direction' => 'column',
				'flex_gap'       => array( 'column' => '12', 'row' => '12', 'isLinked' => true, 'unit' => 'px', 'size' => 12 ),
				'padding'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
				'_is_inner'      => true,
			), array(
				mash_cs_badge( $other['category'], false ),
				mash_cs_heading( $other['title'], 'h3', '#0C0C0C', 17, '600', array( 'typography_line_height' => array( 'unit' => 'em', 'size' => 1.35, 'sizes' => array() ) ) ),
			) ),
			mash_cs_button( 'View Case Study →', $other_url, 'primary', array(
				'text_padding' => array( 'unit' => 'px', 'top' => '10', 'right' => '18', 'bottom' => '10', 'left' => '18', 'isLinked' => false ),
				'_margin'      => array( 'unit' => 'px', 'top' => '10', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ),
			) ),
		) );
	}

	// Hero items (100% native widgets)
	$hero_items = array(
		mash_cs_text(
			'<p style="margin:0;"><a href="' . esc_url( home_url( '/case-studies/' ) ) . '" style="color:#66B2FF;text-decoration:none;">Case Studies</a> <span style="color:#9CA3AF;">/ ' . esc_html( $cs['short'] ) . '</span></p>',
			'#9CA3AF',
			13
		),
		mash_cs_badge( $cs['category'], true ),
	);
	if ( $cs['slug'] === 'msg91-strategic-market-entry' && $msg91_logo_url ) {
		$hero_items[] = mash_cs_widget( 'image', array(
			'image'                 => array( 'url' => $msg91_logo_url, 'id' => $msg91_logo_id, 'size' => '', 'alt' => 'MSG91 logo', 'source' => 'library' ),
			'image_size'            => 'full',
			'align'                 => 'left',
			'width'                 => array( 'unit' => 'px', 'size' => 110, 'sizes' => array() ),
			'_background_background'=> 'classic',
			'_background_color'     => '#FFFFFF',
			'_padding'              => array( 'unit' => 'px', 'top' => '8', 'right' => '12', 'bottom' => '8', 'left' => '12', 'isLinked' => false ),
			'_element_width'        => 'auto',
			'_flex_align_self'      => 'flex-start',
		) );
	}
	$hero_items[] = mash_cs_heading( $cs['title'], 'h1', '#FFFFFF', 40, '700', array(
		'typography_font_size_tablet' => array( 'unit' => 'px', 'size' => 32, 'sizes' => array() ),
		'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 26, 'sizes' => array() ),
	) );
	$hero_items[] = mash_cs_text( '<p>' . esc_html( $cs['overview'] ) . '</p>', '#D1D5DB', 17, array(
		'_element_width'        => 'initial',
		'_element_custom_width' => array( 'unit' => 'px', 'size' => 860, 'sizes' => array() ),
	) );

	$hero_bg = isset( $hero_bg_map[ $cs['slug'] ] ) ? $hero_bg_map[ $cs['slug'] ] : array();
	$detail_elements = array(
		// 1. Hero (100% native background_image + background_overlay)
		mash_cs_band( '#0C0C0C', $hero_items, 92, $hero_bg ),
		// 2. Key Impact / KPI Strip
		mash_cs_band( '#0A0A0D', array(
			mash_cs_eyebrow( 'Key Impact', true ),
			mash_cs_grid( $kpi_cols, 2, 1, 16, $kpi_cards ),
		), 44 ),
		// 3. Challenges
		mash_cs_band( '#FFFFFF', array(
			mash_cs_eyebrow( 'The Challenge', false ),
			mash_cs_heading( 'Challenges', 'h2', '#0C0C0C', 34, '700' ),
			mash_cs_grid( 2, 1, 1, 24, $ch_cards ),
		), 72 ),
		// 4. Solutions Implemented
		mash_cs_band( '#F8F9FB', array(
			mash_cs_eyebrow( 'Our Approach', false ),
			mash_cs_heading( 'Solutions Implemented', 'h2', '#0C0C0C', 34, '700' ),
			mash_cs_container( array(
				'content_width'  => 'full',
				'flex_direction' => 'column',
				'flex_gap'       => array( 'column' => '18', 'row' => '18', 'isLinked' => true, 'unit' => 'px', 'size' => 18 ),
				'padding'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
				'_is_inner'      => true,
			), $sol_cards ),
		), 72 ),
		// 5. Results Achieved
		mash_cs_band( '#0C0C0C', array(
			mash_cs_eyebrow( 'Impact', true ),
			mash_cs_heading( 'Results Achieved', 'h2', '#FFFFFF', 34, '700' ),
			mash_cs_grid( $res_cols, 2, 1, 22, $res_cards ),
			mash_cs_container( array(
				'content_width'         => 'full',
				'background_background' => 'classic',
				'background_color'      => '#141418',
				'border_border'         => 'solid',
				'border_width'          => array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '4', 'isLinked' => false ),
				'border_color'          => 'rgba(255,255,255,0.12)',
				'padding'               => array( 'unit' => 'px', 'top' => '24', 'right' => '28', 'bottom' => '24', 'left' => '28', 'isLinked' => false ),
				'_is_inner'             => true,
			), array(
				mash_cs_text( '<p style="margin:0;">' . esc_html( $cs['takeaway'] ) . '</p>', '#F3F4F6', 16 ),
			) ),
		), 72 ),
		// 6. More Case Studies + Back link
		mash_cs_band( '#FFFFFF', array(
			mash_cs_eyebrow( 'Keep Exploring', false ),
			mash_cs_heading( 'More Case Studies', 'h2', '#0C0C0C', 32, '700' ),
			mash_cs_grid( 3, 2, 1, 24, $more_cards ),
			mash_cs_button( '← Back to All Case Studies', home_url( '/case-studies/' ), 'primary' ),
		), 68 ),
		// 7. Standard CTA
		mash_cs_cta_band(),
	);

	$page_url = home_url( '/case-studies/' . $cs['slug'] . '/' );
	$schema   = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array( '@type' => 'WebPage', '@id' => $page_url . '#webpage', 'url' => $page_url, 'name' => $cs['title'], 'description' => $cs['seo_desc'] ),
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $page_url . '#breadcrumb',
				'itemListElement' => array(
					array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
					array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Case Studies', 'item' => home_url( '/case-studies/' ) ),
					array( '@type' => 'ListItem', 'position' => 3, 'name' => $cs['short'], 'item' => $page_url ),
				),
			),
			array(
				'@type'       => 'Article',
				'@id'         => $page_url . '#article',
				'headline'    => $cs['title'],
				'description' => $cs['overview'],
				'author'      => array( '@type' => 'Organization', 'name' => 'Mash Marketers' ),
				'publisher'   => array( '@type' => 'Organization', 'name' => 'Mash Marketers' ),
			),
		),
	);

	mash_cs_upsert_page(
		$cs['slug'],
		$cs['title'],
		$hub_id,
		$detail_elements,
		$cs['seo_title'],
		$cs['seo_desc'],
		$cs['seo_kw'],
		$schema
	);
}

// =========================================================================
// 4. UPDATE MAIN MENU & FOOTER (idempotent)
// =========================================================================
$menu_id     = 3;
$items       = wp_get_nav_menu_items( $menu_id );
$has_cs_menu = false;
if ( $items ) {
	foreach ( $items as $it ) {
		if ( strpos( $it->url, '/case-studies' ) !== false || strtolower( trim( $it->title ) ) === 'case studies' ) {
			$has_cs_menu = true;
			break;
		}
	}
}
if ( ! $has_cs_menu ) {
	$mid = wp_update_nav_menu_item( $menu_id, 0, array(
		'menu-item-title'     => 'Case Studies',
		'menu-item-object-id' => $hub_id,
		'menu-item-object'    => 'page',
		'menu-item-type'      => 'post_type',
		'menu-item-status'    => 'publish',
		'menu-item-position'  => 5,
	) );
	echo "MENU_ADDED_ID=$mid\n";
} else {
	echo "MENU_ALREADY_HAS_CASE_STUDIES\n";
}

$footer_raw = get_post_meta( 25, '_elementor_data', true );
if ( $footer_raw && stripos( $footer_raw, 'Case Studies' ) === false ) {
	$footer_data  = json_decode( $footer_raw, true );
	$added_footer = false;
	$walk_footer  = function( &$nodes ) use ( &$walk_footer, &$added_footer ) {
		foreach ( $nodes as &$n ) {
			if ( ! $added_footer && isset( $n['widgetType'] ) && $n['widgetType'] === 'icon-list' && isset( $n['settings']['icon_list'] ) && is_array( $n['settings']['icon_list'] ) ) {
				foreach ( $n['settings']['icon_list'] as $li ) {
					if ( isset( $li['text'] ) && stripos( $li['text'], 'Privacy Policy' ) !== false ) {
						array_unshift( $n['settings']['icon_list'], array(
							'_id'           => mash_cs_id( 'fli' ),
							'text'          => 'Case Studies',
							'selected_icon' => array( 'value' => '', 'library' => '' ),
							'link'          => array( 'url' => '/case-studies/', 'is_external' => '', 'nofollow' => '', 'custom_attributes' => '' ),
						) );
						$added_footer = true;
						break;
					}
				}
			}
			if ( isset( $n['elements'] ) && is_array( $n['elements'] ) ) {
				$walk_footer( $n['elements'] );
			}
		}
	};
	$walk_footer( $footer_data );
	if ( $added_footer ) {
		update_post_meta( 25, '_elementor_data', wp_slash( wp_json_encode( $footer_data ) ) );
		delete_post_meta( 25, '_elementor_element_cache' );
		delete_post_meta( 25, '_elementor_css' );
		echo "FOOTER_UPDATED=YES\n";
	}
} else {
	echo "FOOTER_ALREADY_HAS_CASE_STUDIES\n";
}

flush_rewrite_rules();
if ( class_exists( '\\Elementor\\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
	echo "ELEMENTOR_CACHE_CLEARED\n";
}
echo "NATIVE_BUILD_COMPLETE\n";
