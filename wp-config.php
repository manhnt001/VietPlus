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
define( 'DB_NAME', 'vietplus' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'eBS)ksq<eQdz3y:{Jz?f KV7/Recd^i5*KPrEMNDxq5KY{Qb*0fxL5c9&@CDtjdf' );
define( 'SECURE_AUTH_KEY',  '%!5lhUB7XUESO0sj#W[oYD`R=N@(-2&wcB+K`{@lMyAbOusLQBdDgwP$0O g{j[C' );
define( 'LOGGED_IN_KEY',    'roV3M{uZLi/CO)RS3:D9>!LxuGRkRoPn~jE6e}&uXc8g2IZoz$2K$oo .a] 47y>' );
define( 'NONCE_KEY',        '64RQx;G0ttFw*o8n2{TNB_KKDew>w,;/&>Zr`;nrHdx%M0qq|sgOfw5|0uyj]TTW' );
define( 'AUTH_SALT',        '(|{EZI3h]+E`Pn`.SlD#Kb9PGX-l8gtXd%uC^1leCQ0-Ytah?ET!k^(D)hC8B>eY' );
define( 'SECURE_AUTH_SALT', '}jd{-toWjq8fgi w4yKu$6XCzJ}M-T|t4|3k>/qQG?tsGC|nIAT2]^bHq>BUQtlF' );
define( 'LOGGED_IN_SALT',   'q9#H?@|n_ v?QP~Ap:nKBu9msn)ASmMsaGD:<#<kfMCmG>Z{;Iz?uglQ0,><IE7t' );
define( 'NONCE_SALT',       ';q*T_4Shn&?zGR+>G4_cr%fDVxpopeYLKAu1AzUh1Q26?W[xLP}3)Ba`EUH#gK=d' );

/**#@-*/

define('WP_HOME', 'http://localhost/vietplus');
define('WP_SITEURL', 'http://localhost/vietplus');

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
