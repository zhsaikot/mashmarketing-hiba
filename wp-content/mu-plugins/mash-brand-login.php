<?php
/**
 * Plugin Name: Mash Marketers Branded Login
 * Description: Customizes the WordPress login page with Mash Marketers brand logo, colors (#007BFF, #0C0C0C), and Poppins typography.
 * Version: 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue Poppins font on the login screen.
 */
add_action( 'login_enqueue_scripts', function () {
	wp_enqueue_style(
		'mash-login-poppins',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap',
		array(),
		null
	);
} );

/**
 * Output custom brand styles in login_head after WordPress core login CSS.
 */
add_action( 'login_head', function () {
	$logo_url = content_url( 'uploads/2026/12/mash-marketers-logo.png' );
	?>
	<style id="mash-brand-login-css">
		:root {
			--mash-blue: #007BFF;
			--mash-blue-hover: #0066D6;
			--mash-black: #0C0C0C;
			--mash-surface: #16161A;
			--mash-input-bg: #1F1F25;
			--mash-border: rgba(255, 255, 255, 0.14);
			--mash-text: #F5F7FA;
			--mash-muted: #D1D5DB;
		}

		body.login {
			background-color: var(--mash-black);
			background-image:
				radial-gradient(circle at 20% 20%, rgba(0, 123, 255, 0.18), transparent 45%),
				radial-gradient(circle at 80% 80%, rgba(0, 123, 255, 0.12), transparent 45%);
			font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
			color: var(--mash-text);
			min-height: 100vh;
			display: flex;
			flex-direction: column;
			justify-content: center;
			padding: 24px 16px;
			box-sizing: border-box;
		}

		body.login #login {
			width: 100%;
			max-width: 400px;
			padding: 0;
			margin: 0 auto;
		}

		body.login #login h1 {
			margin-bottom: 24px;
		}

		body.login #login h1 a {
			background-image: url('<?php echo esc_url( $logo_url ); ?>');
			background-size: contain;
			background-position: center;
			background-repeat: no-repeat;
			width: 240px;
			height: 102px;
			margin: 0 auto;
			display: block;
		}

		body.login #login form {
			background: var(--mash-surface);
			border: 1px solid var(--mash-border);
			border-radius: 16px;
			padding: 28px 28px 26px;
			margin-top: 0;
			box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
			color: var(--mash-text);
		}

		body.login #login label {
			color: var(--mash-text);
			font-size: 13px;
			font-weight: 500;
			margin-bottom: 6px;
			display: inline-block;
		}

		body.login #login form .input,
		body.login #login input[type="text"],
		body.login #login input[type="password"],
		body.login #login input[type="email"] {
			background: var(--mash-input-bg);
			border: 1px solid var(--mash-border);
			border-radius: 10px;
			color: var(--mash-text);
			font-family: inherit;
			font-size: 15px;
			padding: 10px 14px;
			margin-bottom: 16px;
			box-shadow: none;
			transition: border-color 0.2s ease, box-shadow 0.2s ease;
		}

		body.login #login form .input:focus,
		body.login #login input[type="text"]:focus,
		body.login #login input[type="password"]:focus,
		body.login #login input[type="email"]:focus {
			border-color: var(--mash-blue);
			box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
			outline: none;
		}

		body.login .button.wp-hide-pw {
			color: var(--mash-muted);
			top: 2px;
		}

		body.login .button.wp-hide-pw:hover,
		body.login .button.wp-hide-pw:focus {
			color: #4DA3FF;
			box-shadow: none;
		}

		body.login #login .forgetmenot {
			margin-top: 4px;
			margin-bottom: 0;
		}

		body.login #login .forgetmenot label {
			color: var(--mash-muted);
			font-weight: 400;
			font-size: 13px;
			margin-bottom: 0;
		}

		body.login #login input[type="checkbox"] {
			background: var(--mash-input-bg);
			border: 1px solid var(--mash-border);
			border-radius: 4px;
		}

		body.login #login input[type="checkbox"]:checked::before {
			filter: brightness(0) invert(1);
		}

		body.login #login input[type="checkbox"]:checked {
			background: var(--mash-blue);
			border-color: var(--mash-blue);
		}

		body.login #login .submit {
			margin-top: 20px;
			margin-bottom: 0;
		}

		body.login.wp-core-ui .button-primary {
			background: var(--mash-blue);
			border-color: var(--mash-blue);
			border-radius: 10px;
			color: #FFFFFF;
			font-family: inherit;
			font-size: 14px;
			font-weight: 600;
			letter-spacing: 0.2px;
			padding: 8px 22px;
			min-height: 42px;
			width: 100%;
			text-shadow: none;
			box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
			transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
		}

		body.login.wp-core-ui .button-primary:hover,
		body.login.wp-core-ui .button-primary:focus {
			background: var(--mash-blue-hover);
			border-color: var(--mash-blue-hover);
			box-shadow: 0 10px 24px rgba(0, 123, 255, 0.4);
		}

		body.login.wp-core-ui .button-primary:active {
			transform: translateY(1px);
		}

		body.login #nav,
		body.login #backtoblog,
		body.login .privacy-policy-page-link {
			text-align: center;
			padding: 0;
			margin: 16px 0 0;
		}

		body.login #nav a,
		body.login #backtoblog a,
		body.login .privacy-policy-page-link a {
			color: var(--mash-muted);
			font-size: 13px;
			text-decoration: none;
			transition: color 0.2s ease;
		}

		body.login #nav a:hover,
		body.login #backtoblog a:hover,
		body.login .privacy-policy-page-link a:hover {
			color: #4DA3FF;
		}

		body.login #login .message,
		body.login #login .notice,
		body.login #login .success,
		body.login #login #login_error {
			background: var(--mash-surface);
			color: var(--mash-text);
			border-radius: 10px;
			border-top: 1px solid var(--mash-border);
			border-right: 1px solid var(--mash-border);
			border-bottom: 1px solid var(--mash-border);
			border-left-width: 4px;
			box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
			margin-bottom: 16px;
			padding: 12px 16px;
		}

		body.login #login .message,
		body.login #login .success {
			border-left-color: var(--mash-blue);
		}

		body.login #login #login_error {
			border-left-color: #EF4444;
		}

		body.login #login .message a,
		body.login #login #login_error a {
			color: #4DA3FF;
		}

		body.login .language-switcher {
			margin-top: 16px;
		}
	</style>
	<?php
}, 99 );

/**
 * Link the login logo to the site homepage instead of WordPress.org.
 */
add_filter( 'login_headerurl', function () {
	return home_url( '/' );
} );

/**
 * Set the login logo accessible text to the site name.
 */
add_filter( 'login_headertext', function () {
	return get_bloginfo( 'name' );
} );
