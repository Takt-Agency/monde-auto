<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'n^ugvDP2YhDrs{:pMjgH$NG$_bC^^MZLD@K!9b:pWNjd%s4:mfkO}$fZ(VXQh-E ' );
define( 'SECURE_AUTH_KEY',   'Kl^W?I[z]`a4w5,LdFNTKaHQ~ZLL7B2S0;/UI3-JqQ=YeZjVDe5EP040+T@P?e[2' );
define( 'LOGGED_IN_KEY',     'a|j(5O}AsKAv{S{pzb#f|X^@Lv@mUSE99@tRel;~X,?hD@mF]EP=FR0p2K,]SdAK' );
define( 'NONCE_KEY',         'r/o|EhKQbo]4/OtDn@Cc51bG{K!}u7Z[4Pbae-7;XnQ,W,)}Tj<)p!K}[.WgRY%>' );
define( 'AUTH_SALT',         ')O]H-HU9mEBtjk9Lb:gP^n;OhqtNy(,~uczoOI$2{/,H%G<hbox+Wq#8df|tQY4$' );
define( 'SECURE_AUTH_SALT',  'N`2=+kZ6=)DuDvlQ/!@OA>R6Nk3UOAy^n5W,}_ZTUV-yD=_sH089Y>u-]>0dbqgb' );
define( 'LOGGED_IN_SALT',    'Ie<)#ZL<nG]+l|u4J~)wB$xelX<[E&2gx<6e3<P~x)g0&b~Zqk&/J6LM_@J`y N{' );
define( 'NONCE_SALT',        'c{w2hB~O=b/yRS8ktFvDGzw,tf]OQ5+;^BZZx7<Wi(eRr,Wh.APN4}c/`c{ol+V*' );
define( 'WP_CACHE_KEY_SALT', 'ft|l|E~xnuX3#cSJjxsX!/iT1p3wsrSS uNEv)iks#/5UUPd+<87()gq}HJczZ72' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
