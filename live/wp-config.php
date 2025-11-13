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
define( 'DB_NAME', 'u521485282_L4Q7o' );

/** Database username */
define( 'DB_USER', 'u521485282_hGEYM' );

/** Database password */
define( 'DB_PASSWORD', 'WIgCmTpbvl' );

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
define( 'AUTH_KEY',          'HT0oN;zne6t4DuXU)c# -nMBdlS+:U(,DIjt,u^I-E|eMO,iBjyy[ICu|0m;9W&D' );
define( 'SECURE_AUTH_KEY',   '(QFmDPIEeqaY7u<oTg6*OmbnjcIfS5pZE0Gme]mA%iyF[#n%%Cc2#9cj,]E~`Elm' );
define( 'LOGGED_IN_KEY',     '|^e{txVg4$>zg}u.4z}:hj`.RS*Gq>spjH40}}hb*!BkF_LxcS=,<^<x1qh^Paa,' );
define( 'NONCE_KEY',         'xDzDw_qC;Jn#vgGh15uDv<NZS!LL .HvyYOH]%xK6mFm&X%]G,pvm)#/9S*m]gi&' );
define( 'AUTH_SALT',         '^l_yU2?bp6Gc-{O,9cSCz0m4}<33S.Zac&wtc/jQ7BZW;b%Uuo#*Zh-ndt|`K1Eu' );
define( 'SECURE_AUTH_SALT',  'U7zJHuS+ 6_!@!nO(R@y9Tjyb1ESZ@:&|;LUS*^qp@%gCo(5:{eOX8F[PpJf$+Uz' );
define( 'LOGGED_IN_SALT',    '>Iy5Q8#3k~8/i,!o+aC}<2cytq~zu)k<b~ iCK.,}&UOrw?dBm c1;e>+6Z/9.&<' );
define( 'NONCE_SALT',        'B30X@wzV,YR@2t>X4Zy<XD=eBh{!JQrl9YaI#.5ef5_s26sz>/hAr7at75Qc1JUr' );
define( 'WP_CACHE_KEY_SALT', 'U;ro}mU}}psMJSA[47Kz.(Pl?mdnA@Z,LKwtZHMnE7U1%J,INZ0cB@0B_$QBFBZz' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'aso_';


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
define( 'COOKIEHASH', '3118614a2cd8b6025359f943d7383385' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
