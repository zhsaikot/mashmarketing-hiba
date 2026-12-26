<?php
/**
 * Replaces the 1st team card (Jhon Carter, container id e142b8f)
 * on About Us (ID: 10) with Hibah Alqasem (Founder & CEO).
 * Leaves all other 4 cards and animations completely untouched.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( "Run via: wp eval-file update_hibah_team_card.php\n" );
}

$pid = 10;

// Lookup newly imported Hibah Alqasem attachment (matches base name even with -1 suffix)
$att = get_posts( array(
	'post_type'      => 'attachment',
	'posts_per_page' => 1,
	'post_status'    => 'inherit',
	'orderby'        => 'ID',
	'order'          => 'DESC',
	'meta_key'       => '_wp_attached_file',
	'meta_value'     => 'hibah-alqasem',
	'meta_compare'   => 'LIKE',
) );

if ( empty( $att ) ) {
	fwrite( STDERR, "ERROR: hibah-alqasem attachment not found in Media Library.\n" );
	exit( 1 );
}

$photo_id  = (int) $att[0]->ID;
$photo_url = wp_get_attachment_url( $photo_id );
$photo_alt = 'Hibah Alqasem – Founder & CEO of Mash Marketers';
update_post_meta( $photo_id, '_wp_attachment_image_alt', $photo_alt );
echo "HIBAH_PHOTO_ID=$photo_id URL=$photo_url\n";

$card_bio = 'With over two decades of international experience, Hibah Alqasem is a seasoned marketing strategist, business growth leader, and the Founder and CEO of Mash Marketers. Her career spans the United States, Europe, and the Middle East, helping brands turn ambitious visions into measurable results.';

$full_bio_paragraphs = array(
	'With over two decades of international experience, Hibah Alqasem is a seasoned marketing strategist, business growth leader, and the Founder and CEO of Mash Marketers. Her career spans the United States, Europe, and the Middle East, where she has helped businesses strengthen their market presence, accelerate growth, and turn ambitious visions into measurable results. Combining strategic foresight with a deep understanding of consumer behavior, digital innovation, and emerging technologies, Hibah brings a distinctive perspective to building brands that connect, compete, and thrive.',
	'Throughout her career, Hibah has held senior leadership positions and spearheaded marketing initiatives across diverse industries, including technology, telecommunications, SaaS, retail, FMCG, real estate, and AI. Her professional journey includes working with globally recognized organizations such as Coca-Cola, Unilever, Majid Al Futtaim, and Radisys, alongside managing strategic accounts and campaigns for prominent brands including Nestlé Nutrition and Emaar. From directing multimillion-dollar marketing budgets to leading international campaigns, partnerships, and brand transformations, she has consistently demonstrated an ability to bridge creative thinking with commercial performance.',
	'A strong advocate for innovation and data-driven decision-making, Hibah specializes in integrating brand strategy, digital marketing, customer acquisition, and emerging AI technologies into comprehensive growth solutions. Her expertise extends beyond traditional marketing to include business development, strategic partnerships, marketing automation, and go-to-market execution. Having successfully led cross-functional teams and complex initiatives across international markets, she understands that sustainable success requires more than visibility. It demands meaningful customer connections, operational excellence, and strategies built to deliver lasting value.',
	'As the driving force behind Mash Marketers, Hibah brings together her global expertise, entrepreneurial mindset, and passion for transforming how businesses approach marketing. Her leadership philosophy is rooted in the belief that exceptional marketing is not simply about reaching audiences, but about understanding business challenges, uncovering opportunities, and creating a genuine competitive advantage. Through Mash Marketers, she is committed to helping businesses navigate an increasingly dynamic digital landscape with bold ideas, intelligent strategies, and a relentless focus on results.',
);
$full_bio_html = '';
foreach ( $full_bio_paragraphs as $para ) {
	$full_bio_html .= '<p>' . $para . '</p>';
}

$raw  = get_post_meta( $pid, '_elementor_data', true );
$data = json_decode( $raw, true );
if ( ! is_array( $data ) ) {
	fwrite( STDERR, "ERROR: Invalid _elementor_data JSON on post 10.\n" );
	exit( 1 );
}

$updated = array(
	'img'   => 0,
	'name'  => 0,
	'role'  => 0,
	'bio'   => 0,
	'modal' => 0,
);

$walk = function( &$nodes ) use ( &$walk, &$updated, $photo_id, $photo_url, $photo_alt, $card_bio, $full_bio_html, $full_bio_paragraphs ) {
	foreach ( $nodes as &$n ) {
		$nid = isset( $n['id'] ) ? $n['id'] : '';
		$wt  = isset( $n['widgetType'] ) ? $n['widgetType'] : '';

		// Card #1 Image (0053324)
		if ( $nid === '0053324' && $wt === 'image' ) {
			$n['settings']['image'] = array(
				'url'    => $photo_url,
				'id'     => $photo_id,
				'size'   => '',
				'alt'    => $photo_alt,
				'source' => 'library',
			);
			$n['settings']['object-fit']      = 'cover';
			$n['settings']['object-position'] = 'center top';
			$updated['img']++;
		}

		// Card #1 Name (fec7b94)
		if ( $nid === 'fec7b94' && $wt === 'heading' ) {
			$n['settings']['title'] = 'Hibah Alqasem';
			$updated['name']++;
		}

		// Card #1 Role (0c71530)
		if ( $nid === '0c71530' && $wt === 'heading' ) {
			$n['settings']['title'] = 'Founder & CEO';
			$updated['role']++;
		}

		// Card #1 Full Bio (76ccc0b) — CSS clamps card preview to 4 lines, dynamic modal displays all 4 paragraphs!
		if ( $nid === '76ccc0b' && $wt === 'text-editor' ) {
			$n['settings']['editor'] = $full_bio_html;
			$updated['bio']++;
		}

		// Modal HTML widget (contains #mash-team-modal & JS team data array)
		if ( $wt === 'html' && isset( $n['settings']['html'] ) && strpos( $n['settings']['html'], 'mash-team-modal' ) !== false ) {
			$html = $n['settings']['html'];
			// Replace Jhon Carter entry inside JS object/array if present
			if ( stripos( $html, 'Jhon Carter' ) !== false ) {
				// Replace full bio paragraph(s) or JS entry matching Jhon Carter
				$bio_escaped = wp_json_encode( $full_bio_html );
				$bio_inner   = substr( $bio_escaped, 1, -1 );
				// Replace role for Jhon Carter if structured as { name: "Jhon Carter", role: "...", bio: "..." }
				$html = preg_replace(
					'/(["\']?name["\']?\s*:\s*["\'])Jhon Carter(["\'])/i',
					'${1}Hibah Alqasem${2}',
					$html
				);
				$html = preg_replace(
					'/(["\']?role["\']?\s*:\s*["\'])CEO\s*(?:&amp;|&)\s*Founder(["\'])/i',
					'${1}Founder & Chief Executive Officer | Mash Marketers${2}',
					$html,
					1
				);
				// Also replace any HTML bio array entry if keyed by Jhon Carter or index 0
				$html = preg_replace_callback(
					'/("Hibah Alqasem".{0,500}?"bio"\s*:\s*)(\[[^\]]*\]|"[^"\\\\]*(?:\\\\.[^"\\\\]*)*")/s',
					function( $m ) use ( $full_bio_paragraphs, $bio_escaped ) {
						if ( $m[2][0] === '[' ) {
							return $m[1] . wp_json_encode( $full_bio_paragraphs );
						}
						return $m[1] . $bio_escaped;
					},
					$html,
					1
				);
				// Also update image URL inside JS entry for Jhon/Hibah if pointing to Italo Melo
				$html = str_replace(
					'Pexels-Photo-by-Italo-Melo.png',
					basename( wp_parse_url( $photo_url, PHP_URL_PATH ) ),
					$html
				);
				// Update alt/fallback text mentioning Jhon Carter
				$html = str_ireplace( 'Jhon Carter', 'Hibah Alqasem', $html );
				$n['settings']['html'] = $html;
				$updated['modal']++;
			} else {
				// Modal may read dynamically from the DOM card + data attribute!
				echo "MODAL_WIDGET_NO_STATIC_JHON (likely reads dynamically or uses data attr)\n";
			}
		}

		// Also check if Card #1 button or container carries a data attribute / custom attribute with bio
		if ( isset( $n['settings']['_attributes'] ) && stripos( $n['settings']['_attributes'], 'Jhon Carter' ) !== false ) {
			$n['settings']['_attributes'] = str_ireplace( 'Jhon Carter', 'Hibah Alqasem', $n['settings']['_attributes'] );
		}

		if ( isset( $n['elements'] ) && is_array( $n['elements'] ) ) {
			$walk( $n['elements'] );
		}
	}
};

$walk( $data );

// Check if Jhon Carter exists anywhere inside encoded JSON as data-bio or key inside modal JS
$new_raw = wp_json_encode( $data );
if ( stripos( $new_raw, 'Jhon Carter' ) !== false ) {
	echo "WARN: Jhon Carter still appears somewhere in _elementor_data. Inspecting snippet:\n";
	if ( preg_match( '/.{0,120}Jhon Carter.{0,120}/i', $new_raw, $mm ) ) {
		echo $mm[0] . "\n";
	}
}

update_post_meta( $pid, '_elementor_data', wp_slash( $new_raw ) );
delete_post_meta( $pid, '_elementor_element_cache' );
delete_post_meta( $pid, '_elementor_css' );
if ( class_exists( '\\Elementor\\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo 'UPDATED=' . wp_json_encode( $updated ) . "\n";
echo 'REMAINING_JHON=' . substr_count( strtolower( $new_raw ), 'jhon carter' ) . "\n";
echo 'HAS_HIBAH=' . ( strpos( $new_raw, 'Hibah Alqasem' ) !== false ? 'YES' : 'NO' ) . "\n";
echo "HIBAH_UPDATE_DONE\n";
