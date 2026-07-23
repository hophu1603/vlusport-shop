<?php
define( 'WP_CACHE', true );


/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u768739479_hGpEX' );

/** Database username */
define( 'DB_USER', 'u768739479_P6A4C' );

/** Database password */
define( 'DB_PASSWORD', '],,8cCW2Bf' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          'aKH0D)>=`3iJv`|i_08u;w}0Ad<z>B]im>}LY#5.I4)qF#8(i-_}XUocTNk#i3/,' );
define( 'SECURE_AUTH_KEY',   '!vXB4k)J+q(s^x.viR&wzU`e<8a:C30AWV|Y}+6m]gy(BI%N^g/Yx/!fY)vi:6{H' );
define( 'LOGGED_IN_KEY',     '?i|DH-o(#Kx8$_Jb}Vui~GC*O{=BG%PwZ[Rf9AXr0-k<7v=>0B8zVJ*R;Cv@_6A_' );
define( 'NONCE_KEY',         '.{Uz(R#WhkX;<}Jsz`hr)Z4WNK)l6tFT.`,^Tt-}{.e7w~-g[|U~-/Oh*%&Cfp 7' );
define( 'AUTH_SALT',         ')l:Fgp#eh*^m;6aKpY@s*Kaveo!OjN4pAg=<H~[JM[/X_ 6Yl)weK=2ofeBG ,7u' );
define( 'SECURE_AUTH_SALT',  'j-d*05Hi(!Z)Wc6S(}GNDgP[Q}Qvub9O[)(]$:3y(x9oj5N9nbZ1d/RCe<` rT*x' );
define( 'LOGGED_IN_SALT',    'm6^Qwx%w.7:a,,K2?(|(QN7!]^G0x%KNg>Xc8TdKc/;nOvyfYqHLi |aXbh..Z-P' );
define( 'NONCE_SALT',        'bapYXPW6z.bz!^w/yc_?[~XBI7f68iy S1Q=(%Qp5(bXG/ZPuk[C+=!I+ESv{^(K' );
define( 'WP_CACHE_KEY_SALT', 'QoH!)V)gB>1euDVJbuMenT%sdP*3)*TOP|Vc-u1rFj. J[%6r3z~:W5~JLujwJSK' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '0ac7745b2e60a12d8a4d6e1d16c22695' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
