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
define( 'AUTH_KEY',         ',(@;kX 2GF<1bIQfF#=@hG3GNhoD{HbH,@?DDMF$E84)%rj[.|5xAThlR*Dc/3wF' );
define( 'SECURE_AUTH_KEY',  '7,0nIDBF0%Zr r 50@?{G 1+9McPOC}UT^%[hT3$-~DP*`f6h<=T`B22sqt$es<g' );
define( 'LOGGED_IN_KEY',    'nJzTcFOF4a0UXH.$bKC)c>|$sQa]22fx=_eqU9*LNmO (ns#_<&a*-gMfr2]H(0?' );
define( 'NONCE_KEY',        ',yAf&{ZIU95>)mU0S&%WKMZm1#h#}.PZ!j b //SH`q8t/Sc9Q|7.#0l~}.~x[p0' );
define( 'AUTH_SALT',        'mG~#&Y?xUhGWd??/TOt,+Hlc`Mx;)lB7<4:r8|o2WX?1z-4W2[L.VJ=H?,~~j/[ ' );
define( 'SECURE_AUTH_SALT', 'ioNbyt|Q@|4zJU-{tlD}Y1Kva[V69k 21V&XX7o{ow/Ox&,bci vG>r!6`fVzv+f' );
define( 'LOGGED_IN_SALT',   '_SpI!qMPq8#?qW0kAmE-,c(y#tknG>UK|MshZ&hcT<WL;`t%5KFraVvB]NRv%yH3' );
define( 'NONCE_SALT',       '9d@cigO`Q,ZHsNKSBj,Rk<Lg][lTSZ,<tE<9^#S*3`G~*I}]m`_1rk0Wd+J*g+D:' );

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
