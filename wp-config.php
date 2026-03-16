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
define( 'DB_NAME', 'Zakat Calculator' );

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
define( 'AUTH_KEY',         '5I@ibffZ;]HDs3C-E7Na.465:7Ual-}=Al^F77<;vsdEuT|X894egx9ttu!Ox#LT' );
define( 'SECURE_AUTH_KEY',  'NgEEMW9}Q>;LKcASYBs{)f.3futLv92:9?Dm5<rJ*RdCCa^._{Rq+J,CPS$tyY}z' );
define( 'LOGGED_IN_KEY',    'x~NO;BR1G/*4Ds*YGNj&U<A!`&!d6+kZfM]^7M[6|fx_6%(f@Gx9wQD+dprt<[J*' );
define( 'NONCE_KEY',        'AfR`75O83N=1T^&$tbY}oC1[9`rIx{Q{2! g73m*l/7e>(o70sYK,rsI6Cgi(F&#' );
define( 'AUTH_SALT',        'o1bjp4KNp~M4^o#50i1Wwm8d/]$RMcR ~P(EGs9V1!^aN,3=b=6>DG0Kd3j#5aR[' );
define( 'SECURE_AUTH_SALT', '46AQbQZ:ZtJTl4=qEIm=Xe`(kyTs0Q!,]8pWu[F0IKHxF<VqH%/SJvbx-y0T/YMn' );
define( 'LOGGED_IN_SALT',   '>+gZ#]|<PW#`>iU];o0){Z@OXA_+rZ$uvKiX?bZXY/{3o2?x:]M^b;]sogn`Q#8<' );
define( 'NONCE_SALT',       'y(],Pua12j/sH-N!aumRy*[0k<)UIATH4_*S~8G$ >@ko;Y*ifNv;3SO<~>R1UmO' );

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
