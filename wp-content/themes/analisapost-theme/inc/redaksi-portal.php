<?php
/**
 * Portal Redaksi & White-Label CMS AnalisaPost
 * - Custom Login URL (default: /login-redaksi) + halaman login standalone modern
 * - Sembunyikan /wp-login.php & redirect /wp-admin tamu agar tidak dikenali sebagai WordPress
 * - Role khusus 'redaktur_analisapost' (hanya posting, edit, upload foto & publish berita)
 * - Desain UI Dashboard & Editor khusus untuk user redaksi (100% bebas branding WordPress)
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// =========================================================================
// 1. HELPER ROLE & KONFIGURASI PORTAL REDAKSI
// =========================================================================
function analisapost_is_redaksi_user(): bool {
    return is_user_logged_in() && ! current_user_can( 'manage_options' );
}

function analisapost_get_login_slug(): string {
    $slug = sanitize_title( analisapost_get_option( 'login_slug', 'login-redaksi' ) );
    return ! empty( $slug ) ? $slug : 'login-redaksi';
}

function analisapost_get_custom_login_url( array $args = array() ): string {
    $slug = analisapost_get_login_slug();
    $base = home_url( '/' . $slug . '/' );
    if ( ! empty( $args ) ) {
        return add_query_arg( $args, $base );
    }
    return $base;
}

function analisapost_is_hide_wp_login_enabled(): bool {
    return analisapost_get_option( 'hide_wp_login', '1' ) === '1';
}

function analisapost_svg_favicon_data_uri(): string {
    return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230B4D9C'/%3E%3Crect x='0' y='54' width='64' height='10' rx='4' fill='%23DC2626'/%3E%3Ctext x='8' y='42' font-family='Arial,sans-serif' font-size='30' font-weight='900' fill='%23FFFFFF'%3EA%3C/text%3E%3Ctext x='33' y='42' font-family='Arial,sans-serif' font-size='30' font-weight='900' fill='%23FCA5A5'%3EP%3C/text%3E%3C/svg%3E";
}

function analisapost_get_favicon_url(): string {
    $svg_path = get_template_directory() . '/assets/favicon.svg';
    if ( file_exists( $svg_path ) ) {
        return get_template_directory_uri() . '/assets/favicon.svg?v=2';
    }
    return analisapost_svg_favicon_data_uri();
}

// Timpa Favicon Default WordPress (termasuk /favicon.ico, Frontend, Admin & Login)
add_filter( 'get_site_icon_url', function( string $url, int $size = 512, int $blog_id = 0 ): string {
    if ( empty( $url ) || str_contains( $url, 'w-logo-blue' ) ) {
        return analisapost_get_favicon_url();
    }
    return $url;
}, 99, 3 );

add_action( 'do_faviconico', function(): void {
    $svg_path = get_template_directory() . '/assets/favicon.svg';
    if ( file_exists( $svg_path ) ) {
        status_header( 200 );
        header( 'Content-Type: image/svg+xml; charset=utf-8' );
        header( 'Cache-Control: public, max-age=86400' );
        readfile( $svg_path );
        exit;
    }
}, 1 );

function analisapost_output_favicon_tags(): void {
    $icon_url = analisapost_get_favicon_url();
    echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( $icon_url ) . '">' . "\n";
    echo '<link rel="shortcut icon" type="image/svg+xml" href="' . esc_url( $icon_url ) . '">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url( $icon_url ) . '">' . "\n";
}
add_action( 'wp_head', 'analisapost_output_favicon_tags', 1 );
add_action( 'admin_head', 'analisapost_output_favicon_tags', 1 );
add_action( 'login_head', 'analisapost_output_favicon_tags', 1 );

// =========================================================================
// 2. REGISTRASI ROLE KHUSUS: REDAKTUR ANALISAPOST (HANYA POSTING & PUBLISH)
// =========================================================================
function analisapost_register_redaktur_role(): void {
    $role_version = 'v1';
    if ( get_option( 'analisapost_redaktur_role_ver' ) === $role_version && get_role( 'redaktur_analisapost' ) ) {
        return;
    }

    remove_role( 'redaktur_analisapost' );
    add_role(
        'redaktur_analisapost',
        'Redaktur AnalisaPost',
        array(
            'read'                   => true,
            'edit_posts'             => true,
            'edit_others_posts'      => true,
            'edit_published_posts'   => true,
            'publish_posts'          => true,
            'delete_posts'           => true,
            'delete_published_posts' => true,
            'upload_files'           => true,
            'manage_categories'      => true,
        )
    );
    update_option( 'analisapost_redaktur_role_ver', $role_version );
}
add_action( 'init', 'analisapost_register_redaktur_role' );

// =========================================================================
// 3. HAPUS JEJAK WORDPRESS DI FRONTEND (WHITE-LABEL)
// =========================================================================
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'the_generator', '__return_empty_string' );

// Sembunyikan Admin Bar default WordPress di frontend bagi user redaksi
add_filter( 'show_admin_bar', function( bool $show ): bool {
    if ( analisapost_is_redaksi_user() ) {
        return false;
    }
    return $show;
} );

// Tampilkan tombol mengambang modern "Kembali ke Ruang Redaksi" di frontend saat redaksi login
add_action( 'wp_footer', function(): void {
    if ( ! analisapost_is_redaksi_user() ) {
        return;
    }
    $nr_url    = function_exists( 'analisapost_get_newsroom_url' ) ? analisapost_get_newsroom_url() : home_url( '/ruang-redaksi/' );
    $edit_link = ( is_single() && current_user_can( 'edit_post', (int) get_the_ID() ) )
        ? add_query_arg( array( 'tab' => 'tulis', 'id' => (int) get_the_ID() ), $nr_url )
        : '';
    ?>
    <div style="position:fixed;bottom:76px;right:18px;z-index:9999;display:flex;gap:8px;font-family:'Plus Jakarta Sans',sans-serif;">
        <?php if ( ! empty( $edit_link ) ) : ?>
            <a href="<?php echo esc_url( $edit_link ); ?>" style="background:#DC2626;color:#fff;font-size:12px;font-weight:700;padding:10px 14px;border-radius:999px;text-decoration:none;box-shadow:0 10px 25px rgba(15,23,42,.25);display:inline-flex;align-items:center;gap:6px;">
                ✏️ Edit Berita Ini
            </a>
        <?php endif; ?>
        <a href="<?php echo esc_url( $nr_url ); ?>" style="background:#0B4D9C;color:#fff;font-size:12px;font-weight:700;padding:10px 16px;border-radius:999px;text-decoration:none;box-shadow:0 10px 25px rgba(15,23,42,.25);display:inline-flex;align-items:center;gap:6px;">
            📰 Ruang Redaksi
        </a>
    </div>
    <?php
}, 99 );

// =========================================================================
// 4. CUSTOM LOGIN URL (/login-redaksi) & SEMBUNYIKAN /wp-login.php
// =========================================================================
add_filter( 'login_url', function( string $login_url, string $redirect = '', bool $force_reauth = false ): string {
    $args = array();
    if ( ! empty( $redirect ) ) {
        $args['redirect_to'] = $redirect;
    }
    return analisapost_get_custom_login_url( $args );
}, 10, 3 );

add_filter( 'logout_url', function( string $logout_url, string $redirect = '' ): string {
    return analisapost_get_custom_login_url( array(
        'aksi'     => 'keluar',
        '_apnonce' => wp_create_nonce( 'ap_redaksi_logout' ),
    ) );
}, 10, 2 );

// Tangkap akses langsung ke /login-redaksi (atau ?portal=login-redaksi)
function analisapost_handle_custom_login_route(): void {
    $slug = analisapost_get_login_slug();

    $req_path  = trim( (string) parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' );
    $home_path = trim( (string) parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
    if ( $home_path !== '' && str_starts_with( $req_path, $home_path ) ) {
        $req_path = trim( substr( $req_path, strlen( $home_path ) ), '/' );
    }

    $is_portal_param = isset( $_GET['portal'] ) && sanitize_title( (string) $_GET['portal'] ) === $slug;
    if ( $req_path !== $slug && ! $is_portal_param ) {
        return;
    }

    // Tangani proses Logout aman tanpa memperlihatkan wp-login.php
    if ( isset( $_GET['aksi'] ) && $_GET['aksi'] === 'keluar' ) {
        $nonce = isset( $_GET['_apnonce'] ) ? sanitize_text_field( (string) $_GET['_apnonce'] ) : '';
        if ( is_user_logged_in() && ( wp_verify_nonce( $nonce, 'ap_redaksi_logout' ) || current_user_can( 'read' ) ) ) {
            wp_logout();
        }
        wp_safe_redirect( analisapost_get_custom_login_url( array( 'keluar' => '1' ) ) );
        exit;
    }

    // Jika sudah login, arahkan Redaktur ke /ruang-redaksi/ dan Admin ke dashboard penuh
    if ( is_user_logged_in() ) {
        $dest = current_user_can( 'manage_options' ) ? admin_url( 'index.php' ) : home_url( '/ruang-redaksi/' );
        wp_safe_redirect( $dest );
        exit;
    }

    $error_msg   = '';
    $success_msg = isset( $_GET['keluar'] ) ? 'Anda telah berhasil keluar dari Portal Redaksi AnalisaPost.' : '';
    $user_input  = '';

    // Tangani form POST login
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) === 'POST' && isset( $_POST['ap_login_submit'] ) ) {
        $nonce_ok = isset( $_POST['ap_login_nonce'] ) && wp_verify_nonce( (string) $_POST['ap_login_nonce'], 'ap_redaksi_login_action' );
        $user_input = sanitize_text_field( (string) ( $_POST['ap_user'] ?? '' ) );
        $pass_input = (string) ( $_POST['ap_pass'] ?? '' );
        $remember   = ! empty( $_POST['ap_remember'] );

        if ( ! $nonce_ok ) {
            $error_msg = 'Sesi keamanan kedaluwarsa. Silakan muat ulang halaman dan coba kembali.';
        } elseif ( $user_input === '' || $pass_input === '' ) {
            $error_msg = 'Username/email dan kata sandi wajib diisi.';
        } else {
            // Izinkan login pakai email ataupun username
            $login_name = $user_input;
            if ( is_email( $user_input ) ) {
                $user_obj = get_user_by( 'email', $user_input );
                if ( $user_obj instanceof \WP_User ) {
                    $login_name = $user_obj->user_login;
                }
            }

            $signon = wp_signon( array(
                'user_login'    => $login_name,
                'user_password' => $pass_input,
                'remember'      => $remember,
            ), is_ssl() );

            if ( is_wp_error( $signon ) ) {
                $error_msg = 'Username/email atau kata sandi tidak sesuai. Silakan periksa kembali.';
            } else {
                $redirect_to = ! empty( $_POST['ap_redirect_to'] ) ? esc_url_raw( (string) $_POST['ap_redirect_to'] ) : admin_url( 'index.php' );
                if ( ! user_can( $signon, 'manage_options' ) ) {
                    $redirect_to = home_url( '/ruang-redaksi/' );
                }
                wp_safe_redirect( $redirect_to );
                exit;
            }
        }
    }

    analisapost_render_custom_login_page( $error_msg, $success_msg, $user_input );
    exit;
}
add_action( 'init', 'analisapost_handle_custom_login_route', 1 );

// Sembunyikan /wp-login.php untuk tamu yang belum login (tampilkan 404 bersih)
add_action( 'login_init', function(): void {
    if ( ! analisapost_is_hide_wp_login_enabled() ) {
        return;
    }
    $action = isset( $_REQUEST['action'] ) ? sanitize_text_field( (string) $_REQUEST['action'] ) : '';
    $allowed_actions = array( 'logout', 'postpass', 'rp', 'resetpass' );
    if ( in_array( $action, $allowed_actions, true ) ) {
        return;
    }
    if ( is_user_logged_in() ) {
        wp_safe_redirect( admin_url( 'index.php' ) );
        exit;
    }
    status_header( 404 );
    nocache_headers();
    analisapost_render_clean_404_page();
    exit;
}, 1 );

// Blokir akses langsung tamu ke /wp-admin agar tidak dialihkan ke /wp-login.php
add_action( 'init', function(): void {
    if ( ! analisapost_is_hide_wp_login_enabled() ) {
        return;
    }
    if ( is_admin() && ! is_user_logged_in() && ! wp_doing_ajax() ) {
        $script = basename( (string) ( $_SERVER['SCRIPT_NAME'] ?? '' ) );
        if ( $script !== 'admin-post.php' ) {
            status_header( 404 );
            nocache_headers();
            analisapost_render_clean_404_page();
            exit;
        }
    }
}, 2 );

function analisapost_render_clean_404_page(): void {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Halaman Tidak Ditemukan — AnalisaPost</title>
        <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( analisapost_get_favicon_url() ); ?>">
        <style>
            body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#F1F5F9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#0F172A;padding:24px;}
            .box{background:#fff;border:1px solid #E2E8F0;border-radius:18px;padding:40px 32px;max-width:440px;width:100%;text-align:center;box-shadow:0 20px 40px rgba(15,23,42,.08);}
            .code{font-size:56px;font-weight:900;color:#0B4D9C;line-height:1;margin:0;}
            h1{font-size:20px;margin:12px 0 8px;}
            p{font-size:13px;color:#64748B;line-height:1.6;margin:0 0 24px;}
            a{display:inline-block;background:#0B4D9C;color:#fff;text-decoration:none;font-weight:700;font-size:13px;padding:11px 22px;border-radius:10px;}
            a:hover{background:#DC2626;}
        </style>
    </head>
    <body>
        <div class="box">
            <p class="code">404</p>
            <h1>Halaman Tidak Ditemukan</h1>
            <p>Tautan yang Anda tuju tidak tersedia atau telah dipindahkan. Silakan kembali ke halaman utama AnalisaPost.</p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">← Kembali ke Beranda</a>
        </div>
    </body>
    </html>
    <?php
}

function analisapost_render_custom_login_page( string $error_msg, string $success_msg, string $user_input ): void {
    $slogan      = analisapost_get_option( 'slogan', 'Simple and Independent' );
    $redirect_to = isset( $_GET['redirect_to'] ) ? esc_url_raw( (string) $_GET['redirect_to'] ) : '';
    $form_action = analisapost_get_custom_login_url();
    status_header( 200 );
    nocache_headers();
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="robots" content="noindex, nofollow">
        <title>Portal Redaksi — AnalisaPost</title>
        <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( analisapost_get_favicon_url() ); ?>">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            * { box-sizing: border-box; }
            body {
                margin: 0;
                min-height: 100vh;
                font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                background: linear-gradient(135deg, #0F172A 0%, #0B4D9C 55%, #083B77 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
                color: #0F172A;
            }
            .login-shell {
                width: 100%;
                max-width: 920px;
                background: #FFFFFF;
                border-radius: 22px;
                overflow: hidden;
                display: grid;
                grid-template-columns: 1.05fr 1fr;
                box-shadow: 0 30px 70px rgba(2, 6, 23, 0.45);
            }
            .brand-panel {
                background: linear-gradient(160deg, #0F172A 0%, #0B4D9C 100%);
                color: #FFFFFF;
                padding: 48px 42px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                position: relative;
                overflow: hidden;
            }
            .brand-panel::after {
                content: '';
                position: absolute;
                width: 260px;
                height: 260px;
                border-radius: 50%;
                background: rgba(220, 38, 38, 0.18);
                bottom: -90px;
                right: -70px;
                pointer-events: none;
            }
            .logo-row { display: flex; align-items: center; gap: 10px; }
            .logo-text { font-size: 32px; font-weight: 800; letter-spacing: -0.03em; }
            .logo-blue { color: #FFFFFF; }
            .logo-red { color: #EF4444; }
            .badge-news {
                background: #DC2626;
                color: #fff;
                font-size: 10px;
                font-weight: 800;
                padding: 3px 8px;
                border-radius: 6px;
                letter-spacing: 0.08em;
                text-transform: uppercase;
            }
            .tagline {
                font-size: 11px;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: #CBD5E1;
                margin-top: 6px;
                font-weight: 700;
            }
            .hero-copy { margin: 36px 0; position: relative; z-index: 2; }
            .hero-copy h2 { font-size: 24px; line-height: 1.3; margin: 0 0 12px; font-weight: 800; }
            .hero-copy p { font-size: 13px; line-height: 1.7; color: #CBD5E1; margin: 0; }
            .feature-list { list-style: none; padding: 0; margin: 22px 0 0; display: grid; gap: 10px; font-size: 12.5px; color: #E2E8F0; }
            .feature-list li { display: flex; align-items: center; gap: 8px; }
            .dot { width: 8px; height: 8px; border-radius: 999px; background: #DC2626; flex-shrink: 0; }
            .brand-foot { font-size: 11px; color: #94A3B8; position: relative; z-index: 2; }

            .form-panel { padding: 48px 42px; display: flex; flex-direction: column; justify-content: center; }
            .form-kicker {
                display: inline-block;
                font-size: 10px;
                font-weight: 800;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: #0B4D9C;
                background: #EFF6FF;
                padding: 5px 10px;
                border-radius: 999px;
                margin-bottom: 12px;
                width: fit-content;
            }
            .form-panel h1 { font-size: 24px; font-weight: 800; margin: 0 0 6px; color: #0F172A; }
            .form-sub { font-size: 13px; color: #64748B; margin: 0 0 26px; }
            .alert { padding: 12px 14px; border-radius: 10px; font-size: 12.5px; font-weight: 600; margin-bottom: 18px; line-height: 1.5; }
            .alert-err { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }
            .alert-ok  { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }

            .field { margin-bottom: 16px; }
            .field label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; }
            .input-wrap { position: relative; }
            .field input[type="text"],
            .field input[type="password"] {
                width: 100%;
                padding: 12px 14px;
                font-size: 13.5px;
                font-family: inherit;
                border: 1.5px solid #CBD5E1;
                border-radius: 11px;
                outline: none;
                transition: border-color 0.18s, box-shadow 0.18s;
                color: #0F172A;
                background: #F8FAFC;
            }
            .field input:focus {
                border-color: #0B4D9C;
                background: #FFFFFF;
                box-shadow: 0 0 0 4px rgba(11, 77, 156, 0.12);
            }
            .toggle-pass {
                position: absolute;
                right: 12px;
                top: 50%;
                transform: translateY(-50%);
                background: none;
                border: none;
                cursor: pointer;
                font-size: 11px;
                font-weight: 700;
                color: #0B4D9C;
                padding: 4px 6px;
            }
            .row-meta {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 22px;
                font-size: 12.5px;
                color: #475569;
            }
            .row-meta label { display: inline-flex; align-items: center; gap: 7px; cursor: pointer; font-weight: 500; }
            .btn-submit {
                width: 100%;
                padding: 13px 18px;
                background: #0B4D9C;
                color: #FFFFFF;
                border: none;
                border-radius: 11px;
                font-family: inherit;
                font-size: 14px;
                font-weight: 800;
                cursor: pointer;
                transition: background 0.18s, transform 0.1s;
                box-shadow: 0 10px 24px rgba(11, 77, 156, 0.28);
            }
            .btn-submit:hover { background: #DC2626; box-shadow: 0 10px 24px rgba(220, 38, 38, 0.28); }
            .btn-submit:active { transform: translateY(1px); }
            .back-link {
                display: inline-block;
                margin-top: 22px;
                font-size: 12.5px;
                font-weight: 700;
                color: #64748B;
                text-decoration: none;
                text-align: center;
                width: 100%;
            }
            .back-link:hover { color: #0B4D9C; }

            @media (max-width: 780px) {
                .login-shell { grid-template-columns: 1fr; max-width: 460px; }
                .brand-panel { padding: 28px 26px; }
                .hero-copy { margin: 18px 0 10px; }
                .hero-copy h2 { font-size: 19px; }
                .feature-list { display: none; }
                .form-panel { padding: 30px 26px; }
            }
        </style>
    </head>
    <body>
        <div class="login-shell">
            <div class="brand-panel">
                <div>
                    <div class="logo-row">
                        <span class="logo-text"><span class="logo-blue">Analisa</span><span class="logo-red">Post</span></span>
                        <span class="badge-news">NEWS</span>
                    </div>
                    <div class="tagline"><?php echo esc_html( $slogan ); ?></div>
                </div>

                <div class="hero-copy">
                    <h2>Sistem Manajemen Berita &amp; Ruang Redaksi</h2>
                    <p>Platform internal tim redaksi dan kontributor PT Mata Analisa Media untuk menulis, menyunting, dan menayangkan berita secara cepat dan aman.</p>
                    <ul class="feature-list">
                        <li><span class="dot"></span> Penerbitan berita instan &amp; pemilihan Headline</li>
                        <li><span class="dot"></span> Pengelolaan kategori, subkategori, dan Regional</li>
                        <li><span class="dot"></span> Pantau statistik pembaca secara langsung</li>
                    </ul>
                </div>

                <div class="brand-foot">
                    © <?php echo esc_html( date( 'Y' ) ); ?> PT Mata Analisa Media • Portal Internal Redaksi
                </div>
            </div>

            <div class="form-panel">
                <span class="form-kicker">Akses Ruang Redaksi</span>
                <h1>Masuk ke Akun Anda</h1>
                <p class="form-sub">Silakan masukkan username atau email redaksi yang telah terdaftar.</p>

                <?php if ( ! empty( $error_msg ) ) : ?>
                    <div class="alert alert-err"><?php echo esc_html( $error_msg ); ?></div>
                <?php endif; ?>
                <?php if ( ! empty( $success_msg ) ) : ?>
                    <div class="alert alert-ok"><?php echo esc_html( $success_msg ); ?></div>
                <?php endif; ?>

                <form method="post" action="<?php echo esc_url( $form_action ); ?>" autocomplete="on">
                    <?php wp_nonce_field( 'ap_redaksi_login_action', 'ap_login_nonce' ); ?>
                    <input type="hidden" name="ap_redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>">

                    <div class="field">
                        <label for="ap_user">Username atau Email</label>
                        <input type="text" id="ap_user" name="ap_user" value="<?php echo esc_attr( $user_input ); ?>" placeholder="contoh: redaksi@analisapost.com" required autofocus>
                    </div>

                    <div class="field">
                        <label for="ap_pass">Kata Sandi</label>
                        <div class="input-wrap">
                            <input type="password" id="ap_pass" name="ap_pass" placeholder="Masukkan kata sandi" required>
                            <button type="button" class="toggle-pass" onclick="var p=document.getElementById('ap_pass');if(p.type==='password'){p.type='text';this.textContent='Sembunyikan';}else{p.type='password';this.textContent='Lihat';}">Lihat</button>
                        </div>
                    </div>

                    <div class="row-meta">
                        <label><input type="checkbox" name="ap_remember" value="1" checked> Ingat sesi saya</label>
                        <span style="font-size:11.5px;color:#94A3B8;">Bantuan? Hubungi Admin</span>
                    </div>

                    <button type="submit" name="ap_login_submit" value="1" class="btn-submit">Masuk ke Ruang Redaksi →</button>
                </form>

                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="back-link">← Kembali ke Halaman Utama AnalisaPost</a>
            </div>
        </div>
    </body>
    </html>
    <?php
}

// =========================================================================
// 5. WHITE-LABEL & REDESIGN DASHBOARD KHUSUS USER REDAKSI (NON-ADMIN)
// =========================================================================

// Redirect non-admin ke Ruang Redaksi Mandiri (/ruang-redaksi/) saat login
add_filter( 'login_redirect', function( string $redirect_to, string $requested_redirect_to, $user ): string {
    if ( $user instanceof \WP_User && ! user_can( $user, 'manage_options' ) ) {
        return home_url( '/ruang-redaksi/' );
    }
    return $redirect_to;
}, 10, 3 );

// Ubah judul tab browser agar tidak pernah menampilkan kata "WordPress"
add_filter( 'admin_title', function( string $admin_title, string $title ): string {
    if ( analisapost_is_redaksi_user() ) {
        $clean = str_ireplace( array( 'WordPress', 'Pos', 'Dasbor' ), array( 'AnalisaPost CMS', 'Berita', 'Beranda Redaksi' ), $title );
        return trim( $clean ) . ' — Portal Redaksi AnalisaPost';
    }
    return str_ireplace( 'WordPress', 'AnalisaPost', $admin_title );
}, 10, 2 );

// Ganti Footer Admin agar bebas dari WordPress
add_filter( 'admin_footer_text', function(): string {
    return '<span style="color:#64748B;font-size:12px;">© ' . esc_html( date( 'Y' ) ) . ' <strong style="color:#0B4D9C;">AnalisaPost</strong> — PT Mata Analisa Media • Sistem Manajemen Berita</span>';
}, 99 );

add_filter( 'update_footer', function(): string {
    return '<span style="color:#94A3B8;font-size:11px;font-weight:600;">Portal Redaksi v2.0</span>';
}, 99 );

// Hapus Panel "Selamat Datang di WordPress" & Widget "Acara dan Berita WordPress" untuk SEMUA user (termasuk Admin)
remove_action( 'welcome_panel', 'wp_welcome_panel' );
add_action( 'wp_dashboard_setup', function(): void {
    remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );       // Acara & Berita WordPress
    remove_meta_box( 'dashboard_secondary', 'dashboard', 'side' );
    remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );

    if ( current_user_can( 'manage_options' ) ) {
        wp_add_dashboard_widget(
            'ap_admin_welcome_widget',
            'Portal Manajemen AnalisaPost — PT Mata Analisa Media',
            function(): void {
                $nr_url    = home_url( '/ruang-redaksi/' );
                $login_url = analisapost_get_custom_login_url();
                $set_url   = admin_url( 'admin.php?page=analisapost-settings' );
                echo '<div style="line-height:1.6;">';
                echo '<p style="margin-top:0;">Selamat datang di panel Administrator <strong>AnalisaPost</strong>. Anda memiliki kendali penuh atas sistem website.</p>';
                echo '<p><strong>URL Login Redaksi:</strong> <a href="' . esc_url( $login_url ) . '" target="_blank"><code>' . esc_html( $login_url ) . '</code></a></p>';
                echo '<p><strong>Ruang Redaksi (Tampilan User Post Berita):</strong> <a href="' . esc_url( $nr_url ) . '" target="_blank"><code>' . esc_html( $nr_url ) . '</code></a></p>';
                echo '<div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px;">';
                echo '<a href="' . esc_url( $nr_url ) . '" target="_blank" class="button button-primary" style="background:#0B4D9C;border-color:#0B4D9C;">📰 Buka Ruang Redaksi</a>';
                echo '<a href="' . esc_url( $set_url ) . '" class="button button-secondary">👤 Buat Akun Redaktur &amp; Pengaturan</a>';
                echo '</div></div>';
            }
        );
    }
}, 99 );

// Rename label menu bawaan WordPress ("Pos" -> "Berita", "Media" -> "Pustaka Foto") untuk user redaksi
add_action( 'admin_menu', function(): void {
    if ( ! analisapost_is_redaksi_user() ) {
        return;
    }

    global $menu, $submenu;

    // Hapus menu yang tidak relevan dengan posting & publish berita
    $remove_slugs = array(
        'edit-comments.php',
        'tools.php',
        'themes.php',
        'plugins.php',
        'users.php',
        'options-general.php',
        'edit.php?post_type=page',
        'edit.php?post_type=iklan_baris',
        'edit.php?post_type=galeri_foto',
        'analisapost-settings',
    );
    foreach ( $remove_slugs as $slug ) {
        remove_menu_page( $slug );
    }

    // Ganti label menu agar terasa seperti CMS Redaksi kustom
    if ( is_array( $menu ) ) {
        foreach ( $menu as $k => $item ) {
            if ( ! isset( $item[2] ) ) continue;
            if ( $item[2] === 'index.php' ) {
                $menu[ $k ][0] = 'Beranda Redaksi';
            } elseif ( $item[2] === 'edit.php' ) {
                $menu[ $k ][0] = 'Kelola Berita';
                $menu[ $k ][6] = 'dashicons-media-document';
            } elseif ( $item[2] === 'upload.php' ) {
                $menu[ $k ][0] = 'Pustaka Foto';
            } elseif ( $item[2] === 'profile.php' ) {
                $menu[ $k ][0] = 'Profil Saya';
            }
        }
    }

    if ( isset( $submenu['edit.php'] ) && is_array( $submenu['edit.php'] ) ) {
        foreach ( $submenu['edit.php'] as $sk => $sitem ) {
            if ( ! isset( $sitem[2] ) ) continue;
            if ( $sitem[2] === 'edit.php' ) {
                $submenu['edit.php'][ $sk ][0] = 'Semua Berita';
            } elseif ( $sitem[2] === 'post-new.php' ) {
                $submenu['edit.php'][ $sk ][0] = 'Tulis Berita Baru';
            }
        }
    }

    // Hapus submenu "Pembaruan" di bawah Beranda
    remove_submenu_page( 'index.php', 'update-core.php' );
}, 999 );

// Ganti label CPT 'post' secara halus untuk user redaksi
add_action( 'init', function(): void {
    if ( ! is_admin() || ! analisapost_is_redaksi_user() ) {
        return;
    }
    $post_obj = get_post_type_object( 'post' );
    if ( $post_obj && isset( $post_obj->labels ) ) {
        $post_obj->labels->name               = 'Berita';
        $post_obj->labels->singular_name      = 'Berita';
        $post_obj->labels->add_new            = 'Tulis Berita Baru';
        $post_obj->labels->add_new_item       = 'Tulis Berita Baru';
        $post_obj->labels->edit_item          = 'Sunting Berita';
        $post_obj->labels->new_item           = 'Berita Baru';
        $post_obj->labels->view_item          = 'Lihat Berita';
        $post_obj->labels->search_items       = 'Cari Berita';
        $post_obj->labels->not_found          = 'Belum ada berita ditemukan.';
        $post_obj->labels->all_items          = 'Semua Berita';
        $post_obj->labels->menu_name          = 'Kelola Berita';
    }
}, 99 );

// Arahkan seluruh akses /wp-admin/ oleh user redaksi ke Ruang Redaksi Mandiri (/ruang-redaksi/)
add_action( 'admin_init', function(): void {
    if ( ! analisapost_is_redaksi_user() || wp_doing_ajax() ) {
        return;
    }
    wp_safe_redirect( home_url( '/ruang-redaksi/' ) );
    exit;
}, 1 );

// Bersihkan Admin Bar di backend & ganti dengan tombol aksi cepat AnalisaPost untuk user redaksi
add_action( 'admin_bar_menu', function( \WP_Admin_Bar $wp_admin_bar ): void {
    // Selalu hapus logo WordPress untuk semua user
    $wp_admin_bar->remove_node( 'wp-logo' );
    $wp_admin_bar->remove_node( 'about' );
    $wp_admin_bar->remove_node( 'wporg' );
    $wp_admin_bar->remove_node( 'documentation' );
    $wp_admin_bar->remove_node( 'support-forums' );
    $wp_admin_bar->remove_node( 'feedback' );

    if ( ! analisapost_is_redaksi_user() ) {
        return;
    }

    $wp_admin_bar->remove_node( 'comments' );
    $wp_admin_bar->remove_node( 'updates' );
    $wp_admin_bar->remove_node( 'new-content' );
    $wp_admin_bar->remove_node( 'site-name' );
    $wp_admin_bar->remove_node( 'my-account' );

    $user = wp_get_current_user();

    // Kiri: Brand + Lihat Website + Tombol Cepat Tulis Berita
    $wp_admin_bar->add_node( array(
        'id'    => 'ap-brand-home',
        'title' => '<span style="font-weight:800;letter-spacing:-.02em;"><span style="color:#0B4D9C;">Analisa</span><span style="color:#DC2626;">Post</span></span> <span style="background:#0B4D9C;color:#fff;font-size:9px;font-weight:800;padding:2px 6px;border-radius:4px;margin-left:4px;vertical-align:middle;">REDAKSI</span>',
        'href'  => admin_url( 'index.php' ),
    ) );

    $wp_admin_bar->add_node( array(
        'id'    => 'ap-write-new',
        'title' => '<span style="background:#DC2626;color:#fff;font-weight:700;font-size:11.5px;padding:4px 12px;border-radius:6px;">+ Tulis Berita</span>',
        'href'  => admin_url( 'post-new.php' ),
    ) );

    $wp_admin_bar->add_node( array(
        'id'    => 'ap-view-site',
        'title' => '<span style="color:#334155;font-weight:600;font-size:12px;">🌐 Lihat Website</span>',
        'href'  => home_url( '/' ),
        'meta'  => array( 'target' => '_blank' ),
    ) );

    // Kanan: Profil & Tombol Keluar (langsung ke /login-redaksi/?aksi=keluar)
    $wp_admin_bar->add_node( array(
        'id'     => 'ap-logout-btn',
        'parent' => 'top-secondary',
        'title'  => '<span style="background:#FEE2E2;color:#B91C1C;font-weight:700;font-size:11.5px;padding:4px 11px;border-radius:6px;">Keluar</span>',
        'href'   => wp_logout_url(),
    ) );

    $wp_admin_bar->add_node( array(
        'id'     => 'ap-user-profile',
        'parent' => 'top-secondary',
        'title'  => '<span style="color:#0F172A;font-weight:700;font-size:12px;">👤 ' . esc_html( $user->display_name ) . '</span>',
        'href'   => admin_url( 'profile.php' ),
    ) );
}, 999 );

// Sembunyikan Help Tab, Screen Options, dan Update Nag untuk user redaksi
add_action( 'admin_head', function(): void {
    if ( ! analisapost_is_redaksi_user() ) {
        return;
    }

    remove_all_actions( 'admin_notices' );
    remove_all_actions( 'all_admin_notices' );
    remove_action( 'admin_notices', 'update_nag', 3 );

    $screen = get_current_screen();
    if ( $screen ) {
        $screen->remove_help_tabs();
    }
    ?>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ===== ANALISAPOST NEWSROOM CMS THEME (WHITE-LABEL) ===== */
        body.wp-admin {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
            background: #F1F5F9 !important;
            color: #0F172A !important;
        }
        /* Top Bar Modern Putih */
        #wpadminbar {
            background: #FFFFFF !important;
            border-bottom: 1px solid #E2E8F0 !important;
            height: 44px !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
        }
        #wpadminbar .ab-item,
        #wpadminbar a.ab-item {
            height: 44px !important;
            line-height: 44px !important;
            color: #0F172A !important;
            background: transparent !important;
        }
        #wpadminbar .ab-top-menu > li:hover > .ab-item {
            background: #F8FAFC !important;
        }
        html.wp-toolbar { padding-top: 44px !important; }

        /* Sidebar Gelap AnalisaPost */
        #adminmenuback, #adminmenuwrap, #adminmenu {
            background: #0F172A !important;
            width: 220px !important;
        }
        #wpcontent, #wpfooter { margin-left: 220px !important; }
        #adminmenu::before {
            content: "RUANG REDAKSI";
            display: block;
            padding: 18px 18px 14px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.14em;
            color: #94A3B8;
            border-bottom: 1px solid #1E293B;
            margin-bottom: 8px;
        }
        #adminmenu li.menu-top { margin: 2px 10px !important; border-radius: 9px !important; overflow: hidden; }
        #adminmenu a { color: #CBD5E1 !important; font-weight: 600 !important; font-size: 13px !important; }
        #adminmenu div.wp-menu-image:before { color: #94A3B8 !important; }
        #adminmenu li.menu-top:hover,
        #adminmenu li.opensub > a.menu-top,
        #adminmenu li > a.menu-top:focus {
            background: #1E293B !important;
            color: #FFFFFF !important;
        }
        #adminmenu li.current a.menu-top,
        #adminmenu li.wp-has-current-submenu a.wp-has-current-submenu {
            background: #0B4D9C !important;
            color: #FFFFFF !important;
            font-weight: 700 !important;
        }
        #adminmenu li.current div.wp-menu-image:before,
        #adminmenu li.wp-has-current-submenu div.wp-menu-image:before {
            color: #FFFFFF !important;
        }
        #adminmenu .wp-submenu {
            background: #162033 !important;
            padding: 6px 0 !important;
        }
        #adminmenu .wp-submenu a {
            font-size: 12.5px !important;
            color: #94A3B8 !important;
            padding: 7px 14px !important;
        }
        #adminmenu .wp-submenu a:hover,
        #adminmenu .wp-submenu li.current a {
            color: #FFFFFF !important;
            font-weight: 700 !important;
        }
        #adminmenu li.wp-has-current-submenu::after,
        #adminmenu li.current::after,
        #collapse-menu,
        #screen-meta-links,
        #contextual-help-link-wrap,
        #screen-options-link-wrap {
            display: none !important;
        }

        /* Tombol Utama & Tabel Lebih Modern */
        .wrap h1.wp-heading-inline {
            font-weight: 800 !important;
            color: #0F172A !important;
            font-size: 22px !important;
        }
        .wrap .page-title-action,
        .wp-core-ui .button-primary {
            background: #0B4D9C !important;
            border-color: #0B4D9C !important;
            color: #FFFFFF !important;
            border-radius: 8px !important;
            font-weight: 700 !important;
            padding: 5px 14px !important;
            box-shadow: none !important;
            text-shadow: none !important;
        }
        .wrap .page-title-action:hover,
        .wp-core-ui .button-primary:hover {
            background: #DC2626 !important;
            border-color: #DC2626 !important;
        }
        .wp-list-table {
            border-radius: 12px !important;
            overflow: hidden !important;
            border: 1px solid #E2E8F0 !important;
            box-shadow: 0 4px 16px rgba(15,23,42,.04) !important;
        }

        /* Sembunyikan Widget Bawaan WP di Dashboard & Tampilkan Custom Newsroom */
        body.index-php #dashboard-widgets-wrap,
        body.index-php #welcome-panel,
        body.index-php .wrap > h1 {
            display: none !important;
        }

        /* Ganti Logo WordPress (W) di Gutenberg Block Editor (WP 6.x) dengan Monogram AP */
        .edit-post-fullscreen-mode-close svg,
        .components-button.edit-post-fullscreen-mode-close svg,
        .editor-header__back-button svg {
            display: none !important;
        }
        .edit-post-fullscreen-mode-close::before,
        .editor-header__back-button::before {
            content: "AP";
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #0B4D9C;
            color: #FFFFFF;
            font-weight: 900;
            font-size: 14px;
            letter-spacing: -0.04em;
        }

        /* Sembunyikan Bagian Teknis WP di Halaman Profil Saya */
        body.profile-php .user-admin-color-wrap,
        body.profile-php .user-comment-shortcuts-wrap,
        body.profile-php .user-admin-bar-front-wrap,
        body.profile-php .user-language-wrap,
        body.profile-php .user-syntax-highlighting-wrap,
        body.profile-php .application-passwords {
            display: none !important;
        }

        /* Mobile Responsive Sidebar Adjustment */
        @media screen and (max-width: 782px) {
            #wpcontent, #wpfooter { margin-left: 0 !important; }
        }
    </style>
    <?php
}, 99 );

// =========================================================================
// 6. CUSTOM BERANDA REDAKSI (MENGGANTIKAN DASHBOARD DEFAULT WORDPRESS)
// =========================================================================
add_action( 'admin_notices', function(): void {
    // Sengaja tidak pakai admin_notices karena dibersihkan; pakai hook in_admin_header khusus index.php
} );

add_action( 'in_admin_header', function(): void {
    if ( ! analisapost_is_redaksi_user() ) {
        return;
    }
    global $pagenow;
    if ( $pagenow !== 'index.php' ) {
        return;
    }

    $user       = wp_get_current_user();
    $hour       = (int) current_time( 'G' );
    $greeting   = ( $hour < 11 ) ? 'Selamat Pagi' : ( ( $hour < 15 ) ? 'Selamat Siang' : ( ( $hour < 18 ) ? 'Selamat Sore' : 'Selamat Malam' ) );
    $counts     = wp_count_posts( 'post' );
    $pub_count  = (int) ( $counts->publish ?? 0 );
    $draft_cnt  = (int) ( $counts->draft ?? 0 );
    $my_count   = count_user_posts( (int) $user->ID, 'post', true );

    // Hitung total pembaca dari semua artikel
    global $wpdb;
    $total_views = (int) $wpdb->get_var( "SELECT SUM(CAST(meta_value AS UNSIGNED)) FROM {$wpdb->postmeta} WHERE meta_key = 'analisapost_views'" );

    $recent_posts = get_posts( array(
        'post_type'      => 'post',
        'post_status'    => array( 'publish', 'draft', 'pending', 'future' ),
        'posts_per_page' => 8,
    ) );
    ?>
    <div id="ap-newsroom-dashboard" style="padding: 24px 24px 12px; max-width: 1200px;">

        <!-- HERO BANNER REDAKSI -->
        <div style="background: linear-gradient(135deg, #0F172A 0%, #0B4D9C 100%); border-radius: 18px; padding: 28px 30px; color: #FFFFFF; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 18px; box-shadow: 0 14px 32px rgba(11, 77, 156, 0.22); margin-bottom: 22px;">
            <div>
                <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.12);padding:4px 12px;border-radius:999px;font-size:11px;font-weight:700;letter-spacing:.05em;margin-bottom:10px;">
                    <span style="width:7px;height:7px;border-radius:50%;background:#22C55E;display:inline-block;"></span>
                    PORTAL REDAKSI ANALISAPOST • <?php echo esc_html( date_i18n( 'l, j F Y' ) ); ?>
                </div>
                <h2 style="margin:0;font-size:24px;font-weight:800;color:#FFFFFF;line-height:1.25;">
                    <?php echo esc_html( $greeting . ', ' . $user->display_name ); ?>
                </h2>
                <p style="margin:6px 0 0;font-size:13px;color:#CBD5E1;">
                    Kelola naskah berita, atur kategori &amp; wilayah regional, serta publikasikan berita terbaru langsung ke portal AnalisaPost.
                </p>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                <a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>" style="background:#DC2626;color:#FFFFFF;font-weight:800;font-size:13px;padding:12px 20px;border-radius:11px;text-decoration:none;box-shadow:0 8px 20px rgba(220,38,38,.35);display:inline-flex;align-items:center;gap:7px;">
                    ✍️ Tulis Berita Baru
                </a>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" style="background:rgba(255,255,255,.14);color:#FFFFFF;font-weight:700;font-size:13px;padding:12px 18px;border-radius:11px;text-decoration:none;border:1px solid rgba(255,255,255,.22);">
                    🌐 Lihat Website
                </a>
            </div>
        </div>

        <!-- 4 KARTU STATISTIK -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px;">
            <div style="background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(15,23,42,.03);">
                <span style="font-size:11px;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;">Berita Tayang</span>
                <div style="font-size:28px;font-weight:800;color:#0B4D9C;margin-top:6px;"><?php echo esc_html( number_format_i18n( $pub_count ) ); ?></div>
                <span style="font-size:11px;color:#94A3B8;">Artikel terpublikasi</span>
            </div>
            <div style="background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(15,23,42,.03);">
                <span style="font-size:11px;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;">Draf Tersimpan</span>
                <div style="font-size:28px;font-weight:800;color:#D97706;margin-top:6px;"><?php echo esc_html( number_format_i18n( $draft_cnt ) ); ?></div>
                <span style="font-size:11px;color:#94A3B8;">Menunggu diselesaikan</span>
            </div>
            <div style="background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(15,23,42,.03);">
                <span style="font-size:11px;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;">Tulisan Anda</span>
                <div style="font-size:28px;font-weight:800;color:#DC2626;margin-top:6px;"><?php echo esc_html( number_format_i18n( $my_count ) ); ?></div>
                <span style="font-size:11px;color:#94A3B8;">Berita atas nama Anda</span>
            </div>
            <div style="background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:18px 20px;box-shadow:0 2px 8px rgba(15,23,42,.03);">
                <span style="font-size:11px;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;">Total Pembaca</span>
                <div style="font-size:28px;font-weight:800;color:#059669;margin-top:6px;"><?php echo esc_html( number_format_i18n( $total_views ) ); ?></div>
                <span style="font-size:11px;color:#94A3B8;">Akumulasi tayangan</span>
            </div>
        </div>

        <!-- 2 KOLOM: DAFTAR BERITA TERBARU + PANDUAN CEPAT -->
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start;">

            <!-- DAFTAR BERITA TERBARU -->
            <div style="background:#fff;border:1px solid #E2E8F0;border-radius:16px;overflow:hidden;box-shadow:0 4px 14px rgba(15,23,42,.04);">
                <div style="padding:16px 20px;border-bottom:1px solid #E2E8F0;display:flex;align-items:center;justify-content:space-between;">
                    <h3 style="margin:0;font-size:15px;font-weight:800;color:#0F172A;">📰 Berita Terbaru</h3>
                    <a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>" style="font-size:12px;font-weight:700;color:#0B4D9C;text-decoration:none;">Lihat Semua Berita →</a>
                </div>
                <div style="padding:8px 20px 14px;">
                    <?php if ( ! empty( $recent_posts ) ) : ?>
                        <?php foreach ( $recent_posts as $rp ) :
                            $cats     = get_the_category( $rp->ID );
                            $cat_name = ! empty( $cats ) ? $cats[0]->name : 'Umum';
                            $status   = $rp->post_status;
                            $st_bg    = ( $status === 'publish' ) ? '#DCFCE7' : '#FEF3C7';
                            $st_col   = ( $status === 'publish' ) ? '#166534' : '#92400E';
                            $st_lbl   = ( $status === 'publish' ) ? 'Tayang' : ( $status === 'draft' ? 'Draf' : ucfirst( $status ) );
                            $views    = analisapost_get_post_views( (int) $rp->ID );
                            $edit_url = get_edit_post_link( (int) $rp->ID );
                        ?>
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid #F1F5F9;">
                                <div style="min-width:0;flex:1;">
                                    <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">
                                        <span style="background:<?php echo esc_attr( $st_bg ); ?>;color:<?php echo esc_attr( $st_col ); ?>;font-size:10px;font-weight:800;padding:2px 8px;border-radius:999px;"><?php echo esc_html( $st_lbl ); ?></span>
                                        <span style="font-size:10.5px;font-weight:700;color:#DC2626;text-transform:uppercase;"><?php echo esc_html( $cat_name ); ?></span>
                                        <span style="font-size:11px;color:#94A3B8;">• <?php echo esc_html( get_the_date( 'j M Y, H:i', $rp->ID ) ); ?></span>
                                    </div>
                                    <a href="<?php echo esc_url( $edit_url ?: '#' ); ?>" style="font-size:13.5px;font-weight:700;color:#0F172A;text-decoration:none;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                        <?php echo esc_html( $rp->post_title ?: '(Tanpa Judul)' ); ?>
                                    </a>
                                </div>
                                <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                                    <span style="font-size:11px;color:#64748B;">👁 <?php echo esc_html( $views ); ?></span>
                                    <?php if ( $edit_url ) : ?>
                                        <a href="<?php echo esc_url( $edit_url ); ?>" style="background:#EFF6FF;color:#0B4D9C;font-size:11px;font-weight:700;padding:5px 10px;border-radius:7px;text-decoration:none;">Sunting</a>
                                    <?php endif; ?>
                                    <?php if ( $status === 'publish' ) : ?>
                                        <a href="<?php echo esc_url( get_permalink( $rp->ID ) ); ?>" target="_blank" style="background:#F1F5F9;color:#334155;font-size:11px;font-weight:700;padding:5px 10px;border-radius:7px;text-decoration:none;">Buka</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p style="font-size:13px;color:#64748B;padding:20px 0;text-align:center;">Belum ada berita. Klik tombol <strong>Tulis Berita Baru</strong> untuk mulai menerbitkan.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- KOLOM KANAN: AKSES CEPAT & CHECKLIST PUBLISH -->
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="background:#fff;border:1px solid #E2E8F0;border-radius:16px;padding:18px 20px;box-shadow:0 4px 14px rgba(15,23,42,.04);">
                    <h3 style="margin:0 0 12px;font-size:14px;font-weight:800;color:#0F172A;">⚡ Akses Cepat Redaksi</h3>
                    <div style="display:grid;gap:8px;">
                        <a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>" style="display:block;padding:10px 14px;background:#0B4D9C;color:#fff;border-radius:10px;font-size:12.5px;font-weight:700;text-decoration:none;">✍️ Tulis &amp; Terbitkan Berita</a>
                        <a href="<?php echo esc_url( admin_url( 'edit.php?post_status=draft' ) ); ?>" style="display:block;padding:10px 14px;background:#F8FAFC;color:#0F172A;border:1px solid #E2E8F0;border-radius:10px;font-size:12.5px;font-weight:700;text-decoration:none;">📝 Lanjutkan Draf Berita</a>
                        <a href="<?php echo esc_url( admin_url( 'upload.php' ) ); ?>" style="display:block;padding:10px 14px;background:#F8FAFC;color:#0F172A;border:1px solid #E2E8F0;border-radius:10px;font-size:12.5px;font-weight:700;text-decoration:none;">🖼️ Pustaka Foto &amp; Media</a>
                        <a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=regional' ) ); ?>" style="display:block;padding:10px 14px;background:#F8FAFC;color:#0F172A;border:1px solid #E2E8F0;border-radius:10px;font-size:12.5px;font-weight:700;text-decoration:none;">📍 Kelola Kanal Regional</a>
                        <a href="<?php echo esc_url( admin_url( 'profile.php' ) ); ?>" style="display:block;padding:10px 14px;background:#F8FAFC;color:#0F172A;border:1px solid #E2E8F0;border-radius:10px;font-size:12.5px;font-weight:700;text-decoration:none;">👤 Edit Profil Penulis</a>
                    </div>
                </div>

                <div style="background:#FFFBEB;border:1px solid #FDE68A;border-radius:16px;padding:18px 20px;">
                    <h3 style="margin:0 0 10px;font-size:13.5px;font-weight:800;color:#92400E;">✅ Checklist Sebelum Publish</h3>
                    <ul style="margin:0;padding-left:18px;font-size:12px;color:#78350F;line-height:1.8;">
                        <li>Pilih <strong>Kategori</strong> &amp; <strong>Subkategori</strong> yang tepat.</li>
                        <li>Tandai wilayah <strong>Regional</strong> jika liputan daerah.</li>
                        <li>Pasang <strong>Gambar Unggulan</strong> (rasio landscape 16:9).</li>
                        <li>Centang <strong>Jadikan Headline</strong> di panel kanan jika ingin tampil di kotak Headline utama.</li>
                        <li>Tambahkan <strong>Tag</strong> topik &amp; nama tokoh untuk SEO.</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
    <style>
        @media (max-width: 960px) {
            #ap-newsroom-dashboard > div:last-child { grid-template-columns: 1fr !important; }
        }
    </style>
    <?php
} );
