<?php
/**
 * Builds the Mash Marketers Case Studies hub page (/case-studies/)
 * and 4 individual Case Study detail pages using native Elementor Flexbox Containers.
 * Idempotent: updates existing pages by slug/path instead of duplicating.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( "Run via: wp eval-file build_case_studies.php\n" );
}

$GLOBALS['mash_cs_seq'] = 1;
function mash_cs_id( $prefix = 'cs' ) {
	$n = $GLOBALS['mash_cs_seq']++;
	return substr( md5( $prefix . '_' . $n . '_mash_cs' ), 0, 7 );
}

function mash_cs_container( $settings, $elements = array() ) {
	return array(
		'id'       => mash_cs_id( 'con' ),
		'elType'   => 'container',
		'settings' => $settings,
		'elements' => $elements,
		'isInner'  => ! empty( $settings['_is_inner'] ),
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
		'title'                      => $text,
		'header_size'                => $tag,
		'title_color'                => $color,
		'typography_typography'      => 'custom',
		'typography_font_family'     => 'Poppins',
		'typography_font_size'       => array( 'unit' => 'px', 'size' => $size, 'sizes' => array() ),
		'typography_font_weight'     => $weight,
		'typography_line_height'     => array( 'unit' => 'em', 'size' => 1.22, 'sizes' => array() ),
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
	$is_dark_hover = ( $variant === 'primary' || $variant === 'outline-light' );
	$base = array(
		'text'                       => $text,
		'link'                       => array( 'url' => $url, 'is_external' => '', 'nofollow' => '', 'custom_attributes' => '' ),
		'typography_typography'      => 'custom',
		'typography_font_family'     => 'Poppins',
		'typography_font_size'       => array( 'unit' => 'px', 'size' => 14, 'sizes' => array() ),
		'typography_font_weight'     => '600',
		'border_radius'              => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
		'text_padding'               => array( 'unit' => 'px', 'top' => '14', 'right' => '26', 'bottom' => '14', 'left' => '26', 'isLinked' => false ),
		'button_text_color'          => '#FFFFFF',
		'background_color'           => ( $variant === 'outline-light' ) ? 'rgba(255,255,255,0)' : '#007BFF',
		'button_background_hover_color' => ( $variant === 'primary' ) ? '#0C0C0C' : '#007BFF',
		'hover_color'                => '#FFFFFF',
	);
	if ( $variant === 'outline-light' ) {
		$base['border_border'] = 'solid';
		$base['border_width']  = array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true );
		$base['border_color']  = 'rgba(255,255,255,0.45)';
		$base['button_hover_border_color'] = '#007BFF';
	}
	if ( $variant === 'primary-on-dark' ) {
		$base['background_color'] = '#007BFF';
		$base['button_background_hover_color'] = '#FFFFFF';
		$base['hover_color'] = '#0C0C0C';
	}
	if ( $is_dark_hover && $variant === 'primary' ) {
		$base['border_border'] = 'solid';
		$base['border_width']  = array( 'unit' => 'px', 'top' => '1', 'right' => '1', 'bottom' => '1', 'left' => '1', 'isLinked' => true );
		$base['border_color']  = '#007BFF';
		$base['button_hover_border_color'] = '#0C0C0C';
	}
	return mash_cs_widget( 'button', array_merge( $base, $extra ) );
}

function mash_cs_band( $bg, $inner_elements, $padding_y = 80, $css_classes = '', $bg_image = array() ) {
	$outer_settings = array(
		'content_width'          => 'full',
		'background_background'  => 'classic',
		'background_color'       => $bg,
		'padding'                => array( 'unit' => 'px', 'top' => (string) $padding_y, 'right' => '24', 'bottom' => (string) $padding_y, 'left' => '24', 'isLinked' => false ),
		'padding_tablet'         => array( 'unit' => 'px', 'top' => '56', 'right' => '20', 'bottom' => '56', 'left' => '20', 'isLinked' => false ),
		'padding_mobile'         => array( 'unit' => 'px', 'top' => '44', 'right' => '16', 'bottom' => '44', 'left' => '16', 'isLinked' => false ),
		'flex_direction'         => 'column',
		'flex_align_items'       => 'center',
	);
	if ( ! empty( $bg_image['url'] ) ) {
		$outer_settings['background_image'] = array(
			'url'    => $bg_image['url'],
			'id'     => isset( $bg_image['id'] ) ? (int) $bg_image['id'] : '',
			'size'   => '',
			'alt'    => isset( $bg_image['alt'] ) ? $bg_image['alt'] : '',
			'source' => 'library',
		);
		$outer_settings['background_position'] = 'center center';
		$outer_settings['background_repeat']   = 'no-repeat';
		$outer_settings['background_size']     = 'cover';
		$outer_settings['background_overlay_background']     = 'gradient';
		$outer_settings['background_overlay_color']          = 'rgba(12, 12, 12, 0.90)';
		$outer_settings['background_overlay_color_b']        = 'rgba(12, 12, 12, 0.48)';
		$outer_settings['background_overlay_color_stop']     = array( 'unit' => '%', 'size' => 15, 'sizes' => array() );
		$outer_settings['background_overlay_color_b_stop']   = array( 'unit' => '%', 'size' => 100, 'sizes' => array() );
		$outer_settings['background_overlay_gradient_angle'] = array( 'unit' => 'deg', 'size' => 95, 'sizes' => array() );
		$outer_settings['background_overlay_opacity']        = array( 'unit' => 'px', 'size' => 1, 'sizes' => array() );
	}
	if ( $css_classes ) {
		$outer_settings['css_classes'] = $css_classes;
	}
	$inner = mash_cs_container( array(
		'content_width'  => 'boxed',
		'boxed_width'    => array( 'unit' => 'px', 'size' => 1200, 'sizes' => array() ),
		'flex_direction' => 'column',
		'flex_gap'       => array( 'column' => '20', 'row' => '20', 'isLinked' => true, 'unit' => 'px', 'size' => 20 ),
		'padding'        => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
		'_is_inner'      => true,
	), $inner_elements );
	return mash_cs_container( $outer_settings, array( $inner ) );
}

function mash_cs_eyebrow( $label, $on_dark = false ) {
	$color = $on_dark ? '#66B2FF' : '#007BFF';
	return mash_cs_widget( 'html', array(
		'html' => '<div class="mash-cs-eyebrow" style="color:' . esc_attr( $color ) . ';"><span></span>' . esc_html( $label ) . '</div>',
	) );
}

function mash_cs_shared_css() {
	return '<style id="mash-cs-styles">
.mash-cs-eyebrow{display:flex;align-items:center;gap:12px;font-family:"Poppins",sans-serif;font-size:13px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;margin:0;}
.mash-cs-eyebrow span{display:inline-block;width:36px;height:2px;background:#007BFF;flex-shrink:0;}
.mash-cs-breadcrumb{font-family:"Poppins",sans-serif;font-size:13px;color:#9CA3AF;margin:0 0 6px;}
.mash-cs-breadcrumb a{color:#66B2FF;text-decoration:none;}
.mash-cs-breadcrumb a:hover{color:#FFFFFF;text-decoration:underline;}
.mash-cs-badge{display:inline-block;align-self:flex-start;font-family:"Poppins",sans-serif;font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;padding:6px 12px;background:#EBF5FF;color:#0056B3;border:1px solid #BFDBFE;border-radius:0;}
.mash-cs-badge--dark{background:rgba(0,123,255,0.16);color:#7CC0FF;border-color:rgba(0,123,255,0.45);}
.mash-cs-grid-2,.mash-cs-grid-2 > .e-con-inner{display:grid !important;grid-template-columns:repeat(2,minmax(0,1fr)) !important;gap:28px !important;width:100% !important;max-width:100% !important;}
.mash-cs-grid-3,.mash-cs-grid-3 > .e-con-inner{display:grid !important;grid-template-columns:repeat(3,minmax(0,1fr)) !important;gap:24px !important;width:100% !important;max-width:100% !important;}
.mash-cs-grid-2 > .e-con-inner > .e-con,.mash-cs-grid-2 > .e-con,.mash-cs-grid-3 > .e-con-inner > .e-con,.mash-cs-grid-3 > .e-con{width:100% !important;max-width:100% !important;min-width:0 !important;}
.mash-cs-kpi-grid{display:grid !important;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:16px;width:100%;}
.mash-cs-card{background:#FFFFFF;border:1px solid #E5E7EB;border-top:3px solid #0C0C0C;border-radius:0;padding:32px;display:flex !important;flex-direction:column !important;height:100% !important;width:100% !important;max-width:100% !important;min-width:0 !important;box-sizing:border-box;transition:border-color .22s ease,box-shadow .22s ease,transform .22s ease;}
.mash-cs-card:hover{border-top-color:#007BFF;box-shadow:0 14px 34px rgba(12,12,12,0.08);transform:translateY(-3px);}
.mash-cs-card-footer{margin-top:auto !important;padding-top:16px;}
.mash-cs-stat-header{display:flex;align-items:baseline;justify-content:space-between;border-bottom:1px solid #E5E7EB;padding-bottom:16px;margin-bottom:4px;font-family:"Poppins",sans-serif;}
.mash-cs-stat-num{font-size:34px;font-weight:700;color:#007BFF;line-height:1;}
.mash-cs-stat-idx{font-size:12px;font-weight:600;color:#9CA3AF;letter-spacing:.08em;}
.mash-cs-chips{display:flex;flex-wrap:wrap;gap:8px;margin:4px 0 8px;}
.mash-cs-chip{font-family:"Poppins",sans-serif;font-size:12px;font-weight:600;color:#0C0C0C;background:#F3F4F6;border:1px solid #E5E7EB;padding:6px 10px;border-radius:0;line-height:1.3;}
.mash-cs-kpi-card{background:#141418;border:1px solid rgba(255,255,255,0.12);border-top:3px solid #007BFF;padding:22px 20px;border-radius:0;display:flex;flex-direction:column;gap:6px;height:100%;}
.mash-cs-kpi-val{font-family:"Poppins",sans-serif;font-size:28px;font-weight:700;color:#FFFFFF;line-height:1.15;}
.mash-cs-kpi-lbl{font-family:"Poppins",sans-serif;font-size:13px;font-weight:400;color:#D1D5DB;line-height:1.4;}
.mash-cs-challenge-card{background:#FFFFFF;border:1px solid #E5E7EB;padding:28px;border-radius:0;height:100%;display:flex !important;flex-direction:column;gap:10px;}
.mash-cs-num{font-family:"Poppins",sans-serif;font-size:12px;font-weight:700;color:#007BFF;letter-spacing:.1em;}
.mash-cs-solution-card{background:#FFFFFF;border:1px solid #E5E7EB;border-left:4px solid #007BFF;padding:26px 28px;border-radius:0;display:flex !important;flex-direction:column;gap:10px;}
.mash-cs-solution-card ul,.mash-cs-result-card ul{margin:0;padding-left:18px;font-family:"Poppins",sans-serif;font-size:15px;line-height:1.65;}
.mash-cs-solution-card ul{color:#4B5563;}
.mash-cs-solution-card ul ul{margin-top:6px;padding-left:18px;font-size:14px;}
.mash-cs-solution-card li,.mash-cs-result-card li{margin-bottom:6px;}
.mash-cs-solution-card li:last-child,.mash-cs-result-card li:last-child{margin-bottom:0;}
.mash-cs-result-card{background:#141418;border:1px solid rgba(255,255,255,0.12);padding:26px;border-radius:0;height:100%;display:flex !important;flex-direction:column;gap:10px;}
.mash-cs-result-card ul{color:#D1D5DB;}
.mash-cs-takeaway{background:#141418;border:1px solid rgba(255,255,255,0.12);border-left:4px solid #007BFF;padding:24px 28px;font-family:"Poppins",sans-serif;font-size:16px;font-weight:500;color:#F3F4F6;line-height:1.65;margin-top:8px;}
.mash-cs-back-link{font-family:"Poppins",sans-serif;font-size:14px;font-weight:600;color:#007BFF;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.mash-cs-back-link:hover{color:#0C0C0C;text-decoration:underline;}
.mash-cs-more-card{background:#F8F9FB;border:1px solid #E5E7EB;padding:24px;border-radius:0;display:flex;flex-direction:column;gap:10px;height:100%;transition:border-color .2s ease;}
.mash-cs-more-card:hover{border-color:#007BFF;}
.mash-cs-more-link{margin-top:auto;font-family:"Poppins",sans-serif;font-size:13px;font-weight:600;color:#007BFF;text-decoration:none;}
.mash-cs-more-link:hover{color:#0C0C0C;}
@media (max-width:1024px){
  .mash-cs-grid-3,.mash-cs-grid-3 > .e-con-inner{grid-template-columns:repeat(2,minmax(0,1fr)) !important;}
}
@media (max-width:767px){
  .mash-cs-grid-2,.mash-cs-grid-2 > .e-con-inner,.mash-cs-grid-3,.mash-cs-grid-3 > .e-con-inner{grid-template-columns:minmax(0,1fr) !important;}
  .mash-cs-card,.mash-cs-challenge-card,.mash-cs-solution-card,.mash-cs-result-card{padding:22px;}
  .mash-cs-kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
}
</style>';
}

function mash_cs_cta_band() {
	return mash_cs_band( '#0C0C0C', array(
		mash_cs_eyebrow( 'Start a Project', true ),
		mash_cs_heading( 'Ready to create your next growth story?', 'h2', '#FFFFFF', 38, '700', array(
			'typography_font_size_tablet' => array( 'unit' => 'px', 'size' => 30, 'sizes' => array() ),
			'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 26, 'sizes' => array() ),
		) ),
		mash_cs_text( '<p>Tell us about your goals, audience, and market. Our team will build an integrated marketing plan focused on measurable outcomes.</p>', '#D1D5DB', 16, array(
			'_element_width' => 'initial',
			'_element_custom_width' => array( 'unit' => 'px', 'size' => 680, 'sizes' => array() ),
		) ),
		mash_cs_button( 'Book a Consultation', home_url( '/contact-us/' ), 'primary-on-dark' ),
	), 72 );
}

function mash_cs_upsert_page( $slug, $title, $parent_id, $elementor_data, $seo_title, $seo_desc, $seo_kw, $schema ) {
	$path = $parent_id ? get_post_field( 'post_name', $parent_id ) . '/' . $slug : $slug;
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
		$pid = wp_update_post( $postarr, true );
		$action = 'UPDATED';
	} else {
		$pid = wp_insert_post( $postarr, true );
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

	echo "$action PID=$pid SLUG=/$path/ TITLE=$title\n";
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
			array(
				'title' => '1. Lead Handling Optimization',
				'items' => array(
					'Created a streamlined framework for lead capture and processing.',
					'Ensured seamless CRM integration across digital platforms to improve efficiency.',
				),
			),
			array(
				'title' => '2. Digital Marketing Campaign Overhaul',
				'items' => array(
					'Enhanced SEO and SEM strategies to boost visibility and engagement.',
					'Refined targeting, messaging, and UX design to improve conversion rates by 25%.',
					'Leveraged advanced segmentation techniques for personalized customer journeys.',
				),
			),
			array(
				'title' => '3. Event-Specific Lead Management Strategy',
				'items' => array(
					'Developed a tailored approach for event leads, including:<ul><li><strong>Pre-event engagement tactics</strong> to build anticipation.</li><li><strong>Real-time lead tracking</strong> during events.</li><li>Personalized post-event follow-ups, thank-you emails, and nurturing sequences.</li></ul>',
					'Assigned dedicated sales representatives to ensure prompt follow-ups, increasing event lead conversions by 20%.',
				),
			),
		),
		'results'    => array(
			array( 'Digital Performance Gains', array( '30% increase in website traffic.', '20% growth in social media reach.' ) ),
			array( 'Enhanced Lead Metrics', array( '10% rise in lead acquisition.', 'Improved lead quality and significant ROI enhancements.' ) ),
			array( 'Event Success', array( 'Streamlined processes and personalized outreach drove a 20% boost in event-related conversions.' ) ),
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
			array(
				'title' => '1. Go-To-Market Strategy',
				'items' => array(
					'Developed and executed a comprehensive strategy incorporating:<ul><li><strong>Social media paid campaigns</strong> to drive immediate visibility.</li><li><strong>Google AdWords bidding</strong> to enhance search-based lead capture.</li><li>Industry-focused promotions targeting <strong>relevant groups and media outlets</strong> for credibility and reach.</li></ul>',
				),
			),
			array(
				'title' => '2. Inbound and Outbound Marketing',
				'items' => array(
					'Deployed a mix of growth hacking initiatives, including:<ul><li><strong>Events, webinars, podcasts, videos, blogs, and email campaigns</strong> to nurture leads.</li><li><strong>PPC campaigns</strong> on platforms like Bing and Google to boost engagement.</li></ul>',
				),
			),
			array(
				'title' => '3. Strategic Partnership Development',
				'items' => array(
					'Built partnerships with incubators, accelerators, and developer communities, expanding market reach and ecosystem influence.',
				),
			),
			array(
				'title' => '4. SEO Strategy',
				'items' => array(
					'Enhanced organic visibility by:<ul><li>Conducting <strong>keyword research</strong> to identify strategic content opportunities.</li><li>Resolving <strong>technical SEO issues</strong> to boost search engine rankings.</li></ul>',
				),
			),
			array(
				'title' => '5. Collaboration with CRM & Sales Teams',
				'items' => array(
					'Partnered on <strong>Account-Based Marketing (ABM)</strong> campaigns, optimizing conversion points and improving lead quality and conversion rates.',
				),
			),
			array(
				'title' => '6. Marketing Automation and Data Analytics',
				'items' => array(
					'Integrated advanced tools to streamline marketing efforts, analyze campaign performance, and improve reporting.',
				),
			),
			array(
				'title' => '7. Team Structuring and Mentorship',
				'items' => array(
					'Structured and mentored the in-house marketing team, enhancing workflows, budget management, and overall productivity.',
				),
			),
		),
		'results'    => array(
			array( 'Rapid Market Penetration', array( 'Established a strong market presence, achieving brand recognition and user acquisition in record time.' ) ),
			array( 'Growth in User Base', array( 'Significant user base growth within the initial months post-launch.' ) ),
			array( 'Cost Optimization', array( 'Optimized customer acquisition costs while maintaining high ROI.' ) ),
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
			array(
				'title' => '1. App Launch and Marketing Strategy',
				'items' => array(
					'Led a dynamic digital marketing campaign that resulted in <strong>1,000+ downloads</strong> within the first three months post-launch.',
				),
			),
			array(
				'title' => '2. Persona Refinement and Alignment',
				'items' => array(
					'Conducted in-depth market research to redefine target personas, ensuring better alignment between user expectations and service providers.',
					'Adjusted marketing messaging and segmentation strategies to improve conversion rates by <strong>30%</strong>.',
				),
			),
			array(
				'title' => '3. Product Testing and Development',
				'items' => array(
					'Employed <strong>A/B testing</strong> and iterative product enhancements, improving user retention rates by <strong>40%</strong>.',
				),
			),
			array(
				'title' => '4. Ongoing Engagement and Brand Building',
				'items' => array(
					'Developed and executed <strong>monthly marketing plans</strong>, achieving:<ul><li><strong>35% increase</strong> in app engagement.</li><li><strong>60% growth</strong> in brand awareness.</li><li><strong>45% rise</strong> in user interaction through targeted social media and content marketing campaigns.</li></ul>',
				),
			),
			array(
				'title' => '5. Competitive Analysis and Strategic Insights',
				'items' => array(
					'Conducted in-depth competitive research to derive actionable insights, refining and optimizing marketing strategies for sustained growth.',
				),
			),
		),
		'results'    => array(
			array( 'Successful Launch', array( 'Achieved an impressive user download rate, solidifying the app\'s presence in the market.' ) ),
			array( 'Improved Persona-Target Match', array( 'Addressed mismatched pricing and budget expectations, leading to higher client satisfaction and stronger conversions.' ) ),
			array( 'Enhanced Engagement and Retention', array( 'Improved retention metrics and established the app as a credible competitor in the digital landscape.' ) ),
			array( 'Increased Brand Recognition', array( 'Boosted brand visibility and user interaction, driving long-term growth and loyalty.' ) ),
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
			array(
				'title' => '1. Marketing Process Overhaul',
				'items' => array(
					'Developed and implemented a comprehensive strategy, including:<ul><li><strong>Standardized creative briefs, media plans, and traffic sheets</strong> to improve cross-functional collaboration.</li><li>Streamlined operations, reducing campaign delivery time by <strong>25%</strong> and enhancing project completion rates.</li></ul>',
				),
			),
			array(
				'title' => '2. Compliance and Risk Management Improvements',
				'items' => array(
					'Enhanced compliance processes to mitigate risks effectively.',
					'Achieved zero compliance issues, reducing marketing costs significantly.',
				),
			),
			array(
				'title' => '3. Vendor and Agency Management',
				'items' => array(
					'Centralized workflows and standardized approval processes using:<ul><li><strong>Unified brief templates</strong> for vendors and agencies.</li><li>Clear communication protocols to align cross-channel campaigns.</li></ul>',
					'Reduced project turnaround times and optimized resource allocation, driving a measurable increase in ROI.',
				),
			),
		),
		'results'    => array(
			array( 'Improved Efficiency', array( 'Reduced campaign delivery times by 25%, increasing project completion rates.' ) ),
			array( 'Cost Savings', array( 'Achieved a 15% reduction in marketing costs while maintaining compliance and mitigating risks.' ) ),
			array( 'Enhanced Vendor and Agency Collaboration', array( 'Streamlined processes improved alignment across campaigns, boosting overall marketing effectiveness and ROI.' ) ),
		),
		'takeaway'   => 'These targeted organizational changes transformed the financial service provider\'s marketing operations, aligning brand messaging, improving compliance, and optimizing resource allocation. The result was a more agile, cost-effective, and efficient marketing strategy, essential for thriving in a highly regulated industry.',
		'seo_title'  => 'Financial Services Marketing Ops Case Study | Mash Marketers',
		'seo_desc'   => 'How we streamlined marketing operations and compliance for a financial services provider: zero compliance issues, 25% faster delivery, and 15% cost savings.',
		'seo_kw'     => 'financial services marketing operations case study',
	),
);

// =========================================================================
// 1. BUILD MAIN HUB PAGE (/case-studies/)
// =========================================================================
$cards_els = array();
foreach ( $case_studies as $cs ) {
	$url = home_url( '/case-studies/' . $cs['slug'] . '/' );
	$chips_html = '<div class="mash-cs-chips">';
	foreach ( $cs['chips'] as $chip ) {
		$chips_html .= '<span class="mash-cs-chip">' . esc_html( $chip ) . '</span>';
	}
	$chips_html .= '</div>';

	$cards_els[] = mash_cs_container( array(
		'css_classes'    => 'mash-cs-card',
		'flex_direction' => 'column',
		'flex_gap'       => array( 'column' => '14', 'row' => '14', 'isLinked' => true, 'unit' => 'px', 'size' => 14 ),
		'_is_inner'      => true,
	), array(
		mash_cs_widget( 'html', array(
			'html' => '<div class="mash-cs-stat-header"><div><span class="mash-cs-stat-num">' . esc_html( $cs['hero_stat'] ) . '</span> <span style="font-family:Poppins,sans-serif;font-size:13px;color:#6B7280;margin-left:6px;">' . esc_html( $cs['hero_label'] ) . '</span></div><span class="mash-cs-stat-idx">' . esc_html( $cs['index'] ) . '</span></div>',
		) ),
		mash_cs_widget( 'html', array(
			'html' => '<span class="mash-cs-badge">' . esc_html( $cs['category'] ) . '</span>',
		) ),
		mash_cs_heading( $cs['title'], 'h2', '#0C0C0C', 21, '600', array(
			'typography_line_height' => array( 'unit' => 'em', 'size' => 1.32, 'sizes' => array() ),
		) ),
		mash_cs_text( '<p>' . esc_html( $cs['summary'] ) . '</p>', '#4B5563', 14 ),
		mash_cs_widget( 'html', array( 'html' => $chips_html ) ),
		mash_cs_container( array(
			'css_classes' => 'mash-cs-card-footer',
			'padding'     => array( 'unit' => 'px', 'top' => '8', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ),
			'_is_inner'   => true,
		), array(
			mash_cs_button( 'View Case Study →', $url, 'primary' ),
		) ),
	) );
}

$hub_elements = array(
	mash_cs_band( '#0C0C0C', array(
		mash_cs_widget( 'html', array( 'html' => mash_cs_shared_css() ) ),
		mash_cs_eyebrow( 'Initiatives and Achievements', true ),
		mash_cs_heading( 'Case Studies', 'h1', '#FFFFFF', 52, '700', array(
			'typography_font_size_tablet' => array( 'unit' => 'px', 'size' => 42, 'sizes' => array() ),
			'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 34, 'sizes' => array() ),
		) ),
		mash_cs_text( '<p>Explore how Mash Marketers solves complex growth challenges across digital acquisition, product launches, mobile scaling, and regulated marketing operations.</p>', '#D1D5DB', 17, array(
			'_element_width'        => 'initial',
			'_element_custom_width' => array( 'unit' => 'px', 'size' => 760, 'sizes' => array() ),
		) ),
	), 88 ),
	mash_cs_band( '#F8F9FB', array(
		mash_cs_eyebrow( 'Selected Work', false ),
		mash_cs_container( array(
			'content_width' => 'full',
			'css_classes'   => 'mash-cs-grid-2',
			'padding'       => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
			'_is_inner'     => true,
		), $cards_els ),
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
			'mainEntity'  => array(
				'@type'           => 'ItemList',
				'itemListElement' => $hub_items_ld,
			),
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
// 2. BUILD 4 INDIVIDUAL CASE STUDY DETAIL PAGES
// =========================================================================
$msg91_logo_url = '';
$msg91_att = get_posts( array(
	'post_type'      => 'attachment',
	'posts_per_page' => 1,
	'post_status'    => 'inherit',
	'meta_key'       => '_wp_attached_file',
	'meta_value'     => 'client-logo-4',
	'meta_compare'   => 'LIKE',
) );
if ( ! empty( $msg91_att ) ) {
	$msg91_logo_url = wp_get_attachment_url( $msg91_att[0]->ID );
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
		echo "HERO_BG_MATCHED $slug_key => ID=" . $att[0]->ID . " URL=" . $hero_bg_map[ $slug_key ]['url'] . "\n";
	} else {
		echo "HERO_BG_MISSING $slug_key\n";
	}
}

foreach ( $case_studies as $cs ) {
	// KPI Strip HTML (inside clean Elementor band)
	$kpi_html = '<div class="mash-cs-kpi-grid">';
	foreach ( $cs['kpis'] as $kpi ) {
		$kpi_html .= '<div class="mash-cs-kpi-card"><div class="mash-cs-kpi-val">' . esc_html( $kpi[0] ) . '</div><div class="mash-cs-kpi-lbl">' . esc_html( $kpi[1] ) . '</div></div>';
	}
	$kpi_html .= '</div>';

	// Challenges grid
	$ch_cards = array();
	foreach ( $cs['challenges'] as $ci => $ch ) {
		$num = sprintf( '%02d', $ci + 1 );
		$ch_cards[] = mash_cs_container( array(
			'css_classes' => 'mash-cs-challenge-card',
			'_is_inner'   => true,
		), array(
			mash_cs_widget( 'html', array( 'html' => '<div class="mash-cs-num">CHALLENGE ' . $num . '</div>' ) ),
			mash_cs_heading( $ch[0], 'h3', '#0C0C0C', 19, '600' ),
			mash_cs_text( '<p>' . esc_html( $ch[1] ) . '</p>', '#4B5563', 15 ),
		) );
	}

	// Solutions list
	$sol_cards = array();
	foreach ( $cs['solutions'] as $sol ) {
		$ul = '<ul>';
		foreach ( $sol['items'] as $li ) {
			$ul .= '<li>' . $li . '</li>';
		}
		$ul .= '</ul>';
		$sol_cards[] = mash_cs_container( array(
			'css_classes' => 'mash-cs-solution-card',
			'_is_inner'   => true,
		), array(
			mash_cs_heading( $sol['title'], 'h3', '#0C0C0C', 19, '600' ),
			mash_cs_widget( 'html', array( 'html' => $ul ) ),
		) );
	}

	// Results grid
	$res_cards = array();
	foreach ( $cs['results'] as $res ) {
		$ul = '<ul>';
		foreach ( $res[1] as $li ) {
			$ul .= '<li>' . esc_html( $li ) . '</li>';
		}
		$ul .= '</ul>';
		$res_cards[] = mash_cs_container( array(
			'css_classes' => 'mash-cs-result-card',
			'_is_inner'   => true,
		), array(
			mash_cs_heading( $res[0], 'h3', '#FFFFFF', 18, '600' ),
			mash_cs_widget( 'html', array( 'html' => $ul ) ),
		) );
	}

	// More Case Studies (other 3)
	$more_html = '<div class="mash-cs-grid-3">';
	foreach ( $case_studies as $other ) {
		if ( $other['slug'] === $cs['slug'] ) { continue; }
		$other_url = home_url( '/case-studies/' . $other['slug'] . '/' );
		$more_html .= '<div class="mash-cs-more-card">';
		$more_html .= '<span class="mash-cs-badge">' . esc_html( $other['category'] ) . '</span>';
		$more_html .= '<h3 style="font-family:Poppins,sans-serif;font-size:17px;font-weight:600;color:#0C0C0C;margin:4px 0;line-height:1.35;">' . esc_html( $other['title'] ) . '</h3>';
		$more_html .= '<a class="mash-cs-more-link" href="' . esc_url( $other_url ) . '">View Case Study &rarr;</a>';
		$more_html .= '</div>';
	}
	$more_html .= '</div>';

	$hero_items = array(
		mash_cs_widget( 'html', array( 'html' => mash_cs_shared_css() ) ),
		mash_cs_widget( 'html', array(
			'html' => '<nav class="mash-cs-breadcrumb" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/case-studies/' ) ) . '">Case Studies</a> / ' . esc_html( $cs['short'] ) . '</nav>',
		) ),
		mash_cs_widget( 'html', array(
			'html' => '<span class="mash-cs-badge mash-cs-badge--dark">' . esc_html( $cs['category'] ) . '</span>',
		) ),
	);
	if ( $cs['slug'] === 'msg91-strategic-market-entry' && $msg91_logo_url ) {
		$hero_items[] = mash_cs_widget( 'html', array(
			'html' => '<div style="display:inline-flex;align-items:center;background:#FFFFFF;padding:8px 14px;width:fit-content;"><img src="' . esc_url( $msg91_logo_url ) . '" alt="MSG91 logo" style="height:28px;width:auto;display:block;"></div>',
		) );
	}
	$hero_items[] = mash_cs_heading( $cs['title'], 'h1', '#FFFFFF', 40, '700', array(
		'typography_font_size_tablet' => array( 'unit' => 'px', 'size' => 32, 'sizes' => array() ),
		'typography_font_size_mobile' => array( 'unit' => 'px', 'size' => 26, 'sizes' => array() ),
		'typography_line_height'      => array( 'unit' => 'em', 'size' => 1.24, 'sizes' => array() ),
	) );
	$hero_items[] = mash_cs_text( '<p>' . esc_html( $cs['overview'] ) . '</p>', '#D1D5DB', 17, array(
		'_element_width'        => 'initial',
		'_element_custom_width' => array( 'unit' => 'px', 'size' => 860, 'sizes' => array() ),
	) );

	$hero_bg = isset( $hero_bg_map[ $cs['slug'] ] ) ? $hero_bg_map[ $cs['slug'] ] : array();
	if ( ! empty( $hero_bg['url'] ) ) {
		$hero_items[] = mash_cs_widget( 'html', array(
			'html' => '<style>.mash-cs-detail-hero{background-image:linear-gradient(95deg,rgba(12,12,12,0.88) 12%,rgba(12,12,12,0.42) 100%),url("' . esc_url( $hero_bg['url'] ) . '") !important;background-size:cover !important;background-position:center center !important;background-repeat:no-repeat !important;position:relative !important;}.mash-cs-detail-hero > .elementor-background-overlay{display:none !important;}</style>',
		) );
	}
	$detail_elements = array(
		// 1. Hero
		mash_cs_band( '#0C0C0C', $hero_items, 92, 'mash-cs-detail-hero', $hero_bg ),
		// 2. Key Impact / KPI Strip
		mash_cs_band( '#0A0A0D', array(
			mash_cs_eyebrow( 'Key Impact', true ),
			mash_cs_widget( 'html', array( 'html' => $kpi_html ) ),
		), 44 ),
		// 3. Challenges
		mash_cs_band( '#FFFFFF', array(
			mash_cs_eyebrow( 'The Challenge', false ),
			mash_cs_heading( 'Challenges', 'h2', '#0C0C0C', 34, '700' ),
			mash_cs_container( array(
				'content_width' => 'full',
				'css_classes'   => 'mash-cs-grid-2',
				'padding'       => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
				'_is_inner'     => true,
			), $ch_cards ),
		), 72 ),
		// 4. Solutions Implemented
		mash_cs_band( '#F8F9FB', array(
			mash_cs_eyebrow( 'Our Approach', false ),
			mash_cs_heading( 'Solutions Implemented', 'h2', '#0C0C0C', 34, '700' ),
			mash_cs_container( array(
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
			mash_cs_container( array(
				'content_width' => 'full',
				'css_classes'   => 'mash-cs-grid-3',
				'padding'       => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
				'_is_inner'     => true,
			), $res_cards ),
			mash_cs_widget( 'html', array(
				'html' => '<div class="mash-cs-takeaway">' . esc_html( $cs['takeaway'] ) . '</div>',
			) ),
		), 72 ),
		// 6. More Case Studies + Back link
		mash_cs_band( '#FFFFFF', array(
			mash_cs_eyebrow( 'Keep Exploring', false ),
			mash_cs_heading( 'More Case Studies', 'h2', '#0C0C0C', 32, '700' ),
			mash_cs_widget( 'html', array( 'html' => $more_html ) ),
			mash_cs_widget( 'html', array(
				'html' => '<div style="margin-top:8px;"><a class="mash-cs-back-link" href="' . esc_url( home_url( '/case-studies/' ) ) . '">&larr; Back to All Case Studies</a></div>',
			) ),
		), 68 ),
		// 7. Standard CTA
		mash_cs_cta_band(),
	);

	$page_url = home_url( '/case-studies/' . $cs['slug'] . '/' );
	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'WebPage',
				'@id'         => $page_url . '#webpage',
				'url'         => $page_url,
				'name'        => $cs['title'],
				'description' => $cs['seo_desc'],
			),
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
// 3. UPDATE MAIN MENU (MENU 3) — add Case Studies after Industries
// =========================================================================
$menu_id = 3;
$items = wp_get_nav_menu_items( $menu_id );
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

// =========================================================================
// 4. UPDATE FOOTER (ID 25) — add Case Studies alongside Privacy Policy
// =========================================================================
$footer_raw = get_post_meta( 25, '_elementor_data', true );
if ( $footer_raw && stripos( $footer_raw, 'Case Studies' ) === false ) {
	$footer_data = json_decode( $footer_raw, true );
	$added_footer = false;
	$walk_footer = function( &$nodes ) use ( &$walk_footer, &$added_footer ) {
		foreach ( $nodes as &$n ) {
			if ( ! $added_footer && isset( $n['widgetType'] ) && $n['widgetType'] === 'icon-list' && isset( $n['settings']['icon_list'] ) && is_array( $n['settings']['icon_list'] ) ) {
				$has_privacy = false;
				foreach ( $n['settings']['icon_list'] as $li ) {
					if ( isset( $li['text'] ) && stripos( $li['text'], 'Privacy Policy' ) !== false ) {
						$has_privacy = true;
						break;
					}
				}
				if ( $has_privacy ) {
					array_unshift( $n['settings']['icon_list'], array(
						'_id'           => mash_cs_id( 'fli' ),
						'text'          => 'Case Studies',
						'selected_icon' => array( 'value' => '', 'library' => '' ),
						'link'          => array( 'url' => '/case-studies/', 'is_external' => '', 'nofollow' => '', 'custom_attributes' => '' ),
					) );
					$added_footer = true;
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
	} else {
		echo "FOOTER_UPDATED=NO_MATCH\n";
	}
} else {
	echo "FOOTER_ALREADY_HAS_CASE_STUDIES\n";
}

// =========================================================================
// 5. CLEAR CACHES & FLUSH REWRITE RULES
// =========================================================================
flush_rewrite_rules();
if ( class_exists( '\\Elementor\\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
	echo "ELEMENTOR_CACHE_CLEARED\n";
}
echo "BUILD_COMPLETE\n";
