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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'threads2_wp977' );

/** Database username */
define( 'DB_USER', 'threads2_wp977' );

/** Database password */
define( 'DB_PASSWORD', 'p.zmm3S.59' );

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
define( 'AUTH_KEY',         'kclieasclhiizqozqvigamhglquy5vmnk7h3owmx2ikz2tjykjykow1biveoumqm' );
define( 'SECURE_AUTH_KEY',  'lnmb8sw1va0xgnvfjbtrh9rjpcsazqv9ajrqjz9io86e9wu1fw9fxlmzp4zonrfh' );
define( 'LOGGED_IN_KEY',    'vvqzxvk7mkj6eppkaalakhcktc0bjb2mguoashckqo06bfpo3ofwvpiwjmplaewm' );
define( 'NONCE_KEY',        'mjd6styjfpqpopzxk1swbguv4npxsgvhthfbqf4qxfxa0zr9eehwwlldnvovtpmk' );
define( 'AUTH_SALT',        'jdqwklf7ooygu3vlh2gfmnxrd287ttjjx3sl0lrjxscjnqvahujqzeugathythtz' );
define( 'SECURE_AUTH_SALT', '33d53czduczcrjwckkhry8apbrujltkc432rh8mpo3db9jwt06zolkigw5w4bmef' );
define( 'LOGGED_IN_SALT',   'q7fb4jadoyowk2e0lktogbxleqd8nhtcexd6sgjzhkcwuwlnkf4zxqmulqpvpeq5' );
define( 'NONCE_SALT',       '5wlwzzcrvbis6waz2vgugktfvcejrxrravhkxypep9vbsabvtoi3ej0kit6znui5' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpij_';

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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
