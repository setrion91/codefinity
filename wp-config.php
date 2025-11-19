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
define( 'DB_NAME', 'codefinity' );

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
define( 'AUTH_KEY',         'O~3J>!HC}T2=<m(?1bWg8hcNt5mJjJ5xW&s]aL::zGks[*`w,sgj(l&M6?1S,,s#' );
define( 'SECURE_AUTH_KEY',  ')6A/SkW?-|lR/2@JXhTWO^2eHs)6<|MDQryG?z4W29{v)XQ:~rdEw(]Fv+nOen?)' );
define( 'LOGGED_IN_KEY',    '= `B|:1@2!zv)QgOs;):vY^r#ftbpbalvv[O?Q|RqmBxN;|xr%%}sHOvggr!r#Qa' );
define( 'NONCE_KEY',        '8?N5aa0w*QPpMJk3bRIh23^4fg0Tb::wPy4]wG|i4=#~Mq}!Qg:y!t>d&DWIK&+A' );
define( 'AUTH_SALT',        '%?;HQy@kt,M$2Q:+e=;C~9d5.DC6I!mKv^Q[;RQsN=!}DD&jF|fW_LA?eV#i~%AH' );
define( 'SECURE_AUTH_SALT', '2sOTE:8v@BK:ima$YY~h@9DCQESUzl9He[0Pdi>d[eSCOvy~DuQkwkzfkdY7mD+l' );
define( 'LOGGED_IN_SALT',   '0Oup@|UT1*erhm,#j0MiAe9fRnM3te_~m.rclndq^T)@`:e0Bp)]D5mw9G/.5+H4' );
define( 'NONCE_SALT',       'IBwF4?*_$tEw(^/9`u[}|AB@k@Uq:UBYGY<=@Iaohec+:A$C9_wv]AkbL(!{0EOv' );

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
