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
define( 'DB_NAME', 'voltalia_myinvest' );

/** Database username */
define( 'DB_USER', 'voltalia_myinvest' );

/** Database password */
define( 'DB_PASSWORD', 'voltalia_myinvest' );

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
define( 'AUTH_KEY',         'l1hP:0cn[#4,D1+duqy<E,`_%7W5DK^1__zTi2-DR|p//)()STu{`BPwx2Jn jjL' );
define( 'SECURE_AUTH_KEY',  'nIjNx,*xr0Jb5n^(kJgWSCFMnwdMnR*D_.[%9zUf7Mak&T>y#}IM !/yiA|jpw<S' );
define( 'LOGGED_IN_KEY',    'J*h>Wt%3H->#n8v$UbYNZOHti xXG*hiQZQ^~0aX>$%mDt_}{<3viO1R3mH7mLr1' );
define( 'NONCE_KEY',        'i}Xw| 2wLqxVGUNAcC`MRd?6v5Wm`[yb_cnzAw[$S*QdNoIy6~5<z-Sm[eJ&G3X=' );
define( 'AUTH_SALT',        '@ 0$?V-LkBH^KNt#p`14@nY#S6F];g^3&UsZhkD|4|Ll-fIrBtCopg%Hm$vT#@zA' );
define( 'SECURE_AUTH_SALT', 'c)bQbt@/Y/W_MIHn`mt|H09eH3.3~wU%@qNB :oy)OUeJ#OU/>aio1jWS0Dd{5p)' );
define( 'LOGGED_IN_SALT',   '%TvC!Gy7.eE~~7/`lO^D&*UT_hZ6`CW7Ioqu}8M4*)Vz&#p3]i3_IS6*F>l9x4H|' );
define( 'NONCE_SALT',       'SoS:np;If;Fo+qCSk?9AZ6Q[-RU1C`7t=;=]YT_B]1LTAIwC!S9XK|?2X4-S90{Z' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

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
