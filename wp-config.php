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
define( 'DB_NAME', 'wordpress_db' );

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
define( 'AUTH_KEY',         ')j^@U)tfoGF(YO]<r2A$h!sz<(pma6fI/*i&_pvdO4,I*u[BR)3oO5y&* cD#y73' );
define( 'SECURE_AUTH_KEY',  'LBfwIyrI=(:2J@YUt8Zoh<+c(U.Ro52P_a$yOUsTSnc<BPOqTJhd>$BFUj4~e2Kq' );
define( 'LOGGED_IN_KEY',    'HZXv>!2]c(f !CAUXN*.w~]Q3Ee0Gm)DU6dZ0J)/WmXH/`>Y_|#)kV~[I<ie2:$%' );
define( 'NONCE_KEY',        '2Wt`)P7L]fcb$(]sNX9H:<Xm]XZYA;y4xiq:[r$y.%ivKh00yern+S1K~L.:>d&;' );
define( 'AUTH_SALT',        'T$aN:Do@q`$`u(.FvLo,R][B&@807).R[J^<a+0K:Q7}HrD;wI.61EaujJVaky5-' );
define( 'SECURE_AUTH_SALT', '5@o|_U=+y7[dAFp[ _6rN$QUBC;4It-2mlP>-0(1{z&COk35nz1h##^6,46l^CMn' );
define( 'LOGGED_IN_SALT',   'n&yCh3*}9`<n@^&(;8V<L_U{f22>}9!DP?Y0bcm)a*:*61u~lMGm~MKi-<ji6B1`' );
define( 'NONCE_SALT',       'XT~l:,P)i?j;1maiK.TL7@]in{0EgBh5x^?Hg}]APC~ 3i@x7qYOWD_)4_F45q{e' );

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
