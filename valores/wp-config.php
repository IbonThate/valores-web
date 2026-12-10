<?php
define( 'DB_NAME', 'valores' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', '127.0.0.1:3306' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'AUTH_KEY', '584bc65bbb86ece69d2385b0924b7ec1d967c22392d3dcbf30cbf9117a89ba49' );
define( 'SECURE_AUTH_KEY', 'f87898533ca857ee5bfdea87704542e66752e879f729a7fa262068371d161d51' );
define( 'LOGGED_IN_KEY', '838d55b0f478e3d2d4f2a80751e10059875f99f411fcf783cbb461a16e94cd6f' );
define( 'NONCE_KEY', '3e011a60cabee145de96100abad4e8b40a2d34263bcdc81adf1504f8d72a73d9' );
define( 'AUTH_SALT', '80fc8f0f0f718bc4610b5859a4a7430967dc46ab57bc1ee3efa8a04cdb52c174' );
define( 'SECURE_AUTH_SALT', '2488e655fa728c7bd21f199e9bd846096867dc2a291c6b44e2cbe59dc1ffe3b9' );
define( 'LOGGED_IN_SALT', '45ee87e8db82284e8be180d2e409d2c11101b732d7be994019cdbb1f70ea0249' );
define( 'NONCE_SALT', '7992a606088bcba882738cd798d6964a69932d71a13534dd71421f892e879075' );
$table_prefix = 'wp_';
define( 'WP_DEBUG', false );
define( 'FS_METHOD', 'direct' );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', __DIR__ . '/' ); }
require_once ABSPATH . 'wp-settings.php';
