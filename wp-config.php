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
define( 'DB_NAME', 'xleb' );

/** Database username */
define( 'DB_USER', 'polina' );

/** Database password */
define( 'DB_PASSWORD', '1234' );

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
define( 'AUTH_KEY',         's9{L,?l{iO(pCbMZ[l0IzKA#enrJ)+5Io[:a&l`y9b#SA/uErNo7Un}Ib#XO73D&' );
define( 'SECURE_AUTH_KEY',  'kCYj2@m8vXl:qpY.EaS[|V2 kB[K6]hw_v/}mF;%c2(]I8$%)u}8*lvIvEuuPkp^' );
define( 'LOGGED_IN_KEY',    'a0;n0?w{ST[=_n}vXSJDr?^w8oARB_/VM%RYDM_a^DSf#tdV0f~H~`#ldU%pWajH' );
define( 'NONCE_KEY',        '>(0v]AD7 /E :Pl#@aa=wQFo-z#BN/bXeH1$0-@h=xEPKRI(B2ZyQIStsORg4Az`' );
define( 'AUTH_SALT',        'EGyP,w3r$`00+p=dr XlvjP<N?ym1)[QyQx3zZ7}(npx]Uy;^jb@!pM=wv]yg`me' );
define( 'SECURE_AUTH_SALT', 'XO-ciOt[ _+n$+]{ LTxk2{k5MXSzK3qpQ.jMV,Q#=Sg#zOK.~2wbpGiV=5noFkh' );
define( 'LOGGED_IN_SALT',   'U[5hr6z]y#Fd{j(Nn?a!SG32}gE;bLik!5>NQan8tEKYj^)q74lHb1cz%,&-sw f' );
define( 'NONCE_SALT',       'T9u5I6=XCtTd1TBWl<8}mp&+To%Q8CSH0j7V,K861wA{u`@y_J1kXHK3]7PGvd&&' );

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
