<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u733362663_RnJVD' );

/** Database username */
define( 'DB_USER', 'u733362663_VObdx' );

/** Database password */
define( 'DB_PASSWORD', 'zZ8lTUJO6p' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'dZ!3?SCnzCpMbQnhD8E$ MQC>s8y[k[o)nF=;{sKSHmX]_9`d <Gz0sCPU1{%}Q2' );
define( 'SECURE_AUTH_KEY',   'oX&BYzItQ[:M(T8lt~W>9UT`KyW6NYe$wv!p~=s B{yEdcvv6dYfteK<oS00(?pY' );
define( 'LOGGED_IN_KEY',     '3JYx{s:gpUxf0B%(]|%85{Gq*dZ{5cSH%%U3tejvgJfO)@/^|eEqV/$idqR!x@k_' );
define( 'NONCE_KEY',         '}9pd<T%Z!kJZY,H0V#<#h^LTyk9>FV]ggh#n}v.6[xu>+(3mu%1dZH`j}8>Z9XSd' );
define( 'AUTH_SALT',         'ARAUC(&0GJydH36}uHgUJI4>m5LQQgR~[p;2Pa#<Hq|a6%^QdTRx0%#2BDr~IOd8' );
define( 'SECURE_AUTH_SALT',  '3ttVB`^KRyaF+6A6Kx>M|* MwhOC`(^hh%X{qagc%IaF/MhFb^7z9|xv/oe0Pb9X' );
define( 'LOGGED_IN_SALT',    '[!bW_Rj**v]KUekN=Dz|P,bHbr0HbynKI &&5^20!K)6/M3`xD|xp&7(2)FcvA)I' );
define( 'NONCE_SALT',        'otonEC!#wX$9HsZE}y2 PtD#5P_<y<[2%~R_o{8Td`yN~l:(/4,doFK/Uc}R[8Y;' );
define( 'WP_CACHE_KEY_SALT', 'GRc}>#a#l&f7H7vN9HKS?-?K9zbiQ>C*v7YrV4(GRKdZFG`ruUy6HKI!Y!k^Fy^E' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '07080b5c3313c773d1845720f0511055' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
