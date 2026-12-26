<?php
/**
 * Adds Mostafa Amin (Head of Media & Creative Direction) and Omar Karim (Content Creator)
 * right AFTER Abdelaziz Saleh inside the Team grid on About Us (ID: 10).
 * Clones Abdelaziz Saleh's exact native Elementor card container for 100% visual parity.
 * Idempotent: skips if Mostafa Amin / Omar Karim already exist.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( "Run via: wp eval-file add_mostafa_omar_team.php\n" );
}

$pid = 10;

function mash_team_get_attachment( $base_name, $alt ) {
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
	if ( empty( $att ) ) {
		fwrite( STDERR, "ERROR: attachment matching '$base_name' not found.\n" );
		exit( 1 );
	}
	$id  = (int) $att[0]->ID;
	$url = wp_get_attachment_url( $id );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return array( 'id' => $id, 'url' => $url, 'alt' => $alt );
}

function mash_team_reid( $node, $seed_prefix ) {
	static $seq = 1;
	$node['id'] = substr( md5( $seed_prefix . '_' . ( $seq++ ) . '_mash_tm' ), 0, 7 );
	if ( isset( $node['elements'] ) && is_array( $node['elements'] ) ) {
		foreach ( $node['elements'] as $i => $child ) {
			$node['elements'][ $i ] = mash_team_reid( $child, $seed_prefix );
		}
	}
	return $node;
}

function mash_team_populate_card( $card, $name, $role, $bio_html, $img_arr ) {
	$walk = function( &$node ) use ( &$walk, $name, $role, $bio_html, $img_arr ) {
		$wt = isset( $node['widgetType'] ) ? $node['widgetType'] : '';
		if ( $wt === 'image' ) {
			$node['settings']['image'] = array(
				'url'    => $img_arr['url'],
				'id'     => $img_arr['id'],
				'size'   => '',
				'alt'    => $img_arr['alt'],
				'source' => 'library',
			);
			$node['settings']['object-fit']      = 'cover';
			$node['settings']['object-position'] = 'center top';
		} elseif ( $wt === 'heading' ) {
			$tag = isset( $node['settings']['header_size'] ) ? $node['settings']['header_size'] : '';
			if ( $tag === 'h3' ) {
				$node['settings']['title'] = $name;
			} elseif ( $tag === 'h4' ) {
				$node['settings']['title'] = $role;
			}
		} elseif ( $wt === 'text-editor' ) {
			$node['settings']['editor'] = $bio_html;
		}
		if ( isset( $node['elements'] ) && is_array( $node['elements'] ) ) {
			foreach ( $node['elements'] as &$ch ) {
				$walk( $ch );
			}
		}
	};
	$walk( $card );
	return $card;
}

$mostafa_img = mash_team_get_attachment( 'mostafa-amin', 'Mostafa Amin – Head of Media and Creative Direction at Mash Marketers' );
$omar_img    = mash_team_get_attachment( 'omar-karim', 'Omar Karim – Content Creator at Mash Marketers' );

echo 'MOSTAFA_IMG_ID=' . $mostafa_img['id'] . ' URL=' . $mostafa_img['url'] . "\n";
echo 'OMAR_IMG_ID=' . $omar_img['id'] . ' URL=' . $omar_img['url'] . "\n";

$mostafa_bio = '<p>Mostafa Amin is a seasoned video editor, content manager, and the founder and CEO of Micano Media, a film studio based in Alexandria, Egypt. With 12 years of experience in post-production, he specializes in podcast editing, short-form social media reels, visual design, and AI-assisted production workflows.</p>'
	. '<p>Holding a filmmaking diploma from the French University of Egypt and a Business Administration degree in Marketing from AAST University, Mostafa blends narrative instinct with strategic digital reach. His editing work spans over 40 IMDb credits, one award, and more than 21 official selections at international film festivals. Fluent in Arabic, English, and French, he partners with international creators, podcasters, and brands to turn raw footage into polished, engaging stories.</p>';

$omar_bio = '<p>Omar Karim is a content creator at Mash Marketers. He is a creative marketing graduate with strong copywriting skills and a solid background in research methods, and he works from accurate data rather than assumptions. His experience combines marketing and operations analysis with four years of customer service.</p>'
	. '<p>His campaign work has run across international brands. At Top Business Outsourcing he worked in the Oracle CRM, keeping customer records accurate and resolving technical broadband issues for Vodafone UK. He also worked on a campaign that simplified how customers redeemed Disney+ subscriptions, Galaxy Buds 2 Pro and Samsung Tab S6 Lite devices, using email and text marketing to make the process easier to follow.</p>'
	. '<p>He is a strong believer in technology and financial independence, and he brings a growing entrepreneurial streak to his work alongside a close interest in consumer psychology and behaviour.</p>'
	. '<p>He studied literary studies at Collège Saint-Marc, then took a BBA in Marketing and International Business at the Arab Academy for Science, Technology and Maritime Transport, graduating in 2016. He is now working towards an MBA in Business Administration.</p>'
	. '<p><strong>Education</strong></p><ul><li>MBA, Business Administration — in progress</li><li>BBA, Marketing and International Business — Arab Academy for Science, Technology and Maritime Transport, 2016</li><li>Literary studies — Collège Saint-Marc, 2012</li></ul>'
	. '<p><strong>Certificates and languages</strong></p><ul><li>FDTC — Fundamentals of Data Transformation (Office suite)</li><li>English — C1 conversation (Amideast); TOEFL, internet-based test</li><li>French as a foreign language (FLE)</li></ul>';

$raw  = get_post_meta( $pid, '_elementor_data', true );
$data = json_decode( $raw, true );
if ( ! is_array( $data ) ) {
	fwrite( STDERR, "ERROR: Invalid _elementor_data JSON on post 10.\n" );
	exit( 1 );
}

$already_mostafa = ( stripos( $raw, 'Mostafa Amin' ) !== false );
$already_omar    = ( stripos( $raw, 'Omar Karim' ) !== false );
$inserted        = false;

$find_and_insert = function( &$nodes ) use ( &$find_and_insert, &$inserted, $already_mostafa, $already_omar, $mostafa_img, $omar_img, $mostafa_bio, $omar_bio ) {
	foreach ( $nodes as &$n ) {
		if ( $inserted ) { return; }
		if ( isset( $n['elements'] ) && is_array( $n['elements'] ) ) {
			// Check if this container directly holds the team cards (children include Hibah Alqasem and Abdelaziz Saleh)
			$abdel_idx = -1;
			foreach ( $n['elements'] as $idx => $child ) {
				$cs = wp_json_encode( $child );
				if ( isset( $child['elType'] ) && $child['elType'] === 'container' && strpos( $cs, 'Abdelaziz Saleh' ) !== false && substr_count( $cs, 'Read More' ) === 1 ) {
					$abdel_idx = $idx;
					break;
				}
			}
			if ( $abdel_idx >= 0 ) {
				$template_card = $n['elements'][ $abdel_idx ];
				$to_insert     = array();
				if ( ! $already_mostafa ) {
					$c1 = mash_team_reid( $template_card, 'mostafa' );
					$c1 = mash_team_populate_card( $c1, 'Mostafa Amin', 'Head of Media & Creative Direction', $mostafa_bio, $mostafa_img );
					$to_insert[] = $c1;
				}
				if ( ! $already_omar ) {
					$c2 = mash_team_reid( $template_card, 'omar' );
					$c2 = mash_team_populate_card( $c2, 'Omar Karim', 'Content Creator', $omar_bio, $omar_img );
					$to_insert[] = $c2;
				}
				if ( ! empty( $to_insert ) ) {
					array_splice( $n['elements'], $abdel_idx + 1, 0, $to_insert );
				}
				$inserted = true;
				echo "TEAM_CARD_ORDER:\n";
				foreach ( $n['elements'] as $k => $el ) {
					$es = wp_json_encode( $el );
					if ( preg_match( '/"header_size":"h3".{0,80}?"title":"([^"]+)"/', $es, $m ) ) {
						echo '  ' . ( $k + 1 ) . '. ' . $m[1] . "\n";
					}
				}
				return;
			}
			$find_and_insert( $n['elements'] );
		}
	}
};

$find_and_insert( $data );

if ( ! $inserted ) {
	fwrite( STDERR, "ERROR: Could not locate Abdelaziz Saleh card inside Team grid container.\n" );
	exit( 1 );
}

$new_raw = wp_json_encode( $data );
update_post_meta( $pid, '_elementor_data', wp_slash( $new_raw ) );
delete_post_meta( $pid, '_elementor_element_cache' );
delete_post_meta( $pid, '_elementor_css' );
if ( class_exists( '\\Elementor\\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo 'HAS_MOSTAFA=' . ( strpos( $new_raw, 'Mostafa Amin' ) !== false ? 'YES' : 'NO' ) . "\n";
echo 'HAS_OMAR=' . ( strpos( $new_raw, 'Omar Karim' ) !== false ? 'YES' : 'NO' ) . "\n";
echo "TEAM_ADD_DONE\n";
