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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'user8bap' );

/** Database password */
define( 'DB_PASSWORD', '1@Abcde' );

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
define( 'AUTH_KEY',         'P27@-L@@#%v+tWHG&%y+n;(q]xzMs:;2<<Uv@K3/xN@/y;5_cgmxo5mE|P82&VSQ' );
define( 'SECURE_AUTH_KEY',  '4:mlX:!RAh2ozLh!,cRG,sSuYm2OxcffH%Kt=u~u{C2cjSkj0af(u*L<p[M?Zy@w' );
define( 'LOGGED_IN_KEY',    ',OrV7alfqG#oB./Xv4Fe<-D|zn^VBIZhD&YPs@q;;E@VivZ76AZaw,e|$N->Z=?*' );
define( 'NONCE_KEY',        'ClIax2r>X@R@I@-+^V*7AWUWrM,nLUfmu)1{I#IN*ZP2eP:TtN6%na>dr^7ugFRe' );
define( 'AUTH_SALT',        '~ p]$t,u0Y}&wO8?(f3~BS3}%H_xF=&%;vs5rbF:M1P~aH=Oa!tp27JCIP+![yUT' );
define( 'SECURE_AUTH_SALT', 'As0<fc8K`8wfEH>#&i&#|$X|C8`W5 n,QV2~[x{83`Zb]%:+&x&;(nI6bYHDFb<b' );
define( 'LOGGED_IN_SALT',   't7MpQs^}eq>P.!:qS?(J42V}W8_!AYjn^MO/Ju,?Mi@`3`?cVGe*1-3P(V/UP]|y' );
define( 'NONCE_SALT',       'C}0j_CG_mWmrw4#hwT9x<~Z*ONC35MBo^5#snyivn6$~(^>wJIS74vYl-_WCzV!7' );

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
