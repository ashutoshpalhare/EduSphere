<?php
/**
 * Homepage Content admin page.
 *
 * Every homepage section that isn't a Custom Post Type (Facilities,
 * Testimonials, Gallery and FAQ have their own CPTs — see inc/cpt.php)
 * is editable here: Hero, Introduction, Stats, Why Trimurti, Academic
 * Journey, Military Training, Sports, Founder and Admissions CTA, plus
 * the eyebrow/title/description copy for every section heading.
 *
 * All default values below are copied verbatim from the original
 * project's `homepageData.ts` / `siteConfig.ts`, so the homepage looks
 * identical immediately after installing the theme. Nothing here is
 * invented content — it is only made editable.
 *
 * @package Trimurti
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TRIMURTI_HOME_OPTION', 'trimurti_home_content' );

/**
 * Default content, mirroring the original React project exactly.
 */
function trimurti_home_defaults() {
	return array(
		'hero' => array(
			'eyebrow'          => 'Trimurti Pawan Pratishthan',
			'title'            => 'Where Education Builds Character, Discipline & Leadership',
			'description'      => 'A residential institution empowering students through academic excellence, military-style discipline, and holistic development — preparing every child for a life of purpose, integrity, and leadership.',
			'primary_label'    => 'Explore Admissions',
			'primary_url'      => '#admissions',
			'secondary_label'  => 'Discover Trimurti',
			'secondary_url'    => '#about',
			'image'            => 0,
			'image_default'    => 'https://images.pexels.com/photos/899438/pexels-photo-899438.jpeg?auto=compress&cs=tinysrgb&w=1920',
			'image_alt'        => 'Young NCC cadets standing at attention during an outdoor parade ceremony',
		),
		'intro' => array(
			'eyebrow'      => 'Education with Purpose',
			'heading'      => 'More Than Education. A Foundation for Life.',
			'paragraph_1'  => 'Trimurti Pawan Pratishthan is an educational institution that goes beyond textbooks. We combine academic rigour with military-style discipline, physical fitness, and character-building to shape well-rounded individuals prepared for life\u2019s challenges.',
			'paragraph_2'  => 'Our residential campus provides a structured, safe, and nurturing environment where students develop intellectual curiosity, leadership qualities, and a strong moral compass.',
			'cta_label'    => 'About Trimurti',
			'cta_url'      => '#about',
			'image'        => 0,
			'image_default'=> 'https://images.pexels.com/photos/3231359/pexels-photo-3231359.jpeg?auto=compress&cs=tinysrgb&w=1200',
			'image_alt'    => 'Indian school students in uniform attentively listening in a classroom',
			'highlights'   => array(
				array( 'value' => '01', 'label' => 'Academic Development' ),
				array( 'value' => '02', 'label' => 'Military Discipline' ),
				array( 'value' => '03', 'label' => 'Physical Fitness' ),
				array( 'value' => '04', 'label' => 'Leadership & Character' ),
			),
		),
		'stats' => array(
			array( 'number' => 14, 'suffix' => '', 'label' => 'Schools' ),
			array( 'number' => 11, 'suffix' => '', 'label' => 'Colleges' ),
			array( 'number' => 23, 'suffix' => '+', 'label' => 'Years of Educational Journey' ),
		),
		'features' => array(
			array( 'number' => '01', 'title' => 'Academic Excellence', 'icon' => 'BookOpen', 'description' => 'A rigorous academic programme aligned with board standards, preparing students for competitive exams and future careers.' ),
			array( 'number' => '02', 'title' => 'Military Discipline', 'icon' => 'Shield', 'description' => 'Structured military-style training that instils discipline, punctuality, integrity, and respect from an early age.' ),
			array( 'number' => '03', 'title' => 'Leadership & Character', 'icon' => 'Compass', 'description' => 'Programmes designed to develop leadership qualities, moral values, and the confidence to take initiative.' ),
			array( 'number' => '04', 'title' => 'Sports & Holistic Development', 'icon' => 'Trophy', 'description' => 'Comprehensive sports and physical education that builds teamwork, resilience, and a healthy competitive spirit.' ),
		),
		'academic' => array(
			'stages' => array(
				array( 'level' => 'Pre-Primary', 'grades' => 'KG1\u2013KG2', 'description' => 'Foundation years focused on play-based learning, curiosity, and social development.' ),
				array( 'level' => 'Primary', 'grades' => 'Classes 1\u20134', 'description' => 'Core literacy, numeracy, and values education in a nurturing environment.' ),
				array( 'level' => 'Secondary', 'grades' => 'Classes 5\u201310', 'description' => 'Advanced academics combined with the introduction of military training and leadership development.' ),
				array( 'level' => 'Junior College', 'grades' => 'Classes 11\u201312', 'description' => 'Specialised streams with intensive preparation for competitive examinations and higher education.' ),
			),
			'exams' => array(
				array( 'name' => 'NDA', 'description' => 'National Defence Academy' ),
				array( 'name' => 'JEE', 'description' => 'Joint Entrance Examination' ),
				array( 'name' => 'NEET', 'description' => 'National Eligibility cum Entrance Test' ),
				array( 'name' => 'NATA', 'description' => 'National Aptitude Test in Architecture' ),
			),
			'panel_heading' => "Preparing students for India's toughest exams",
		),
		'military' => array(
			'description' => 'Military training at Trimurti is not about recruitment — it is about character. Through structured physical training, drills, and leadership exercises, students develop the discipline, integrity, and resilience that define a true leader.',
			'badge_text'  => 'Military training is introduced from <strong>Class 5</strong> onward as part of our holistic development programme.',
			'badge_short' => '5+',
			'cta_label'   => 'Explore Military Training',
			'cta_url'     => '#military-training',
			'image'       => 0,
			'image_default' => 'https://images.pexels.com/photos/899438/pexels-photo-899438.jpeg?auto=compress&cs=tinysrgb&w=1920',
			'image_alt'   => 'Young NCC cadets standing at attention during an outdoor parade ceremony',
			'values' => array(
				array( 'title' => 'Discipline', 'description' => 'Self-control, punctuality, and respect for structure in daily life.' ),
				array( 'title' => 'Integrity', 'description' => 'Honesty and moral courage in thought, word, and action.' ),
				array( 'title' => 'Leadership', 'description' => 'Initiative, responsibility, and the ability to guide others.' ),
				array( 'title' => 'Valour', 'description' => 'Courage to face challenges with determination and composure.' ),
				array( 'title' => 'Teamwork', 'description' => 'Collaboration, mutual support, and shared purpose.' ),
				array( 'title' => 'Physical Fitness', 'description' => 'Strength, endurance, and a healthy body supporting a sharp mind.' ),
			),
		),
		'sports' => array(
			'description' => 'Sports at Trimurti are not extracurricular — they are essential. Through athletics and team sports, students build confidence, teamwork, and physical resilience.',
			'cta_label'   => 'Explore Sports',
			'cta_url'     => '#sports',
			'image'       => 0,
			'image_default' => 'https://images.pexels.com/photos/16276592/pexels-photo-16276592.jpeg?auto=compress&cs=tinysrgb&w=1200',
			'image_alt'   => 'Aerial view of school sports area with students on a court and running track',
			'items' => array(
				array( 'title' => 'Athletics', 'description' => 'Track and field events building speed, stamina, and determination.' ),
				array( 'title' => 'Cricket', 'description' => 'Team sport fostering strategy, coordination, and sportsmanship.' ),
				array( 'title' => 'Basketball', 'description' => 'Fast-paced game developing agility, teamwork, and quick decision-making.' ),
				array( 'title' => 'Football', 'description' => 'Endurance, collaboration, and competitive spirit on the field.' ),
			),
		),
		'founder' => array(
			'name'      => 'Shri. Sahebrao Ghadge Patil',
			'role'      => 'Founder',
			'heading'   => 'An Educational Vision Rooted in Service',
			'message'   => 'Our vision has always been to build an institution where education goes beyond the classroom — where discipline, character, and leadership are cultivated alongside academics. We believe every child deserves a foundation that prepares them not just for exams, but for life.',
			'cta_label' => 'Read Our Story',
			'cta_url'   => '#about',
			'image'     => 0,
			'image_default' => 'https://images.pexels.com/photos/37605831/pexels-photo-37605831.jpeg?auto=compress&cs=tinysrgb&w=800',
			'image_alt' => 'Portrait of the founder of Trimurti Pawan Pratishthan',
		),
		'admissions' => array(
			'heading'         => 'Give Your Child a Stronger Foundation for Tomorrow',
			'description'     => 'Join an institution where education, discipline, character, leadership, and future readiness come together. Enquire today to begin the admissions journey.',
			'primary_label'   => 'Enquire for Admissions',
			'primary_url'     => '#contact',
			'secondary_label' => 'Contact Us',
			'secondary_url'   => '#contact',
			'image'           => 0,
			'image_default'   => 'https://images.pexels.com/photos/38955420/pexels-photo-38955420.jpeg?auto=compress&cs=tinysrgb&w=1920',
			'image_alt'       => 'Students in uniform sitting outdoors, attentively listening to a speaker',
		),
		'sections' => array(
			'why'        => array( 'eyebrow' => 'Why Trimurti', 'title' => 'Why Families Choose Trimurti', 'description' => "Four pillars that set our institution apart and give parents confidence in their child's future." ),
			'academic'   => array( 'eyebrow' => 'Academic Journey', 'title' => 'A Journey From Foundation to Future', 'description' => 'A structured academic pathway that grows with your child, from early years to competitive exam readiness.' ),
			'military'   => array( 'eyebrow' => 'Military Training', 'title' => 'Discipline That Shapes Leaders', 'description' => '' ),
			'facilities' => array( 'eyebrow' => 'Campus & Facilities', 'title' => 'An Environment Built for Learning', 'description' => 'Modern infrastructure and thoughtfully designed spaces that support every aspect of student development.' ),
			'sports'     => array( 'eyebrow' => 'Sports & Student Life', 'title' => 'Strength Beyond the Classroom', 'description' => '' ),
			'testimonials' => array( 'eyebrow' => 'Testimonials', 'title' => 'Voices of the Trimurti Family', 'description' => '' ),
			'gallery'    => array( 'eyebrow' => 'Gallery', 'title' => 'Moments That Define Us', 'description' => 'A glimpse into life at Trimurti — from training grounds to classrooms, sports fields to campus events.' ),
			'blog'       => array( 'eyebrow' => 'Blog & Insights', 'title' => 'Stories From the Trimurti Community', 'description' => 'Perspectives on education, discipline, student life, and the future of learning.' ),
			'faq'        => array( 'eyebrow' => 'FAQ', 'title' => 'Frequently Asked Questions', 'description' => 'Answers to common questions from parents considering Trimurti for their child.' ),
		),
	);
}

/**
 * Get a homepage content value by dot-path, e.g. trimurti_home('hero.title').
 * Falls back to the shipped defaults for any field the admin hasn't touched.
 */
function trimurti_home( $path, $fallback = '' ) {
	static $data = null;
	if ( null === $data ) {
		$saved = get_option( TRIMURTI_HOME_OPTION, array() );
		$data  = trimurti_array_replace_recursive( trimurti_home_defaults(), is_array( $saved ) ? $saved : array() );
	}
	$segments = explode( '.', $path );
	$value    = $data;
	foreach ( $segments as $segment ) {
		if ( is_array( $value ) && array_key_exists( $segment, $value ) ) {
			$value = $value[ $segment ];
		} else {
			return $fallback;
		}
	}
	return $value;
}

/**
 * array_replace_recursive() keeps numeric-indexed sub-arrays (repeaters)
 * intact even when only some fields were edited.
 */
function trimurti_array_replace_recursive( $defaults, $overrides ) {
	foreach ( $overrides as $key => $value ) {
		if ( is_array( $value ) && isset( $defaults[ $key ] ) && is_array( $defaults[ $key ] ) ) {
			$defaults[ $key ] = trimurti_array_replace_recursive( $defaults[ $key ], $value );
		} else {
			$defaults[ $key ] = $value;
		}
	}
	return $defaults;
}

/**
 * Resolve an image field (attachment ID with URL fallback) to a usable URL + alt.
 */
function trimurti_home_image( $section, $size = 'large' ) {
	$id      = (int) trimurti_home( $section . '.image' );
	$fallback = trimurti_home( $section . '.image_default' );
	$alt_fallback = trimurti_home( $section . '.image_alt' );

	if ( $id && wp_attachment_is_image( $id ) ) {
		$src = wp_get_attachment_image_src( $id, $size );
		$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
		return array(
			'id'  => $id,
			'url' => $src ? $src[0] : $fallback,
			'alt' => $alt ? $alt : $alt_fallback,
		);
	}

	return array( 'id' => 0, 'url' => $fallback, 'alt' => $alt_fallback );
}

/**
 * Admin menu page.
 */
function trimurti_add_home_options_page() {
	add_menu_page(
		__( 'Homepage Content', 'trimurti' ),
		__( 'Homepage Content', 'trimurti' ),
		'manage_options',
		'trimurti-home-content',
		'trimurti_render_home_options_page',
		'dashicons-admin-home',
		3
	);
}
add_action( 'admin_menu', 'trimurti_add_home_options_page' );

function trimurti_register_home_settings() {
	register_setting( 'trimurti_home_group', TRIMURTI_HOME_OPTION, array(
		'sanitize_callback' => 'trimurti_sanitize_home_content',
	) );
}
add_action( 'admin_init', 'trimurti_register_home_settings' );

/**
 * Recursive sanitizer. Uses the field-name suffix to pick the right
 * sanitisation function (url / rich-text / plain text / integer).
 */
function trimurti_sanitize_home_content( $input ) {
	if ( ! is_array( $input ) ) {
		return array();
	}
	return trimurti_sanitize_home_walk( $input );
}

function trimurti_sanitize_home_walk( $array ) {
	$clean = array();
	foreach ( $array as $key => $value ) {
		if ( is_array( $value ) ) {
			$clean[ $key ] = trimurti_sanitize_home_walk( $value );
			continue;
		}
		$key_l = is_string( $key ) ? strtolower( $key ) : '';
		if ( 'image' === $key_l ) {
			$clean[ $key ] = absint( $value );
		} elseif ( false !== strpos( $key_l, 'url' ) || false !== strpos( $key_l, 'image_default' ) ) {
			$clean[ $key ] = esc_url_raw( trim( $value ) );
		} elseif ( in_array( $key_l, array( 'description', 'message', 'badge_text', 'paragraph_1', 'paragraph_2' ), true ) ) {
			$clean[ $key ] = wp_kses_post( $value );
		} elseif ( 'number' === $key_l ) {
			$clean[ $key ] = is_numeric( $value ) ? $value + 0 : sanitize_text_field( $value );
		} else {
			$clean[ $key ] = sanitize_text_field( $value );
		}
	}
	return $clean;
}

/**
 * Enqueue the WP media uploader on our settings page only.
 */
function trimurti_home_options_assets( $hook ) {
	if ( 'toplevel_page_trimurti-home-content' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'trimurti-admin-media',
		TRIMURTI_URI . '/assets/js/admin-media.js',
		array( 'jquery' ),
		TRIMURTI_VERSION,
		true
	);
	wp_add_inline_style( 'wp-admin', '.trimurti-field{margin-bottom:14px;max-width:720px}.trimurti-field label{display:block;font-weight:600;margin-bottom:4px}.trimurti-field input[type=text],.trimurti-field input[type=url],.trimurti-field input[type=number],.trimurti-field textarea{width:100%}.trimurti-repeater-item{border:1px solid #dcdcde;background:#fff;padding:14px 16px;margin-bottom:12px;border-radius:4px}.trimurti-image-preview{max-width:180px;height:auto;display:block;margin-bottom:8px;border:1px solid #dcdcde;border-radius:4px}.trimurti-section-box{background:#fff;border:1px solid #dcdcde;padding:20px 24px;margin:20px 0;border-radius:4px}.trimurti-section-box h2{margin-top:0}' );
}
add_action( 'admin_enqueue_scripts', 'trimurti_home_options_assets' );

/* ==========================================================================
   Field-rendering helpers
   ========================================================================== */

function trimurti_field_text( $name, $label, $value, $type = 'text' ) {
	printf(
		'<div class="trimurti-field"><label for="%1$s">%2$s</label><input type="%3$s" id="%1$s" name="%1$s" value="%4$s" /></div>',
		esc_attr( $name ),
		esc_html( $label ),
		esc_attr( $type ),
		esc_attr( $value )
	);
}

function trimurti_field_textarea( $name, $label, $value, $rows = 4 ) {
	printf(
		'<div class="trimurti-field"><label for="%1$s">%2$s</label><textarea id="%1$s" name="%1$s" rows="%3$d">%4$s</textarea></div>',
		esc_attr( $name ),
		esc_html( $label ),
		absint( $rows ),
		esc_textarea( $value )
	);
}

function trimurti_field_select( $name, $label, $value, $options ) {
	echo '<div class="trimurti-field"><label for="' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label>';
	echo '<select id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '">';
	foreach ( $options as $opt_value => $opt_label ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $opt_value ), selected( $value, $opt_value, false ), esc_html( $opt_label ) );
	}
	echo '</select></div>';
}

function trimurti_field_image( $name, $label, $attachment_id, $fallback_url ) {
	$attachment_id = (int) $attachment_id;
	$preview_url   = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'medium' ) : $fallback_url;
	?>
	<div class="trimurti-field trimurti-image-field">
		<label><?php echo esc_html( $label ); ?></label>
		<?php if ( $preview_url ) : ?>
			<img class="trimurti-image-preview" src="<?php echo esc_url( $preview_url ); ?>" alt="" />
		<?php endif; ?>
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $attachment_id ); ?>" />
		<p>
			<button type="button" class="button trimurti-media-select"><?php esc_html_e( 'Select from Media Library', 'trimurti' ); ?></button>
			<button type="button" class="button trimurti-media-remove" <?php echo $attachment_id ? '' : 'style="display:none;"'; ?>><?php esc_html_e( 'Remove', 'trimurti' ); ?></button>
		</p>
		<?php if ( ! $attachment_id ) : ?>
			<p class="description"><?php esc_html_e( 'Currently showing the original design image. Select a Media Library image to replace it.', 'trimurti' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/* ==========================================================================
   The admin page itself
   ========================================================================== */

function trimurti_render_home_options_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$saved = get_option( TRIMURTI_HOME_OPTION, array() );
	$d     = trimurti_array_replace_recursive( trimurti_home_defaults(), is_array( $saved ) ? $saved : array() );
	$base  = TRIMURTI_HOME_OPTION;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Homepage Content', 'trimurti' ); ?></h1>
		<p><?php esc_html_e( 'Edit every text block and image on the front page. Facilities, Testimonials, Gallery and FAQ each have their own menu item in the sidebar. Blog posts use the normal Posts screen.', 'trimurti' ); ?></p>

		<form method="post" action="options.php">
			<?php settings_fields( 'trimurti_home_group' ); ?>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '01 — Hero', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[hero][eyebrow]", 'Eyebrow', $d['hero']['eyebrow'] );
				trimurti_field_text( "{$base}[hero][title]", 'Main Heading', $d['hero']['title'] );
				trimurti_field_textarea( "{$base}[hero][description]", 'Description', $d['hero']['description'] );
				trimurti_field_text( "{$base}[hero][primary_label]", 'Primary Button Label', $d['hero']['primary_label'] );
				trimurti_field_text( "{$base}[hero][primary_url]", 'Primary Button Link', $d['hero']['primary_url'] );
				trimurti_field_text( "{$base}[hero][secondary_label]", 'Secondary Button Label', $d['hero']['secondary_label'] );
				trimurti_field_text( "{$base}[hero][secondary_url]", 'Secondary Button Link', $d['hero']['secondary_url'] );
				trimurti_field_image( "{$base}[hero][image]", 'Background Image', $d['hero']['image'], $d['hero']['image_default'] );
				trimurti_field_text( "{$base}[hero][image_alt]", 'Image Alt Text (used if no Media Library image selected)', $d['hero']['image_alt'] );
				?>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '02 — Introduction', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[intro][eyebrow]", 'Eyebrow', $d['intro']['eyebrow'] );
				trimurti_field_text( "{$base}[intro][heading]", 'Heading', $d['intro']['heading'] );
				trimurti_field_textarea( "{$base}[intro][paragraph_1]", 'Paragraph 1', $d['intro']['paragraph_1'] );
				trimurti_field_textarea( "{$base}[intro][paragraph_2]", 'Paragraph 2', $d['intro']['paragraph_2'] );
				trimurti_field_text( "{$base}[intro][cta_label]", 'Button Label', $d['intro']['cta_label'] );
				trimurti_field_text( "{$base}[intro][cta_url]", 'Button Link', $d['intro']['cta_url'] );
				trimurti_field_image( "{$base}[intro][image]", 'Image', $d['intro']['image'], $d['intro']['image_default'] );
				trimurti_field_text( "{$base}[intro][image_alt]", 'Image Alt Text', $d['intro']['image_alt'] );
				echo '<h4>' . esc_html__( 'Highlights (4 items)', 'trimurti' ) . '</h4>';
				foreach ( $d['intro']['highlights'] as $i => $item ) {
					echo '<div class="trimurti-repeater-item">';
					trimurti_field_text( "{$base}[intro][highlights][{$i}][value]", "Number " . ( $i + 1 ), $item['value'] );
					trimurti_field_text( "{$base}[intro][highlights][{$i}][label]", "Label " . ( $i + 1 ), $item['label'] );
					echo '</div>';
				}
				?>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '03 — Stats (3 items)', 'trimurti' ); ?></h2>
				<?php foreach ( $d['stats'] as $i => $item ) : ?>
					<div class="trimurti-repeater-item">
						<?php
						trimurti_field_text( "{$base}[stats][{$i}][number]", 'Number', $item['number'], 'number' );
						trimurti_field_text( "{$base}[stats][{$i}][suffix]", 'Suffix (e.g. "+")', $item['suffix'] );
						trimurti_field_text( "{$base}[stats][{$i}][label]", 'Label', $item['label'] );
						?>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '04 — Why Trimurti (section heading + 4 features)', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[sections][why][eyebrow]", 'Section Eyebrow', $d['sections']['why']['eyebrow'] );
				trimurti_field_text( "{$base}[sections][why][title]", 'Section Title', $d['sections']['why']['title'] );
				trimurti_field_textarea( "{$base}[sections][why][description]", 'Section Description', $d['sections']['why']['description'], 2 );
				$icon_options = array( 'BookOpen' => 'Book (Academics)', 'Shield' => 'Shield (Discipline)', 'Compass' => 'Compass (Leadership)', 'Trophy' => 'Trophy (Sports)' );
				foreach ( $d['features'] as $i => $item ) {
					echo '<div class="trimurti-repeater-item">';
					trimurti_field_text( "{$base}[features][{$i}][number]", 'Number', $item['number'] );
					trimurti_field_text( "{$base}[features][{$i}][title]", 'Title', $item['title'] );
					trimurti_field_select( "{$base}[features][{$i}][icon]", 'Icon', $item['icon'], $icon_options );
					trimurti_field_textarea( "{$base}[features][{$i}][description]", 'Description', $item['description'], 2 );
					echo '</div>';
				}
				?>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '05 — Academic Journey', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[sections][academic][eyebrow]", 'Section Eyebrow', $d['sections']['academic']['eyebrow'] );
				trimurti_field_text( "{$base}[sections][academic][title]", 'Section Title', $d['sections']['academic']['title'] );
				trimurti_field_textarea( "{$base}[sections][academic][description]", 'Section Description', $d['sections']['academic']['description'], 2 );
				echo '<h4>' . esc_html__( 'Academic Stages (4)', 'trimurti' ) . '</h4>';
				foreach ( $d['academic']['stages'] as $i => $item ) {
					echo '<div class="trimurti-repeater-item">';
					trimurti_field_text( "{$base}[academic][stages][{$i}][level]", 'Level', $item['level'] );
					trimurti_field_text( "{$base}[academic][stages][{$i}][grades]", 'Grades', $item['grades'] );
					trimurti_field_textarea( "{$base}[academic][stages][{$i}][description]", 'Description', $item['description'], 2 );
					echo '</div>';
				}
				echo '<h4>' . esc_html__( 'Competitive Exams (4)', 'trimurti' ) . '</h4>';
				foreach ( $d['academic']['exams'] as $i => $item ) {
					echo '<div class="trimurti-repeater-item">';
					trimurti_field_text( "{$base}[academic][exams][{$i}][name]", 'Exam Name', $item['name'] );
					trimurti_field_text( "{$base}[academic][exams][{$i}][description]", 'Full Name', $item['description'] );
					echo '</div>';
				}
				trimurti_field_text( "{$base}[academic][panel_heading]", 'Dark Panel Heading', $d['academic']['panel_heading'] );
				?>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '06 — Military Training', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[sections][military][eyebrow]", 'Section Eyebrow', $d['sections']['military']['eyebrow'] );
				trimurti_field_text( "{$base}[sections][military][title]", 'Section Title', $d['sections']['military']['title'] );
				trimurti_field_textarea( "{$base}[military][description]", 'Description', $d['military']['description'] );
				trimurti_field_text( "{$base}[military][badge_short]", 'Badge Short Text (e.g. "5+")', $d['military']['badge_short'] );
				trimurti_field_textarea( "{$base}[military][badge_text]", 'Badge Sentence (HTML <strong> allowed)', $d['military']['badge_text'], 2 );
				trimurti_field_text( "{$base}[military][cta_label]", 'Button Label', $d['military']['cta_label'] );
				trimurti_field_text( "{$base}[military][cta_url]", 'Button Link', $d['military']['cta_url'] );
				trimurti_field_image( "{$base}[military][image]", 'Background Image', $d['military']['image'], $d['military']['image_default'] );
				trimurti_field_text( "{$base}[military][image_alt]", 'Image Alt Text', $d['military']['image_alt'] );
				echo '<h4>' . esc_html__( 'Values (6)', 'trimurti' ) . '</h4>';
				foreach ( $d['military']['values'] as $i => $item ) {
					echo '<div class="trimurti-repeater-item">';
					trimurti_field_text( "{$base}[military][values][{$i}][title]", 'Title', $item['title'] );
					trimurti_field_textarea( "{$base}[military][values][{$i}][description]", 'Description', $item['description'], 2 );
					echo '</div>';
				}
				?>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '07 — Sports & Student Life', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[sections][sports][eyebrow]", 'Section Eyebrow', $d['sections']['sports']['eyebrow'] );
				trimurti_field_text( "{$base}[sections][sports][title]", 'Section Title', $d['sections']['sports']['title'] );
				trimurti_field_textarea( "{$base}[sports][description]", 'Description', $d['sports']['description'], 2 );
				trimurti_field_image( "{$base}[sports][image]", 'Image', $d['sports']['image'], $d['sports']['image_default'] );
				trimurti_field_text( "{$base}[sports][image_alt]", 'Image Alt Text', $d['sports']['image_alt'] );
				trimurti_field_text( "{$base}[sports][cta_label]", 'Button Label', $d['sports']['cta_label'] );
				trimurti_field_text( "{$base}[sports][cta_url]", 'Button Link', $d['sports']['cta_url'] );
				echo '<h4>' . esc_html__( 'Sports (4)', 'trimurti' ) . '</h4>';
				foreach ( $d['sports']['items'] as $i => $item ) {
					echo '<div class="trimurti-repeater-item">';
					trimurti_field_text( "{$base}[sports][items][{$i}][title]", 'Title', $item['title'] );
					trimurti_field_textarea( "{$base}[sports][items][{$i}][description]", 'Description', $item['description'], 2 );
					echo '</div>';
				}
				?>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '08 — Founder', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[founder][name]", 'Name', $d['founder']['name'] );
				trimurti_field_text( "{$base}[founder][role]", 'Role', $d['founder']['role'] );
				trimurti_field_text( "{$base}[founder][heading]", 'Heading', $d['founder']['heading'] );
				trimurti_field_textarea( "{$base}[founder][message]", 'Message', $d['founder']['message'] );
				trimurti_field_text( "{$base}[founder][cta_label]", 'Button Label', $d['founder']['cta_label'] );
				trimurti_field_text( "{$base}[founder][cta_url]", 'Button Link', $d['founder']['cta_url'] );
				trimurti_field_image( "{$base}[founder][image]", 'Portrait', $d['founder']['image'], $d['founder']['image_default'] );
				trimurti_field_text( "{$base}[founder][image_alt]", 'Image Alt Text', $d['founder']['image_alt'] );
				?>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '09 — Testimonials (section heading)', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[sections][testimonials][eyebrow]", 'Section Eyebrow', $d['sections']['testimonials']['eyebrow'] );
				trimurti_field_text( "{$base}[sections][testimonials][title]", 'Section Title', $d['sections']['testimonials']['title'] );
				?>
				<p class="description"><?php esc_html_e( 'Add / edit the individual testimonials under the "Testimonials" menu in the sidebar.', 'trimurti' ); ?></p>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '10 — Gallery (section heading)', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[sections][gallery][eyebrow]", 'Section Eyebrow', $d['sections']['gallery']['eyebrow'] );
				trimurti_field_text( "{$base}[sections][gallery][title]", 'Section Title', $d['sections']['gallery']['title'] );
				trimurti_field_textarea( "{$base}[sections][gallery][description]", 'Section Description', $d['sections']['gallery']['description'], 2 );
				?>
				<p class="description"><?php esc_html_e( 'Add / edit gallery photos under the "Gallery" menu in the sidebar.', 'trimurti' ); ?></p>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '11 — Blog (section heading)', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[sections][blog][eyebrow]", 'Section Eyebrow', $d['sections']['blog']['eyebrow'] );
				trimurti_field_text( "{$base}[sections][blog][title]", 'Section Title', $d['sections']['blog']['title'] );
				trimurti_field_textarea( "{$base}[sections][blog][description]", 'Section Description', $d['sections']['blog']['description'], 2 );
				?>
				<p class="description"><?php esc_html_e( 'The homepage blog grid shows your latest 3 native Posts automatically.', 'trimurti' ); ?></p>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '12 — Facilities (section heading)', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[sections][facilities][eyebrow]", 'Section Eyebrow', $d['sections']['facilities']['eyebrow'] );
				trimurti_field_text( "{$base}[sections][facilities][title]", 'Section Title', $d['sections']['facilities']['title'] );
				trimurti_field_textarea( "{$base}[sections][facilities][description]", 'Section Description', $d['sections']['facilities']['description'], 2 );
				?>
				<p class="description"><?php esc_html_e( 'Add / edit facilities under the "Facilities" menu in the sidebar. The first facility (by Order) is shown as the large feature tile.', 'trimurti' ); ?></p>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '13 — FAQ (section heading)', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[sections][faq][eyebrow]", 'Section Eyebrow', $d['sections']['faq']['eyebrow'] );
				trimurti_field_text( "{$base}[sections][faq][title]", 'Section Title', $d['sections']['faq']['title'] );
				trimurti_field_textarea( "{$base}[sections][faq][description]", 'Section Description', $d['sections']['faq']['description'], 2 );
				?>
				<p class="description"><?php esc_html_e( 'Add / edit questions under the "FAQs" menu in the sidebar.', 'trimurti' ); ?></p>
			</div>

			<div class="trimurti-section-box">
				<h2><?php esc_html_e( '14 — Admissions CTA', 'trimurti' ); ?></h2>
				<?php
				trimurti_field_text( "{$base}[admissions][heading]", 'Heading', $d['admissions']['heading'] );
				trimurti_field_textarea( "{$base}[admissions][description]", 'Description', $d['admissions']['description'] );
				trimurti_field_text( "{$base}[admissions][primary_label]", 'Primary Button Label', $d['admissions']['primary_label'] );
				trimurti_field_text( "{$base}[admissions][primary_url]", 'Primary Button Link', $d['admissions']['primary_url'] );
				trimurti_field_text( "{$base}[admissions][secondary_label]", 'Secondary Button Label', $d['admissions']['secondary_label'] );
				trimurti_field_text( "{$base}[admissions][secondary_url]", 'Secondary Button Link', $d['admissions']['secondary_url'] );
				trimurti_field_image( "{$base}[admissions][image]", 'Background Image', $d['admissions']['image'], $d['admissions']['image_default'] );
				trimurti_field_text( "{$base}[admissions][image_alt]", 'Image Alt Text', $d['admissions']['image_alt'] );
				?>
			</div>

			<?php submit_button( __( 'Save Homepage Content', 'trimurti' ) ); ?>
		</form>
	</div>
	<?php
}
