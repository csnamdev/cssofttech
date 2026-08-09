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
define( 'DB_NAME', 'i10741829_tcwt1' );

/** Database username */
define( 'DB_USER', 'i10741829_tcwt1' );

/** Database password */
define( 'DB_PASSWORD', 'W.qav16PlqgchZg9P3Y23' );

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
define('AUTH_KEY',         'cX3hn4B30cTjakZRtmTSZysSyAmAlbWToceVQ8XFjPKoG9u1wAXIvR2Lo5PwYXvf');
define('SECURE_AUTH_KEY',  'hj5ZlNuTIUBzEMO0b7Ur5tvJr3BdYiCUsw6p12AhvgE31QHUnAaKcV1HjoZaQVnL');
define('LOGGED_IN_KEY',    'ELBS5WaE1PnEiJpbcQc91ifcYv18dpiuCCnvUefm82KWvlSBJ8dtZBtZDL5juVPD');
define('NONCE_KEY',        '9UyH4eu5pAIx7cVyZxZPjrxQ10qc6Oyvr5Gi3I990dsHdLhbPGMpG5PRJmCcv1qZ');
define('AUTH_SALT',        'OLCRfLkpogLGvF7mZxDcPiji9GttOSHjQbivIUzTDSIPvUnOZN9tIWfgYaZvyDJ1');
define('SECURE_AUTH_SALT', 'ipDPizFPc4DfmekmaEyjRixmU1Ir0Tp4ZaQa3rXes7P2VzwdHEsWs6PLNTUj5UwH');
define('LOGGED_IN_SALT',   '9iEl55NIERawFsZPha2WRs10TRSysnegkT1lPpYb3F2uffAYOAAEEwoMEECpGmwV');
define('NONCE_SALT',       'SmMWumxrBb0LxOhVMaUhkJGIFrLpxl6mZs6w1fibLiWPiBZ6jIURFBoJoYMU9BDB');

/**
 * Other customizations.
 */
define('WP_TEMP_DIR',dirname(__FILE__).'/wp-content/uploads');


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
$table_prefix = 'itao_';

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
