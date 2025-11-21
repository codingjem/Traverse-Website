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
define( 'DB_NAME', 'traverse' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         '9Z63RoTMmFyaG~5)]qpkU]kQ5Otsd[ulDbBr^GHz{0vTmo`)C?ihS[dB6q@t1 Qg' );
define( 'SECURE_AUTH_KEY',  '[,Mj>ut7Tn_F_DCj4$g#W:@`(hICPh!N!2<9D(oDPAyYdRoWu:ug|>R5=A3@=q+s' );
define( 'LOGGED_IN_KEY',    './a*>0$0BS_XiMtU;xNm.54=vRA^KO]u{ip+4Vy#}#u|qW{yfW8fg@ l>j(/smDL' );
define( 'NONCE_KEY',        'oz|0>K6eb]A5Cq[keQT%DtDUXN};WaNy_6:s~<JPb.-dCJ&@)/U^Ggr97|d0A5}h' );
define( 'AUTH_SALT',        'xY>W:9f>LJkc9J{t);K{^uAphd%3y/(YXz9NQh*mSrZg<q9$W>n,Adpb:|.MW[<J' );
define( 'SECURE_AUTH_SALT', 'Q=u-V9{BDvZa{cu}YRs9lLWM:J+7TqIh ytGjUie.[FF}^_H&f~QW/P%`7)|jbH:' );
define( 'LOGGED_IN_SALT',   '>dx0r[Xr*oXTT@$&99Mf<ONQ!p,A&vD1dDXeiD_%7yqP#q[d7aNU--#;^{^3}oWG' );
define( 'NONCE_SALT',       '<eLTw+gHis]dm0~X`c/SBw6X<u#/?.nZ4FsyQ%[:v3rA,.Yn=xPQGJ)S]w@EiQ-C' );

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
