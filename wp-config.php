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
define( 'DB_NAME', 'embroidery_db' );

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
define( 'AUTH_KEY',         'n]nmONmFWE9ih$IHW}:=L`E#]8us>5$FVM(SQ>++s^JN&|a)rMJNE6[3zmr).+JR' );
define( 'SECURE_AUTH_KEY',  'm6F<5m_n,Vulvf@s(3xDQ}W7h/ilJaL7g[9F@V;;<N/au[g&vLTGU:d|kPfg];yg' );
define( 'LOGGED_IN_KEY',    'VC<{{Ej}>{iG6aelV~TuU<Ns83]x*QPpoJfKk$`iWv2{+7>GEbvfOS8xRls5`~i4' );
define( 'NONCE_KEY',        'cDrc0j:la^PrqDI2M?y4/8-~?`CbK[A|#Ts0OH.+bm]CV=`} V2]ai]C&TC3yjS,' );
define( 'AUTH_SALT',        '_AT$lK#)(N9p[~P5^cLWA#4;<GAL-dma;Ej${Mz;td2j+evBz:2Lx-je!>r`ETQk' );
define( 'SECURE_AUTH_SALT', 'z)$o4G4Y |PIk<R<|0NB5Bo|l:}$b$&uX5XQe=h]hq;XY<*a:Kg[p6,nTfTu,Z!B' );
define( 'LOGGED_IN_SALT',   'P}Y^Oj-9if)]l=WnoIrnm4xYCK cObi{MCja]-7bKy/1g,O|pl.B:F7]?H%ZcY_.' );
define( 'NONCE_SALT',       'tWd>fJ(x[_PIfl0zff=|u5JgR59e{I %[Oj+6UiHS[}b9C{uT91$,];OAoxhs;Ft' );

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
