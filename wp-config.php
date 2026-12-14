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
define( 'DB_NAME', 'khansa_db' );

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
define( 'AUTH_KEY',         'm>pMqI``TB;X`<[7rkq8[8`;J^j]yU>`4VBofV;P8bs:`=0SIGsbZx4E+?h3z^#p' );
define( 'SECURE_AUTH_KEY',  't33XqSUbs!P%:>f%Re6ZzBAOJSXFS+<e_;uhoWl&vl,AVqVRc>-zfF?u~Tj|BjpF' );
define( 'LOGGED_IN_KEY',    ':MQtz_m:(WOixU{bPaQW~NFqj9aEX+(![ R^EA@.M)ta(|m}.~UG@IWFx/O@i{vV' );
define( 'NONCE_KEY',        '&Us2PV^U[C9dV:3}e0Foj8/+9/CVWr`aS>GdBxM-M|GW$FTP|C<:uuP8LyvwUX~8' );
define( 'AUTH_SALT',        'LI>Pnh50)@0Pkkw$Pg_e1O?^~6z{]`EX{lB9C$,unevvw^b:hu-Y#VJB~b}<au!`' );
define( 'SECURE_AUTH_SALT', 'nh90*~Wr(u1Y|pJ.2y_N*m<g9HMsxwP`c^<_w..4ALm&?xRGj h=S$PUV{gJQ8G<' );
define( 'LOGGED_IN_SALT',   'wh0p+Dmfw?3V-6Kr[ezp?bxUA5qIFaIuDTi<7RusQXx}pSsUCFqG;r1&:`gkJTfE' );
define( 'NONCE_SALT',       'RWXA@O0GH0p8r4(ibW`5!NP6rS|QHz:D$e0=0j}!;?dR<47E<tfmD2>qQ2^`b2$@' );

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
