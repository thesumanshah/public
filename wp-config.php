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
define( 'AUTH_KEY',          'vC/=Sko&B^X<&$iIiYBNfzX%^PKtHFVu9_Br(53l b/DKQVO7s]7uVfbt@(|%l^f' );
define( 'SECURE_AUTH_KEY',   '9@tIO`qVD<eO |R{=))$J)Smb*c&-n4wX4^reGOFAZ+zsVV31pcui`VDcJ^Y=S6I' );
define( 'LOGGED_IN_KEY',     'N%/h$a4+S0#Iko;Axn`P:>]/VpdmpYf^W#AUUAQdDuy1QGldJL(D_I$9jefM)<2O' );
define( 'NONCE_KEY',         'C!}*cB0PdvHE.+eG/_[ycA%~>KpbdSzZ%rQ.,n<=E~Z*8|JK_9S!Wh6I3q_K]::L' );
define( 'AUTH_SALT',         ')Vseyd.f33Mi/pavofNhHJnj9gWuGdpQ,8uO`9D3e#8=e P{.< @? 2Ob)Wj*iUp' );
define( 'SECURE_AUTH_SALT',  'tu2S@m^0$|GKsq#9J(t3QFN]A/;GjO:h:7{>[&IGQ0;l^D($5cr;|:NZIxxu?AF/' );
define( 'LOGGED_IN_SALT',    'N:79R99xRATB{=y@|!p!`vHl.[] ~tc3ZPGk)yFjjCLA`R-ILu91d]N&e9JVCEsM' );
define( 'NONCE_SALT',        'eS4p_`?$YY2<A>TIE0+-l#;y!#bZ dF.e2k0;[?%sd&e;Rc6$!e5e{t<iz_@`*Un' );
define( 'WP_CACHE_KEY_SALT', 'u6@*iFMfqn0Btz?4R5&Kb5uCQg&42GXU~e!i#muH+JQ>E/v4Ft=Cc:p>mK)LUMq8' );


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
