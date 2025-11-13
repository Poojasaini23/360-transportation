<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'sql_360_transpor' );

/** Database username */
define( 'DB_USER', 'sql_360_transpor' );

/** Database password */
define( 'DB_PASSWORD', '2636a3e552f89' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'Qfhl,Gt;PI#}Lkn3eG]p1M)/F[w@jGv+U;#4<+>WLJwZ4fO8@_wCFJ#%/U]qsjI$' );
define( 'SECURE_AUTH_KEY',  'C|q8{aPAd}Vw4X8/YKW)zOowKG1f!,Wj@@|:NPCrv_;.|~+{_o2:;VEhOs6heLpx' );
define( 'LOGGED_IN_KEY',    '(d,r6k0[i7S;[!ja>(H3lvC@J9-*CH2XPg`7:n)+Ed0$5n;^8*?|&P`u |Sg!P7t' );
define( 'NONCE_KEY',        'LO-Nc87%7|,3&S/r[xHsEW(J^ksT-1.EBguj1E;gvkT]_dNA x{G7TNm8g?(8]lt' );
define( 'AUTH_SALT',        '!~vc7Jinilgr;N#P@;+giH,J`V%;-c}:0P}-1T=X-Mpx):%3=hz#(1{4D.C+~Ttn' );
define( 'SECURE_AUTH_SALT', '|yOs!ZZ6~f$:i{&xfxLQVQ}1~z>O4uvE[L744^ /Z80j_e[f>9v&PA4K>]$D=GFW' );
define( 'LOGGED_IN_SALT',   'gU61Pwf&FR!vl4V%$fOh D[R`edFq)C[V,*5J=2P|6T?{$Tr#+OoC>.|H[ji2M<V' );
define( 'NONCE_SALT',       'i%ZcC=PP`R!o-sF9(}Gn3JTdrG_lR$j54HU +HW>IG?.UguC7!iZ2NT%mqf=N1$I' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'aso_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
