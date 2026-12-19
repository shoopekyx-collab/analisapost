<?php
/**
 * Aplikasi Ruang Redaksi Mandiri AnalisaPost (/ruang-redaksi/)
 * 100% Standalone Front-End Newsroom CMS — Zero /wp-admin/, Zero Gutenberg, Zero WordPress branding.
 * Fitur:
 * - Beranda Statistik & Daftar Berita Terbaru
 * - Kelola Berita (Filter Status/Kategori, Pencarian, Publish/Draf Cepat, Hapus)
 * - Editor Berita Modern (Rich-Text Quill + Upload Foto Inline + Gambar Unggulan + Kategori/Subkategori + Regional + Tag + Headline + Video)
 * - Pustaka Foto (Upload & Salin URL)
 * - Profil Penulis & Ganti Kata Sandi
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function analisapost_get_newsroom_url( array $args = array() ): string {
    $base = home_url( '/ruang-redaksi/' );
    if ( ! empty( $args ) ) {
        return add_query_arg( $args, $base );
    }
    return $base;
}

// =========================================================================
// 1. ROUTER & PENANGANAN AKSI (/ruang-redaksi/ atau /?ruang=redaksi)
// =========================================================================
function analisapost_handle_newsroom_route(): void {
    $req_path  = trim( (string) parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' );
    $home_path = trim( (string) parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
    if ( $home_path !== '' && str_starts_with( $req_path, $home_path ) ) {
        $req_path = trim( substr( $req_path, strlen( $home_path ) ), '/' );
    }

    $is_newsroom = ( $req_path === 'ruang-redaksi' ) || ( isset( $_GET['ruang'] ) && $_GET['ruang'] === 'redaksi' );
    if ( ! $is_newsroom ) {
        return;
    }

    // Wajib login; jika belum login arahkan ke /login-redaksi/
    if ( ! is_user_logged_in() ) {
        wp_safe_redirect( analisapost_get_custom_login_url() );
        exit;
    }

    // Pastikan user minimal punya hak akses menulis berita
    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_safe_redirect( home_url( '/' ) );
        exit;
    }

    // Endpoint Upload Foto Inline untuk Editor (JSON — tanpa wp-admin/admin-ajax.php!)
    if ( isset( $_GET['aksi'] ) && $_GET['aksi'] === 'upload_foto' && ( $_SERVER['REQUEST_METHOD'] ?? '' ) === 'POST' ) {
        analisapost_newsroom_handle_inline_upload();
        exit;
    }

    $flash_ok  = '';
    $flash_err = '';

    // Tangani Flash Message dari redirect
    if ( isset( $_GET['msg'] ) ) {
        $code = sanitize_key( (string) $_GET['msg'] );
        $messages = array(
            'published' => 'Berita berhasil dipublikasikan dan langsung tayang di website AnalisaPost!',
            'draft'     => 'Berita berhasil disimpan sebagai Draf.',
            'deleted'   => 'Berita telah dipindahkan ke tempat sampah.',
            'status_ok' => 'Status berita berhasil diperbarui.',
            'media_ok'  => 'Foto berhasil diunggah ke Pustaka Foto.',
            'profil_ok' => 'Profil penulis Anda berhasil diperbarui.',
        );
        if ( isset( $messages[ $code ] ) ) {
            $flash_ok = $messages[ $code ];
        }
    }

    // Tangani Aksi POST Form (Simpan/Publish Berita, Hapus, Toggle Status, Upload Media, Simpan Profil)
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) === 'POST' ) {
        $action = isset( $_POST['ap_nr_action'] ) ? sanitize_key( (string) $_POST['ap_nr_action'] ) : '';

        if ( $action === 'save_post' ) {
            $res = analisapost_newsroom_process_save_post();
            if ( $res['ok'] ) {
                wp_safe_redirect( analisapost_get_newsroom_url( array(
                    'tab' => 'tulis',
                    'id'  => $res['post_id'],
                    'msg' => $res['status'] === 'publish' ? 'published' : 'draft',
                ) ) );
                exit;
            }
            $flash_err = $res['error'];
        } elseif ( $action === 'delete_post' ) {
            $res = analisapost_newsroom_process_delete_post();
            if ( $res['ok'] ) {
                wp_safe_redirect( analisapost_get_newsroom_url( array( 'tab' => 'berita', 'msg' => 'deleted' ) ) );
                exit;
            }
            $flash_err = $res['error'];
        } elseif ( $action === 'toggle_status' ) {
            $res = analisapost_newsroom_process_toggle_status();
            if ( $res['ok'] ) {
                wp_safe_redirect( analisapost_get_newsroom_url( array( 'tab' => 'berita', 'msg' => 'status_ok' ) ) );
                exit;
            }
            $flash_err = $res['error'];
        } elseif ( $action === 'upload_media' ) {
            $res = analisapost_newsroom_process_media_upload();
            if ( $res['ok'] ) {
                wp_safe_redirect( analisapost_get_newsroom_url( array( 'tab' => 'media', 'msg' => 'media_ok' ) ) );
                exit;
            }
            $flash_err = $res['error'];
        } elseif ( $action === 'save_profile' ) {
            $res = analisapost_newsroom_process_save_profile();
            if ( $res['ok'] ) {
                wp_safe_redirect( analisapost_get_newsroom_url( array( 'tab' => 'profil', 'msg' => 'profil_ok' ) ) );
                exit;
            }
            $flash_err = $res['error'];
        }
    }

    $tab = isset( $_GET['tab'] ) ? sanitize_key( (string) $_GET['tab'] ) : 'beranda';
    if ( ! in_array( $tab, array( 'beranda', 'berita', 'tulis', 'media', 'profil' ), true ) ) {
        $tab = 'beranda';
    }

    status_header( 200 );
    nocache_headers();
    analisapost_render_newsroom_app( $tab, $flash_ok, $flash_err );
    exit;
}
add_action( 'init', 'analisapost_handle_newsroom_route', 2 );

// =========================================================================
// 2. HANDLER BACKEND AMAN (SAVE POST, DELETE, UPLOAD, PROFIL)
// =========================================================================
function analisapost_newsroom_validate_image_file( array $file ): ?string {
    if ( empty( $file['name'] ) || (int) ( $file['error'] ?? UPLOAD_ERR_NO_FILE ) !== UPLOAD_ERR_OK ) {
        return 'File gagal diunggah. Pastikan ukuran file tidak melebihi batas server.';
    }
    $allowed_mimes = array( 'image/jpeg', 'image/png', 'image/webp', 'image/gif' );
    $check = wp_check_filetype_and_ext( (string) $file['tmp_name'], (string) $file['name'] );
    $mime  = (string) ( $check['type'] ?? '' );
    if ( ! in_array( $mime, $allowed_mimes, true ) ) {
        return 'Format foto harus JPG, PNG, WebP, atau GIF.';
    }
    if ( (int) ( $file['size'] ?? 0 ) > 8 * 1024 * 1024 ) {
        return 'Ukuran foto maksimal 8 MB.';
    }
    return null;
}

function analisapost_newsroom_handle_inline_upload(): void {
    header( 'Content-Type: application/json; charset=utf-8' );
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( (string) $_POST['nonce'], 'ap_nr_inline_upload' ) ) {
        echo wp_json_encode( array( 'ok' => false, 'error' => 'Sesi keamanan tidak valid.' ) );
        return;
    }
    if ( ! current_user_can( 'upload_files' ) || empty( $_FILES['foto'] ) ) {
        echo wp_json_encode( array( 'ok' => false, 'error' => 'Tidak ada file foto atau izin tidak mencukupi.' ) );
        return;
    }
    $err = analisapost_newsroom_validate_image_file( $_FILES['foto'] );
    if ( $err !== null ) {
        echo wp_json_encode( array( 'ok' => false, 'error' => $err ) );
        return;
    }
    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $att_id = media_handle_upload( 'foto', 0 );
    if ( is_wp_error( $att_id ) ) {
        echo wp_json_encode( array( 'ok' => false, 'error' => $att_id->get_error_message() ) );
        return;
    }
    $url = wp_get_attachment_image_url( (int) $att_id, 'large' ) ?: wp_get_attachment_url( (int) $att_id );
    echo wp_json_encode( array( 'ok' => true, 'url' => $url, 'id' => (int) $att_id ) );
}

function analisapost_newsroom_process_save_post(): array {
    if ( ! isset( $_POST['ap_nr_nonce'] ) || ! wp_verify_nonce( (string) $_POST['ap_nr_nonce'], 'ap_nr_save_post' ) ) {
        return array( 'ok' => false, 'error' => 'Sesi keamanan kedaluwarsa. Silakan coba simpan kembali.' );
    }

    $post_id = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;
    if ( $post_id > 0 && ! current_user_can( 'edit_post', $post_id ) ) {
        return array( 'ok' => false, 'error' => 'Anda tidak memiliki izin menyunting berita ini.' );
    }

    $title   = sanitize_text_field( wp_unslash( (string) ( $_POST['post_title'] ?? '' ) ) );
    $content = wp_kses_post( wp_unslash( (string) ( $_POST['post_content'] ?? '' ) ) );
    $excerpt = sanitize_textarea_field( wp_unslash( (string) ( $_POST['post_excerpt'] ?? '' ) ) );
    $intent  = sanitize_key( (string) ( $_POST['submit_status'] ?? 'draft' ) );

    if ( $title === '' ) {
        return array( 'ok' => false, 'error' => 'Judul berita wajib diisi.' );
    }

    $target_status = 'draft';
    if ( $intent === 'publish' ) {
        $target_status = current_user_can( 'publish_posts' ) ? 'publish' : 'pending';
    }

    $post_data = array(
        'post_type'    => 'post',
        'post_title'   => $title,
        'post_content' => $content,
        'post_excerpt' => $excerpt,
        'post_status'  => $target_status,
    );

    if ( $post_id > 0 ) {
        $post_data['ID'] = $post_id;
        $saved_id = wp_update_post( $post_data, true );
    } else {
        $post_data['post_author'] = get_current_user_id();
        $saved_id = wp_insert_post( $post_data, true );
    }

    if ( is_wp_error( $saved_id ) ) {
        return array( 'ok' => false, 'error' => $saved_id->get_error_message() );
    }
    $saved_id = (int) $saved_id;

    // Kategori & Subkategori
    $cat_ids = array();
    if ( ! empty( $_POST['post_categories'] ) && is_array( $_POST['post_categories'] ) ) {
        $cat_ids = array_values( array_filter( array_map( 'intval', $_POST['post_categories'] ) ) );
    }
    if ( empty( $cat_ids ) ) {
        $default_cat = (int) get_option( 'default_category', 1 );
        $cat_ids = array( $default_cat );
    }
    wp_set_post_categories( $saved_id, $cat_ids );

    // Regional
    $reg_ids = array();
    if ( ! empty( $_POST['post_regionals'] ) && is_array( $_POST['post_regionals'] ) ) {
        $reg_ids = array_values( array_filter( array_map( 'intval', $_POST['post_regionals'] ) ) );
    }
    wp_set_object_terms( $saved_id, $reg_ids, 'regional' );

    // Tag Berita
    $tags_raw = sanitize_text_field( wp_unslash( (string) ( $_POST['post_tags'] ?? '' ) ) );
    wp_set_post_tags( $saved_id, $tags_raw, false );

    // Meta Headline & Video
    $is_headline = ! empty( $_POST['is_headline'] ) ? '1' : '0';
    update_post_meta( $saved_id, '_analisapost_headline', $is_headline );
    update_post_meta( $saved_id, '_analisapost_video_url', esc_url_raw( (string) ( $_POST['video_url'] ?? '' ) ) );
    update_post_meta( $saved_id, '_analisapost_video_duration', sanitize_text_field( (string) ( $_POST['video_duration'] ?? '' ) ) );

    // Hapus Gambar Unggulan jika diminta
    if ( ! empty( $_POST['remove_featured'] ) ) {
        delete_post_thumbnail( $saved_id );
    }

    // Upload Gambar Unggulan Baru jika dipilih
    if ( ! empty( $_FILES['featured_image']['name'] ) && current_user_can( 'upload_files' ) ) {
        $img_err = analisapost_newsroom_validate_image_file( $_FILES['featured_image'] );
        if ( $img_err === null ) {
            require_once ABSPATH . 'wp-admin/includes/image.php';
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/media.php';

            $thumb_id = media_handle_upload( 'featured_image', $saved_id );
            if ( ! is_wp_error( $thumb_id ) && $thumb_id > 0 ) {
                set_post_thumbnail( $saved_id, (int) $thumb_id );
                $caption = sanitize_text_field( wp_unslash( (string) ( $_POST['featured_caption'] ?? '' ) ) );
                if ( $caption !== '' ) {
                    wp_update_post( array( 'ID' => (int) $thumb_id, 'post_excerpt' => $caption ) );
                }
            }
        }
    } elseif ( has_post_thumbnail( $saved_id ) && isset( $_POST['featured_caption'] ) ) {
        $existing_thumb_id = (int) get_post_thumbnail_id( $saved_id );
        if ( $existing_thumb_id > 0 ) {
            $caption = sanitize_text_field( wp_unslash( (string) $_POST['featured_caption'] ) );
            wp_update_post( array( 'ID' => $existing_thumb_id, 'post_excerpt' => $caption ) );
        }
    }

    return array( 'ok' => true, 'post_id' => $saved_id, 'status' => $target_status );
}

function analisapost_newsroom_process_delete_post(): array {
    if ( ! isset( $_POST['ap_nr_nonce'] ) || ! wp_verify_nonce( (string) $_POST['ap_nr_nonce'], 'ap_nr_manage_post' ) ) {
        return array( 'ok' => false, 'error' => 'Sesi keamanan tidak valid.' );
    }
    $pid = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;
    if ( $pid <= 0 || ! current_user_can( 'delete_post', $pid ) ) {
        return array( 'ok' => false, 'error' => 'Anda tidak memiliki izin menghapus berita ini.' );
    }
    wp_trash_post( $pid );
    return array( 'ok' => true );
}

function analisapost_newsroom_process_toggle_status(): array {
    if ( ! isset( $_POST['ap_nr_nonce'] ) || ! wp_verify_nonce( (string) $_POST['ap_nr_nonce'], 'ap_nr_manage_post' ) ) {
        return array( 'ok' => false, 'error' => 'Sesi keamanan tidak valid.' );
    }
    $pid = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;
    if ( $pid <= 0 || ! current_user_can( 'edit_post', $pid ) || ! current_user_can( 'publish_posts' ) ) {
        return array( 'ok' => false, 'error' => 'Anda tidak memiliki izin mengubah status berita ini.' );
    }
    $curr = get_post_status( $pid );
    $next = ( $curr === 'publish' ) ? 'draft' : 'publish';
    wp_update_post( array( 'ID' => $pid, 'post_status' => $next ) );
    return array( 'ok' => true );
}

function analisapost_newsroom_process_media_upload(): array {
    if ( ! isset( $_POST['ap_nr_nonce'] ) || ! wp_verify_nonce( (string) $_POST['ap_nr_nonce'], 'ap_nr_upload_media' ) ) {
        return array( 'ok' => false, 'error' => 'Sesi keamanan tidak valid.' );
    }
    if ( ! current_user_can( 'upload_files' ) || empty( $_FILES['media_file']['name'] ) ) {
        return array( 'ok' => false, 'error' => 'Pilih file foto terlebih dahulu.' );
    }
    $err = analisapost_newsroom_validate_image_file( $_FILES['media_file'] );
    if ( $err !== null ) {
        return array( 'ok' => false, 'error' => $err );
    }
    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $att_id = media_handle_upload( 'media_file', 0 );
    if ( is_wp_error( $att_id ) ) {
        return array( 'ok' => false, 'error' => $att_id->get_error_message() );
    }
    $caption = sanitize_text_field( wp_unslash( (string) ( $_POST['media_caption'] ?? '' ) ) );
    if ( $caption !== '' ) {
        wp_update_post( array( 'ID' => (int) $att_id, 'post_excerpt' => $caption ) );
    }
    return array( 'ok' => true );
}

function analisapost_newsroom_process_save_profile(): array {
    if ( ! isset( $_POST['ap_nr_nonce'] ) || ! wp_verify_nonce( (string) $_POST['ap_nr_nonce'], 'ap_nr_save_profile' ) ) {
        return array( 'ok' => false, 'error' => 'Sesi keamanan tidak valid.' );
    }
    $uid          = get_current_user_id();
    $display_name = sanitize_text_field( wp_unslash( (string) ( $_POST['display_name'] ?? '' ) ) );
    $email        = sanitize_email( (string) ( $_POST['user_email'] ?? '' ) );
    $bio          = sanitize_textarea_field( wp_unslash( (string) ( $_POST['description'] ?? '' ) ) );
    $new_pass     = (string) ( $_POST['new_password'] ?? '' );

    if ( $display_name === '' || ! is_email( $email ) ) {
        return array( 'ok' => false, 'error' => 'Nama tampilan dan email valid wajib diisi.' );
    }

    $update = array(
        'ID'           => $uid,
        'display_name' => $display_name,
        'user_email'   => $email,
        'description'  => $bio,
    );
    if ( $new_pass !== '' ) {
        if ( strlen( $new_pass ) < 6 ) {
            return array( 'ok' => false, 'error' => 'Kata sandi baru minimal 6 karakter.' );
        }
        $update['user_pass'] = $new_pass;
    }

    $res = wp_update_user( $update );
    if ( is_wp_error( $res ) ) {
        return array( 'ok' => false, 'error' => $res->get_error_message() );
    }

    update_user_meta( $uid, 'ap_jabatan', sanitize_text_field( wp_unslash( (string) ( $_POST['ap_jabatan'] ?? '' ) ) ) );
    update_user_meta( $uid, 'ap_wilayah', sanitize_text_field( wp_unslash( (string) ( $_POST['ap_wilayah'] ?? '' ) ) ) );
    update_user_meta( $uid, 'ap_instagram', esc_url_raw( (string) ( $_POST['ap_instagram'] ?? '' ) ) );
    update_user_meta( $uid, 'ap_twitter', esc_url_raw( (string) ( $_POST['ap_twitter'] ?? '' ) ) );
    update_user_meta( $uid, 'ap_linkedin', esc_url_raw( (string) ( $_POST['ap_linkedin'] ?? '' ) ) );

    return array( 'ok' => true );
}

// =========================================================================
// 3. RENDER UI APLIKASI RUANG REDAKSI (100% STANDALONE WHITE-LABEL)
// =========================================================================
function analisapost_render_newsroom_app( string $tab, string $flash_ok, string $flash_err ): void {
    $user       = wp_get_current_user();
    $uid        = (int) $user->ID;
    $is_admin   = current_user_can( 'manage_options' );
    $jabatan    = (string) get_user_meta( $uid, 'ap_jabatan', true ) ?: ( $is_admin ? 'Administrator Sistem' : 'Redaktur AnalisaPost' );
    $slogan     = analisapost_get_option( 'slogan', 'Simple and Independent' );
    $logout_url = analisapost_get_custom_login_url( array(
        'aksi'     => 'keluar',
        '_apnonce' => wp_create_nonce( 'ap_redaksi_logout' ),
    ) );

    $tab_titles = array(
        'beranda' => 'Beranda Redaksi',
        'berita'  => 'Kelola Berita',
        'tulis'   => isset( $_GET['id'] ) ? 'Sunting Berita' : 'Tulis Berita Baru',
        'media'   => 'Pustaka Foto',
        'profil'  => 'Profil Penulis',
    );
    $page_title = $tab_titles[ $tab ] ?? 'Ruang Redaksi';
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="robots" content="noindex, nofollow">
        <title><?php echo esc_html( $page_title ); ?> — Ruang Redaksi AnalisaPost</title>
        <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( analisapost_get_favicon_url() ); ?>">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <?php if ( $tab === 'tulis' ) : ?>
            <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
        <?php endif; ?>
        <style>
            body { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
            .ql-toolbar.ql-snow { border-radius: 12px 12px 0 0; border-color: #CBD5E1; background: #F8FAFC; }
            .ql-container.ql-snow { border-radius: 0 0 12px 12px; border-color: #CBD5E1; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; min-height: 360px; background: #FFFFFF; }
            .ql-editor { min-height: 360px; line-height: 1.75; color: #0F172A; }
            .ql-editor p { margin-bottom: 0.75rem; }
        </style>
    </head>
    <body class="bg-slate-100 text-slate-900 antialiased min-h-screen flex flex-col lg:flex-row">

        <!-- SIDEBAR KIRI DESKTOP & DRAWER MOBILE -->
        <aside id="nr-sidebar" class="hidden lg:flex lg:flex-col w-64 bg-[#0F172A] text-slate-200 shrink-0 lg:sticky lg:top-0 lg:h-screen z-40">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <a href="<?php echo esc_url( analisapost_get_newsroom_url() ); ?>" class="block">
                    <div class="flex items-center gap-1.5">
                        <span class="text-2xl font-extrabold tracking-tight"><span class="text-white">Analisa</span><span class="text-[#EF4444]">Post</span></span>
                        <span class="bg-[#DC2626] text-white text-[9px] font-black px-1.5 py-0.5 rounded uppercase">CMS</span>
                    </div>
                    <span class="text-[10px] font-bold tracking-widest uppercase text-slate-400 block mt-0.5">Ruang Redaksi</span>
                </a>
                <button type="button" onclick="document.getElementById('nr-sidebar').classList.add('hidden')" class="lg:hidden text-slate-400 hover:text-white text-xl font-bold px-2">&times;</button>
            </div>

            <!-- Tombol Tulis Berita Menonjol -->
            <div class="p-4">
                <a href="<?php echo esc_url( analisapost_get_newsroom_url( array( 'tab' => 'tulis' ) ) ); ?>" class="flex items-center justify-center gap-2 w-full py-2.5 px-4 bg-[#DC2626] hover:bg-[#B91C1C] text-white font-extrabold text-xs rounded-xl shadow-lg transition">
                    <span>✍️</span>
                    <span>Tulis Berita Baru</span>
                </a>
            </div>

            <!-- Navigasi Utama -->
            <nav class="flex-1 px-3 space-y-1 text-xs font-bold overflow-y-auto">
                <?php
                $nav_links = array(
                    'beranda' => array( 'icon' => '📊', 'label' => 'Beranda Redaksi' ),
                    'berita'  => array( 'icon' => '📰', 'label' => 'Kelola Berita' ),
                    'tulis'   => array( 'icon' => '📝', 'label' => 'Editor Berita' ),
                    'media'   => array( 'icon' => '🖼️', 'label' => 'Pustaka Foto' ),
                    'profil'  => array( 'icon' => '👤', 'label' => 'Profil Penulis' ),
                );
                foreach ( $nav_links as $k => $item ) :
                    $active = ( $tab === $k );
                ?>
                    <a href="<?php echo esc_url( analisapost_get_newsroom_url( $k === 'beranda' ? array() : array( 'tab' => $k ) ) ); ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?php echo $active ? 'bg-[#0B4D9C] text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white'; ?>">
                        <span class="text-sm"><?php echo $item['icon']; ?></span>
                        <span><?php echo esc_html( $item['label'] ); ?></span>
                    </a>
                <?php endforeach; ?>

                <div class="pt-4 mt-4 border-t border-slate-800 space-y-1">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        <span class="text-sm">🌐</span>
                        <span>Lihat Website</span>
                    </a>
                    <?php if ( $is_admin ) : ?>
                        <a href="<?php echo esc_url( admin_url() ); ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-amber-300 hover:bg-slate-800 transition">
                            <span class="text-sm">⚙️</span>
                            <span>Panel Administrator</span>
                        </a>
                    <?php endif; ?>
                </div>
            </nav>

            <!-- Info Akun & Keluar -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/60">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-full overflow-hidden border-2 border-[#0B4D9C] shrink-0 bg-slate-800">
                        <?php echo get_avatar( $uid, 48, '', $user->display_name, array( 'class' => 'w-full h-full object-cover' ) ); ?>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-white truncate"><?php echo esc_html( $user->display_name ); ?></p>
                        <p class="text-[10px] text-slate-400 truncate"><?php echo esc_html( $jabatan ); ?></p>
                    </div>
                </div>
                <a href="<?php echo esc_url( $logout_url ); ?>" class="block w-full text-center py-2 bg-slate-800 hover:bg-[#DC2626] text-slate-200 hover:text-white rounded-lg text-xs font-bold transition">
                    Keluar dari Portal
                </a>
            </div>
        </aside>

        <!-- AREA KONTEN KANAN -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- TOP HEADER BAR -->
            <header class="bg-white border-b border-slate-200 px-4 md:px-8 py-3.5 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="var s=document.getElementById('nr-sidebar');s.classList.toggle('hidden');s.classList.toggle('fixed');s.classList.toggle('inset-y-0');s.classList.toggle('left-0');" class="lg:hidden p-2 rounded-lg bg-slate-100 text-[#0B4D9C] font-bold">
                        ☰
                    </button>
                    <div>
                        <h1 class="text-base md:text-lg font-extrabold text-slate-900 leading-tight"><?php echo esc_html( $page_title ); ?></h1>
                        <p class="text-[11px] text-slate-400 hidden sm:block"><?php echo esc_html( date_i18n( 'l, j F Y' ) ); ?> • AnalisaPost (<?php echo esc_html( $slogan ); ?>)</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <?php if ( $tab !== 'tulis' ) : ?>
                        <a href="<?php echo esc_url( analisapost_get_newsroom_url( array( 'tab' => 'tulis' ) ) ); ?>" class="bg-[#DC2626] hover:bg-[#0B4D9C] text-white text-xs font-bold px-3.5 py-2 rounded-lg transition shadow-xs">
                            + Tulis Berita
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-3 py-2 rounded-lg transition">
                        🌐 Website
                    </a>
                    <a href="<?php echo esc_url( $logout_url ); ?>" class="inline-flex items-center bg-red-50 hover:bg-[#DC2626] text-[#DC2626] hover:text-white text-xs font-bold px-3 py-2 rounded-lg transition">
                        Keluar
                    </a>
                </div>
            </header>

            <!-- MAIN BODY -->
            <main class="flex-1 p-4 md:p-8 max-w-7xl w-full mx-auto">

                <?php if ( $flash_ok !== '' ) : ?>
                    <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs md:text-sm font-bold flex items-center justify-between gap-3">
                        <span>✅ <?php echo esc_html( $flash_ok ); ?></span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 font-bold text-lg leading-none">&times;</button>
                    </div>
                <?php endif; ?>

                <?php if ( $flash_err !== '' ) : ?>
                    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs md:text-sm font-bold flex items-center justify-between gap-3">
                        <span>⚠️ <?php echo esc_html( $flash_err ); ?></span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-red-500 font-bold text-lg leading-none">&times;</button>
                    </div>
                <?php endif; ?>

                <?php
                if ( $tab === 'beranda' ) {
                    analisapost_nr_view_beranda( $user );
                } elseif ( $tab === 'berita' ) {
                    analisapost_nr_view_berita( $user );
                } elseif ( $tab === 'tulis' ) {
                    analisapost_nr_view_editor( $user );
                } elseif ( $tab === 'media' ) {
                    analisapost_nr_view_media();
                } elseif ( $tab === 'profil' ) {
                    analisapost_nr_view_profil( $user );
                }
                ?>

            </main>

            <footer class="px-6 py-4 border-t border-slate-200 bg-white text-[11px] text-slate-400 flex flex-wrap items-center justify-between gap-2">
                <span>© <?php echo esc_html( date( 'Y' ) ); ?> <strong class="text-[#0B4D9C]">AnalisaPost</strong> — PT Mata Analisa Media</span>
                <span>Sistem Manajemen Berita Redaksi v2.0</span>
            </footer>
        </div>

    </body>
    </html>
    <?php
}

// =========================================================================
// 4. VIEW: BERANDA REDAKSI
// =========================================================================
function analisapost_nr_view_beranda( \WP_User $user ): void {
    $hour     = (int) current_time( 'G' );
    $greeting = ( $hour < 11 ) ? 'Selamat Pagi' : ( ( $hour < 15 ) ? 'Selamat Siang' : ( ( $hour < 18 ) ? 'Selamat Sore' : 'Selamat Malam' ) );
    $counts   = wp_count_posts( 'post' );
    $pub_cnt  = (int) ( $counts->publish ?? 0 );
    $drf_cnt  = (int) ( $counts->draft ?? 0 );
    $my_cnt   = count_user_posts( (int) $user->ID, 'post', true );

    global $wpdb;
    $total_views = (int) $wpdb->get_var( "SELECT SUM(CAST(meta_value AS UNSIGNED)) FROM {$wpdb->postmeta} WHERE meta_key = 'analisapost_views'" );

    $recent = get_posts( array(
        'post_type'      => 'post',
        'post_status'    => array( 'publish', 'draft', 'pending' ),
        'posts_per_page' => 8,
    ) );
    ?>
    <!-- Banner Sambutan -->
    <div class="bg-gradient-to-r from-[#0F172A] via-[#0B4D9C] to-[#083B77] rounded-2xl p-6 md:p-8 text-white shadow-lg mb-7 flex flex-wrap items-center justify-between gap-5">
        <div>
            <span class="inline-flex items-center gap-2 bg-white/15 text-[11px] font-bold px-3 py-1 rounded-full mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                RUANG REDAKSI AKTIF
            </span>
            <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight"><?php echo esc_html( $greeting . ', ' . $user->display_name ); ?></h2>
            <p class="text-xs md:text-sm text-blue-100 mt-1.5 max-w-xl">Siap menerbitkan berita hari ini? Tulis naskah, unggah foto liputan, pilih kategori &amp; regional, lalu tayangkan dalam satu klik.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="<?php echo esc_url( analisapost_get_newsroom_url( array( 'tab' => 'tulis' ) ) ); ?>" class="bg-[#DC2626] hover:bg-red-700 text-white font-extrabold text-xs md:text-sm px-5 py-3 rounded-xl shadow-md transition">
                ✍️ Tulis Berita Baru
            </a>
            <a href="<?php echo esc_url( analisapost_get_newsroom_url( array( 'tab' => 'berita' ) ) ); ?>" class="bg-white/15 hover:bg-white/25 text-white font-bold text-xs md:text-sm px-5 py-3 rounded-xl border border-white/20 transition">
                📰 Daftar Berita
            </a>
        </div>
    </div>

    <!-- 4 Kartu Statistik -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Berita Tayang</span>
            <p class="text-3xl font-extrabold text-[#0B4D9C] mt-1.5"><?php echo esc_html( number_format_i18n( $pub_cnt ) ); ?></p>
            <span class="text-[11px] text-slate-400">Terpublikasi di portal</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Draf Tersimpan</span>
            <p class="text-3xl font-extrabold text-amber-600 mt-1.5"><?php echo esc_html( number_format_i18n( $drf_cnt ) ); ?></p>
            <span class="text-[11px] text-slate-400">Belum dipublikasikan</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Berita Anda</span>
            <p class="text-3xl font-extrabold text-[#DC2626] mt-1.5"><?php echo esc_html( number_format_i18n( $my_cnt ) ); ?></p>
            <span class="text-[11px] text-slate-400">Atas nama profil Anda</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
            <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Total Pembaca</span>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1.5"><?php echo esc_html( number_format_i18n( $total_views ) ); ?></p>
            <span class="text-[11px] text-slate-400">Akumulasi kunjungan berita</span>
        </div>
    </div>

    <!-- Berita Terbaru + Checklist Redaksi -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-extrabold text-sm text-slate-900">📰 Berita Terbaru</h3>
                <a href="<?php echo esc_url( analisapost_get_newsroom_url( array( 'tab' => 'berita' ) ) ); ?>" class="text-xs font-bold text-[#0B4D9C] hover:underline">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-slate-100">
                <?php if ( ! empty( $recent ) ) : foreach ( $recent as $rp ) :
                    $cats   = get_the_category( $rp->ID );
                    $cat    = ! empty( $cats ) ? $cats[0]->name : 'Umum';
                    $is_pub = ( $rp->post_status === 'publish' );
                    $is_hl  = get_post_meta( $rp->ID, '_analisapost_headline', true ) === '1';
                    $thumb  = get_the_post_thumbnail_url( $rp->ID, 'thumbnail' );
                    $edit_l = analisapost_get_newsroom_url( array( 'tab' => 'tulis', 'id' => $rp->ID ) );
                ?>
                    <div class="p-4 flex items-center gap-3.5 hover:bg-slate-50 transition">
                        <div class="w-16 h-12 rounded-lg overflow-hidden bg-slate-100 shrink-0">
                            <?php if ( $thumb ) : ?>
                                <img src="<?php echo esc_url( $thumb ); ?>" class="w-full h-full object-cover" alt="">
                            <?php else : ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-300 text-lg">📰</div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full <?php echo $is_pub ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800'; ?>">
                                    <?php echo $is_pub ? 'Tayang' : 'Draf'; ?>
                                </span>
                                <?php if ( $is_hl ) : ?>
                                    <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-red-100 text-[#DC2626]">HEADLINE</span>
                                <?php endif; ?>
                                <span class="text-[10px] font-bold text-[#0B4D9C] uppercase"><?php echo esc_html( $cat ); ?></span>
                                <span class="text-[10px] text-slate-400">• <?php echo esc_html( get_the_date( 'j M Y, H:i', $rp->ID ) ); ?></span>
                            </div>
                            <a href="<?php echo esc_url( $edit_l ); ?>" class="text-xs md:text-sm font-bold text-slate-900 hover:text-[#0B4D9C] block truncate">
                                <?php echo esc_html( $rp->post_title ?: '(Tanpa Judul)' ); ?>
                            </a>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="<?php echo esc_url( $edit_l ); ?>" class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-[#0B4D9C] text-[#0B4D9C] hover:text-white text-[11px] font-bold transition">Sunting</a>
                            <?php if ( $is_pub ) : ?>
                                <a href="<?php echo esc_url( get_permalink( $rp->ID ) ); ?>" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-bold transition">Lihat</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; else : ?>
                    <p class="p-8 text-center text-xs text-slate-400">Belum ada berita. Klik <strong>Tulis Berita Baru</strong> untuk memulai.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
                <h3 class="font-extrabold text-sm text-amber-900 mb-3">✅ Standar Redaksi Sebelum Publish</h3>
                <ul class="space-y-2 text-xs text-amber-900/90 leading-relaxed list-disc pl-4">
                    <li>Pastikan judul informatif, padat, dan sesuai fakta.</li>
                    <li>Pilih <strong>Kategori</strong> &amp; <strong>Subkategori</strong> yang tepat.</li>
                    <li>Tandai <strong>Regional</strong> apabila merupakan berita daerah.</li>
                    <li>Unggah <strong>Gambar Unggulan</strong> berkualitas baik (landscape 16:9).</li>
                    <li>Centang <strong>HEADLINE</strong> untuk menempatkan di sorotan utama beranda.</li>
                </ul>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-2xs">
                <h3 class="font-extrabold text-sm text-slate-900 mb-3">⚡ Pintasan Kerja</h3>
                <div class="space-y-2 text-xs font-bold">
                    <a href="<?php echo esc_url( analisapost_get_newsroom_url( array( 'tab' => 'berita', 'status' => 'draft' ) ) ); ?>" class="block px-3.5 py-2.5 rounded-xl bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-[#0B4D9C] transition">📝 Lihat Semua Draf Berita</a>
                    <a href="<?php echo esc_url( analisapost_get_newsroom_url( array( 'tab' => 'media' ) ) ); ?>" class="block px-3.5 py-2.5 rounded-xl bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-[#0B4D9C] transition">🖼️ Upload ke Pustaka Foto</a>
                    <a href="<?php echo esc_url( analisapost_get_newsroom_url( array( 'tab' => 'profil' ) ) ); ?>" class="block px-3.5 py-2.5 rounded-xl bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-[#0B4D9C] transition">👤 Lengkapi Profil Penulis</a>
                </div>
            </div>
        </div>
    </div>
    <?php
}

// =========================================================================
// 5. VIEW: KELOLA BERITA (FILTER, CARI, PUBLISH/DRAF, HAPUS)
// =========================================================================
function analisapost_nr_view_berita( \WP_User $user ): void {
    $status_filter = isset( $_GET['status'] ) ? sanitize_key( (string) $_GET['status'] ) : 'all';
    $cat_filter    = isset( $_GET['kat'] ) ? (int) $_GET['kat'] : 0;
    $search_q      = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['q'] ) ) : '';
    $paged         = max( 1, isset( $_GET['hal'] ) ? (int) $_GET['hal'] : 1 );

    $query_args = array(
        'post_type'      => 'post',
        'post_status'    => ( $status_filter === 'all' ) ? array( 'publish', 'draft', 'pending' ) : $status_filter,
        'posts_per_page' => 15,
        'paged'          => $paged,
        's'              => $search_q,
    );
    if ( $cat_filter > 0 ) {
        $query_args['cat'] = $cat_filter;
    }
    if ( ! current_user_can( 'edit_others_posts' ) ) {
        $query_args['author'] = (int) $user->ID;
    }

    $q = new WP_Query( $query_args );
    $all_cats = get_categories( array( 'hide_empty' => false, 'parent' => 0 ) );
    ?>
    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-2xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
            <?php
            $status_tabs = array( 'all' => 'Semua', 'publish' => 'Tayang', 'draft' => 'Draf' );
            foreach ( $status_tabs as $st_k => $st_v ) :
                $act = ( $status_filter === $st_k );
            ?>
                <a href="<?php echo esc_url( analisapost_get_newsroom_url( array( 'tab' => 'berita', 'status' => $st_k, 'kat' => $cat_filter, 'q' => $search_q ) ) ); ?>"
                   class="px-3.5 py-1.5 rounded-lg transition <?php echo $act ? 'bg-[#0B4D9C] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'; ?>">
                    <?php echo esc_html( $st_v ); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <form method="get" action="<?php echo esc_url( analisapost_get_newsroom_url() ); ?>" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="tab" value="berita">
            <input type="hidden" name="status" value="<?php echo esc_attr( $status_filter ); ?>">
            <select name="kat" class="text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white text-slate-700">
                <option value="0">Semua Kategori</option>
                <?php foreach ( $all_cats as $c ) : ?>
                    <option value="<?php echo (int) $c->term_id; ?>" <?php selected( $cat_filter, (int) $c->term_id ); ?>><?php echo esc_html( $c->name ); ?></option>
                <?php endforeach; ?>
            </select>
            <input type="search" name="q" value="<?php echo esc_attr( $search_q ); ?>" placeholder="Cari judul berita..." class="text-xs border border-slate-300 rounded-lg px-3 py-2 w-48 focus:outline-none focus:border-[#0B4D9C]">
            <button type="submit" class="bg-[#0B4D9C] hover:bg-[#DC2626] text-white text-xs font-bold px-4 py-2 rounded-lg transition">Filter</button>
        </form>
    </div>

    <!-- Tabel Berita -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Berita</th>
                        <th class="py-3.5 px-4">Kategori &amp; Regional</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Pembaca</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post();
                        $pid    = (int) get_the_ID();
                        $cats   = get_the_category( $pid );
                        $regs   = get_the_terms( $pid, 'regional' );
                        $is_pub = ( get_post_status( $pid ) === 'publish' );
                        $is_hl  = get_post_meta( $pid, '_analisapost_headline', true ) === '1';
                        $thumb  = get_the_post_thumbnail_url( $pid, 'thumbnail' );
                        $edit_u = analisapost_get_newsroom_url( array( 'tab' => 'tulis', 'id' => $pid ) );
                    ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4 max-w-md">
                                <div class="flex items-center gap-3">
                                    <div class="w-14 h-10 rounded-lg overflow-hidden bg-slate-100 shrink-0">
                                        <?php if ( $thumb ) : ?><img src="<?php echo esc_url( $thumb ); ?>" class="w-full h-full object-cover" alt=""><?php endif; ?>
                                    </div>
                                    <div class="min-w-0">
                                        <a href="<?php echo esc_url( $edit_u ); ?>" class="font-bold text-slate-900 hover:text-[#0B4D9C] line-clamp-2 leading-snug">
                                            <?php echo esc_html( get_the_title() ?: '(Tanpa Judul)' ); ?>
                                        </a>
                                        <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-2">
                                            <span>✍️ <?php the_author(); ?></span>
                                            <span>•</span>
                                            <span><?php echo esc_html( get_the_date( 'j M Y, H:i' ) ); ?></span>
                                            <?php if ( $is_hl ) : ?><span class="text-[#DC2626] font-extrabold">★ HEADLINE</span><?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-1">
                                    <?php foreach ( array_slice( $cats, 0, 2 ) as $c ) : ?>
                                        <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0B4D9C] font-bold text-[10px]"><?php echo esc_html( $c->name ); ?></span>
                                    <?php endforeach; ?>
                                    <?php if ( ! empty( $regs ) && ! is_wp_error( $regs ) ) : foreach ( $regs as $r ) : ?>
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-bold text-[10px]">📍 <?php echo esc_html( $r->name ); ?></span>
                                    <?php endforeach; endif; ?>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full font-extrabold text-[10px] <?php echo $is_pub ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800'; ?>">
                                    <?php echo $is_pub ? 'Tayang' : 'Draf'; ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-600">👁 <?php echo esc_html( analisapost_get_post_views( $pid ) ); ?></td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="<?php echo esc_url( $edit_u ); ?>" class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-[#0B4D9C] text-[#0B4D9C] hover:text-white font-bold text-[11px] transition">Sunting</a>
                                    <?php if ( current_user_can( 'publish_posts' ) ) : ?>
                                        <form method="post" class="inline">
                                            <?php wp_nonce_field( 'ap_nr_manage_post', 'ap_nr_nonce' ); ?>
                                            <input type="hidden" name="ap_nr_action" value="toggle_status">
                                            <input type="hidden" name="post_id" value="<?php echo (int) $pid; ?>">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-800 text-slate-700 hover:text-white font-bold text-[11px] transition cursor-pointer">
                                                <?php echo $is_pub ? 'Tarik ke Draf' : 'Publikasikan'; ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ( $is_pub ) : ?>
                                        <a href="<?php the_permalink(); ?>" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-bold text-[11px] transition">Lihat</a>
                                    <?php endif; ?>
                                    <?php if ( current_user_can( 'delete_post', $pid ) ) : ?>
                                        <form method="post" class="inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
                                            <?php wp_nonce_field( 'ap_nr_manage_post', 'ap_nr_nonce' ); ?>
                                            <input type="hidden" name="ap_nr_action" value="delete_post">
                                            <input type="hidden" name="post_id" value="<?php echo (int) $pid; ?>">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-[#DC2626] text-[#DC2626] hover:text-white font-bold text-[11px] transition cursor-pointer">Hapus</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; wp_reset_postdata(); else : ?>
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">Tidak ada berita ditemukan sesuai filter.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ( $q->max_num_pages > 1 ) : ?>
            <div class="px-5 py-4 border-t border-slate-200 flex items-center justify-between text-xs font-bold">
                <span class="text-slate-400">Halaman <?php echo (int) $paged; ?> dari <?php echo (int) $q->max_num_pages; ?></span>
                <div class="flex gap-1.5">
                    <?php for ( $p = 1; $p <= min( 10, (int) $q->max_num_pages ); $p++ ) : ?>
                        <a href="<?php echo esc_url( analisapost_get_newsroom_url( array( 'tab' => 'berita', 'status' => $status_filter, 'kat' => $cat_filter, 'q' => $search_q, 'hal' => $p ) ) ); ?>"
                           class="px-3 py-1 rounded-lg <?php echo $p === $paged ? 'bg-[#0B4D9C] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'; ?>">
                            <?php echo (int) $p; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

// =========================================================================
// 6. VIEW: EDITOR BERITA MANDIRI (TANPA GUTENBERG!)
// =========================================================================
function analisapost_nr_view_editor( \WP_User $user ): void {
    $edit_id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
    $post    = ( $edit_id > 0 ) ? get_post( $edit_id ) : null;
    if ( $post && ( $post->post_type !== 'post' || ! current_user_can( 'edit_post', $post->ID ) ) ) {
        $post    = null;
        $edit_id = 0;
    }

    $title       = $post ? $post->post_title : '';
    $content     = $post ? $post->post_content : '';
    $excerpt     = $post ? $post->post_excerpt : '';
    $status      = $post ? $post->post_status : 'draft';
    $sel_cats    = $post ? wp_get_post_categories( $post->ID ) : array();
    $sel_regs    = $post ? wp_get_object_terms( $post->ID, 'regional', array( 'fields' => 'ids' ) ) : array();
    $sel_tags    = $post ? implode( ', ', wp_get_post_tags( $post->ID, array( 'fields' => 'names' ) ) ) : '';
    $is_headline = $post ? ( get_post_meta( $post->ID, '_analisapost_headline', true ) === '1' ) : false;
    $video_url   = $post ? (string) get_post_meta( $post->ID, '_analisapost_video_url', true ) : '';
    $video_dur   = $post ? (string) get_post_meta( $post->ID, '_analisapost_video_duration', true ) : '';
    $thumb_url   = $post ? (string) get_the_post_thumbnail_url( $post->ID, 'large' ) : '';
    $thumb_cap   = $post ? (string) get_the_post_thumbnail_caption( $post->ID ) : '';

    $parent_cats = get_categories( array( 'hide_empty' => false, 'parent' => 0 ) );
    $regionals   = get_terms( array( 'taxonomy' => 'regional', 'hide_empty' => false ) );
    $upload_ep   = analisapost_get_newsroom_url( array( 'aksi' => 'upload_foto' ) );
    $upload_nc   = wp_create_nonce( 'ap_nr_inline_upload' );
    ?>
    <form method="post" enctype="multipart/form-data" id="ap-nr-editor-form" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <?php wp_nonce_field( 'ap_nr_save_post', 'ap_nr_nonce' ); ?>
        <input type="hidden" name="ap_nr_action" value="save_post">
        <input type="hidden" name="post_id" value="<?php echo (int) $edit_id; ?>">
        <input type="hidden" name="submit_status" id="ap-submit-status" value="<?php echo $status === 'publish' ? 'publish' : 'draft'; ?>">
        <input type="hidden" name="remove_featured" id="ap-remove-featured" value="0">

        <!-- PANEL KIRI: JUDUL, RINGKASAN & RICH TEXT EDITOR -->
        <div class="lg:col-span-8 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 md:p-6 shadow-2xs space-y-4">
                <div>
                    <label for="ap-post-title" class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-1.5">Judul Berita *</label>
                    <input type="text" id="ap-post-title" name="post_title" value="<?php echo esc_attr( $title ); ?>" required
                           placeholder="Ketik judul berita yang kuat, jelas, dan informatif..."
                           class="w-full text-lg md:text-2xl font-extrabold text-slate-900 border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:border-[#0B4D9C] focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider">Isi Naskah Berita *</label>
                        <button type="button" id="ap-insert-img-btn" class="text-[11px] font-bold bg-blue-50 hover:bg-[#0B4D9C] text-[#0B4D9C] hover:text-white px-3 py-1 rounded-lg transition cursor-pointer">
                            📷 Sisip Foto ke Naskah
                        </button>
                        <input type="file" id="ap-inline-file" accept="image/*" class="hidden">
                    </div>
                    <div id="ap-quill-editor"><?php echo wp_kses_post( $content ); ?></div>
                    <textarea name="post_content" id="ap-post-content-hidden" class="hidden"><?php echo esc_textarea( $content ); ?></textarea>
                </div>

                <div>
                    <label for="ap-post-excerpt" class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-1.5">Ringkasan / Lead Singkat (Opsional)</label>
                    <textarea id="ap-post-excerpt" name="post_excerpt" rows="2" placeholder="Ringkasan 1-2 kalimat untuk pratinjau berita & SEO..." class="w-full text-xs border border-slate-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-[#0B4D9C]"><?php echo esc_textarea( $excerpt ); ?></textarea>
                </div>
            </div>
        </div>

        <!-- PANEL KANAN: PUBLISH, FOTO UNGGULAN, HEADLINE, KATEGORI, REGIONAL, TAG -->
        <div class="lg:col-span-4 space-y-5">

            <!-- Kotak Publikasi -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <span class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Publikasi</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold <?php echo $status === 'publish' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800'; ?>">
                        <?php echo $status === 'publish' ? 'Sudah Tayang' : 'Draf'; ?>
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-2.5">
                    <?php if ( current_user_can( 'publish_posts' ) ) : ?>
                        <button type="submit" onclick="document.getElementById('ap-submit-status').value='publish'" class="w-full py-3 px-4 bg-[#DC2626] hover:bg-[#B91C1C] text-white font-extrabold text-xs rounded-xl shadow-md transition cursor-pointer">
                            🚀 <?php echo $status === 'publish' ? 'Perbarui Berita Tayang' : 'Publikasikan Sekarang'; ?>
                        </button>
                    <?php endif; ?>

                    <button type="submit" onclick="document.getElementById('ap-submit-status').value='draft'" class="w-full py-2.5 px-4 bg-[#0B4D9C] hover:bg-[#083B77] text-white font-bold text-xs rounded-xl transition cursor-pointer">
                        💾 Simpan sebagai Draf
                    </button>

                    <?php if ( $post && $status === 'publish' ) : ?>
                        <a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" target="_blank" class="block w-full text-center py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                            👁 Buka Berita di Website →
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Gambar Unggulan -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
                <span class="text-xs font-extrabold text-slate-900 uppercase tracking-wider block">Gambar Unggulan (Foto Utama)</span>

                <div id="ap-feat-preview-wrap" class="<?php echo $thumb_url ? '' : 'hidden'; ?> relative rounded-xl overflow-hidden bg-slate-100 border border-slate-200">
                    <img id="ap-feat-preview" src="<?php echo esc_url( $thumb_url ); ?>" alt="Preview" class="w-full h-44 object-cover">
                    <button type="button" onclick="document.getElementById('ap-remove-featured').value='1';document.getElementById('ap-feat-preview-wrap').classList.add('hidden');document.getElementById('ap-feat-input').value='';" class="absolute top-2 right-2 bg-black/75 hover:bg-[#DC2626] text-white text-[10px] font-bold px-2.5 py-1 rounded-lg">
                        Hapus Foto
                    </button>
                </div>

                <label class="block w-full p-3.5 rounded-xl border-2 border-dashed border-slate-300 hover:border-[#0B4D9C] bg-slate-50 text-center cursor-pointer transition">
                    <span class="text-xs font-bold text-[#0B4D9C] block">📷 Pilih / Ganti Foto Unggulan</span>
                    <span class="text-[10px] text-slate-400">JPG, PNG, WebP (Maks. 8 MB, disarankan 16:9)</span>
                    <input type="file" id="ap-feat-input" name="featured_image" accept="image/*" class="hidden">
                </label>

                <input type="text" name="featured_caption" value="<?php echo esc_attr( $thumb_cap ); ?>" placeholder="Keterangan foto / kredit fotografer (opsional)" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#0B4D9C]">
            </div>

            <!-- Headline & Video -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
                <span class="text-xs font-extrabold text-slate-900 uppercase tracking-wider block">Headline &amp; Video</span>
                <label class="flex items-center gap-2.5 p-3 rounded-xl bg-red-50/70 border border-red-200 cursor-pointer">
                    <input type="checkbox" name="is_headline" value="1" <?php checked( $is_headline ); ?> class="w-4 h-4 accent-[#DC2626]">
                    <div>
                        <span class="text-xs font-extrabold text-[#DC2626] block">Jadikan HEADLINE</span>
                        <span class="text-[10px] text-slate-500">Tampil di kotak Headline utama beranda</span>
                    </div>
                </label>

                <div class="pt-1 space-y-2">
                    <input type="url" name="video_url" value="<?php echo esc_attr( $video_url ); ?>" placeholder="URL Video YouTube (jika artikel Video)" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#0B4D9C]">
                    <input type="text" name="video_duration" value="<?php echo esc_attr( $video_dur ); ?>" placeholder="Durasi Video (contoh: 04:56)" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#0B4D9C]">
                </div>
            </div>

            <!-- Kategori & Subkategori -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
                <span class="text-xs font-extrabold text-slate-900 uppercase tracking-wider block">Kategori &amp; Subkategori</span>
                <input type="text" id="ap-cat-search" placeholder="Cari cepat kategori..." class="w-full text-xs border border-slate-300 rounded-lg px-3 py-1.5 focus:outline-none focus:border-[#0B4D9C]">
                <div id="ap-cat-list" class="max-h-56 overflow-y-auto space-y-1.5 pr-1 text-xs">
                    <?php foreach ( $parent_cats as $pc ) :
                        $children = get_categories( array( 'hide_empty' => false, 'parent' => $pc->term_id ) );
                    ?>
                        <div class="ap-cat-group">
                            <label class="flex items-center gap-2 py-1 font-bold text-slate-800 cursor-pointer ap-cat-item" data-name="<?php echo esc_attr( strtolower( $pc->name ) ); ?>">
                                <input type="checkbox" name="post_categories[]" value="<?php echo (int) $pc->term_id; ?>" <?php checked( in_array( (int) $pc->term_id, $sel_cats, true ) ); ?> class="accent-[#0B4D9C]">
                                <span><?php echo esc_html( $pc->name ); ?></span>
                            </label>
                            <?php if ( ! empty( $children ) ) : ?>
                                <div class="pl-5 space-y-1 border-l border-slate-200 ml-1.5">
                                    <?php foreach ( $children as $ch ) : ?>
                                        <label class="flex items-center gap-2 py-0.5 text-slate-600 cursor-pointer ap-cat-item" data-name="<?php echo esc_attr( strtolower( $ch->name . ' ' . $pc->name ) ); ?>">
                                            <input type="checkbox" name="post_categories[]" value="<?php echo (int) $ch->term_id; ?>" <?php checked( in_array( (int) $ch->term_id, $sel_cats, true ) ); ?> class="accent-[#0B4D9C]">
                                            <span><?php echo esc_html( $ch->name ); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Regional -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-3">
                <span class="text-xs font-extrabold text-slate-900 uppercase tracking-wider block">Regional</span>
                <div class="grid grid-cols-2 gap-1.5 text-xs">
                    <?php if ( ! empty( $regionals ) && ! is_wp_error( $regionals ) ) : foreach ( $regionals as $rg ) : ?>
                        <label class="flex items-center gap-2 p-2 rounded-lg bg-slate-50 hover:bg-blue-50 cursor-pointer">
                            <input type="checkbox" name="post_regionals[]" value="<?php echo (int) $rg->term_id; ?>" <?php checked( in_array( (int) $rg->term_id, is_array( $sel_regs ) ? $sel_regs : array(), true ) ); ?> class="accent-[#0B4D9C]">
                            <span class="font-semibold text-slate-700"><?php echo esc_html( $rg->name ); ?></span>
                        </label>
                    <?php endforeach; endif; ?>
                </div>
            </div>

            <!-- Tag Berita -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs space-y-2">
                <label for="ap-post-tags" class="text-xs font-extrabold text-slate-900 uppercase tracking-wider block">Tag Berita (Topik &amp; Tokoh)</label>
                <input type="text" id="ap-post-tags" name="post_tags" value="<?php echo esc_attr( $sel_tags ); ?>" placeholder="Pisahkan dengan koma, misal: Surabaya, UMKM, Pariwisata" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#0B4D9C]">
            </div>

        </div>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Rich-Text Editor (Quill)
        let quill = null;
        if (typeof Quill !== 'undefined') {
            quill = new Quill('#ap-quill-editor', {
                theme: 'snow',
                placeholder: 'Tulis isi berita lengkap di sini...',
                modules: {
                    toolbar: [
                        [{ 'header': [2, 3, false] }],
                        ['bold', 'italic', 'underline', 'blockquote'],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        ['link', 'clean']
                    ]
                }
            });
        }

        // Sinkronkan HTML Quill ke textarea saat submit
        document.getElementById('ap-nr-editor-form').addEventListener('submit', function() {
            if (quill) {
                document.getElementById('ap-post-content-hidden').value = quill.root.innerHTML;
            }
        });

        // Preview Foto Unggulan Instan
        const featInput = document.getElementById('ap-feat-input');
        featInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('ap-feat-preview').src = e.target.result;
                    document.getElementById('ap-feat-preview-wrap').classList.remove('hidden');
                    document.getElementById('ap-remove-featured').value = '0';
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Upload & Sisip Foto Inline ke Naskah
        const insertBtn  = document.getElementById('ap-insert-img-btn');
        const inlineFile = document.getElementById('ap-inline-file');
        insertBtn.addEventListener('click', () => inlineFile.click());
        inlineFile.addEventListener('change', async function() {
            if (!this.files || !this.files[0]) return;
            const origText = insertBtn.textContent;
            insertBtn.textContent = '⏳ Mengunggah...';
            insertBtn.disabled = true;

            const fd = new FormData();
            fd.append('nonce', <?php echo wp_json_encode( $upload_nc ); ?>);
            fd.append('foto', this.files[0]);

            try {
                const res = await fetch(<?php echo wp_json_encode( $upload_ep ); ?>, { method: 'POST', body: fd });
                const json = await res.json();
                if (json.ok && json.url && quill) {
                    const range = quill.getSelection(true) || { index: quill.getLength() };
                    quill.insertEmbed(range.index, 'image', json.url);
                    quill.setSelection(range.index + 1);
                } else {
                    alert(json.error || 'Gagal mengunggah foto.');
                }
            } catch (e) {
                alert('Gagal mengunggah foto. Periksa koneksi internet Anda.');
            } finally {
                insertBtn.textContent = origText;
                insertBtn.disabled = false;
                inlineFile.value = '';
            }
        });

        // Pencarian Cepat Kategori
        document.getElementById('ap-cat-search').addEventListener('input', function() {
            const term = this.value.trim().toLowerCase();
            document.querySelectorAll('.ap-cat-item').forEach(el => {
                const name = el.dataset.name || '';
                el.style.display = (term === '' || name.includes(term)) ? '' : 'none';
            });
        });
    });
    </script>
    <?php
}

// =========================================================================
// 7. VIEW: PUSTAKA FOTO (UPLOAD & SALIN URL)
// =========================================================================
function analisapost_nr_view_media(): void {
    $media = get_posts( array(
        'post_type'      => 'attachment',
        'post_mime_type' => 'image',
        'post_status'    => 'inherit',
        'posts_per_page' => 24,
    ) );
    ?>
    <!-- Form Upload Foto Baru -->
    <form method="post" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-5 mb-6 shadow-2xs flex flex-wrap items-end gap-4">
        <?php wp_nonce_field( 'ap_nr_upload_media', 'ap_nr_nonce' ); ?>
        <input type="hidden" name="ap_nr_action" value="upload_media">
        <div class="flex-1 min-w-[220px]">
            <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Unggah Foto Baru ke Pustaka</label>
            <input type="file" name="media_file" accept="image/*" required class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-slate-50">
        </div>
        <div class="flex-1 min-w-[220px]">
            <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Keterangan / Kredit Foto (Opsional)</label>
            <input type="text" name="media_caption" placeholder="Contoh: Dokumentasi AnalisaPost" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="bg-[#0B4D9C] hover:bg-[#DC2626] text-white font-extrabold text-xs px-5 py-2.5 rounded-xl transition cursor-pointer">
            ⬆️ Unggah Foto
        </button>
    </form>

    <!-- Grid Pustaka Foto -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <?php if ( ! empty( $media ) ) : foreach ( $media as $m ) :
            $url   = wp_get_attachment_image_url( $m->ID, 'medium' ) ?: wp_get_attachment_url( $m->ID );
            $full  = wp_get_attachment_url( $m->ID );
        ?>
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs flex flex-col justify-between">
                <a href="<?php echo esc_url( $full ); ?>" target="_blank" class="block h-32 bg-slate-100 overflow-hidden">
                    <img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $m->post_title ); ?>" class="w-full h-full object-cover hover:scale-105 transition">
                </a>
                <div class="p-2.5">
                    <p class="text-[11px] font-bold text-slate-700 truncate"><?php echo esc_html( $m->post_title ); ?></p>
                    <button type="button" onclick="navigator.clipboard.writeText(<?php echo esc_attr( wp_json_encode( $full ) ); ?>);this.textContent='✓ Tersalin!';setTimeout(()=>this.textContent='Salin URL',1500);" class="mt-2 w-full py-1 bg-slate-100 hover:bg-[#0B4D9C] text-slate-600 hover:text-white rounded text-[10px] font-bold transition cursor-pointer">
                        Salin URL
                    </button>
                </div>
            </div>
        <?php endforeach; else : ?>
            <p class="col-span-full text-center text-xs text-slate-400 py-10">Belum ada foto di pustaka.</p>
        <?php endif; ?>
    </div>
    <?php
}

// =========================================================================
// 8. VIEW: PROFIL PENULIS
// =========================================================================
function analisapost_nr_view_profil( \WP_User $user ): void {
    $uid     = (int) $user->ID;
    $jabatan = (string) get_user_meta( $uid, 'ap_jabatan', true );
    $wilayah = (string) get_user_meta( $uid, 'ap_wilayah', true );
    $ig      = (string) get_user_meta( $uid, 'ap_instagram', true );
    $tw      = (string) get_user_meta( $uid, 'ap_twitter', true );
    $li      = (string) get_user_meta( $uid, 'ap_linkedin', true );
    ?>
    <div class="max-w-3xl">
        <form method="post" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-5">
            <?php wp_nonce_field( 'ap_nr_save_profile', 'ap_nr_nonce' ); ?>
            <input type="hidden" name="ap_nr_action" value="save_profile">

            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-[#0B4D9C]">
                        <?php echo get_avatar( $uid, 96, '', $user->display_name, array( 'class' => 'w-full h-full object-cover' ) ); ?>
                    </div>
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900"><?php echo esc_html( $user->display_name ); ?></h2>
                        <p class="text-xs text-slate-500">Username: <strong><?php echo esc_html( $user->user_login ); ?></strong></p>
                    </div>
                </div>
                <a href="<?php echo esc_url( get_author_posts_url( $uid ) ); ?>" target="_blank" class="text-xs font-bold text-[#0B4D9C] hover:underline">Lihat Profil Publik →</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Nama Tampilan (Nama Penulis) *</label>
                    <input type="text" name="display_name" value="<?php echo esc_attr( $user->display_name ); ?>" required class="w-full border border-slate-300 rounded-lg px-3 py-2.5 focus:outline-none focus:border-[#0B4D9C]">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Email *</label>
                    <input type="email" name="user_email" value="<?php echo esc_attr( $user->user_email ); ?>" required class="w-full border border-slate-300 rounded-lg px-3 py-2.5 focus:outline-none focus:border-[#0B4D9C]">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Jabatan Redaksi</label>
                    <input type="text" name="ap_jabatan" value="<?php echo esc_attr( $jabatan ); ?>" placeholder="Contoh: Redaktur / Wartawan Senior" class="w-full border border-slate-300 rounded-lg px-3 py-2.5 focus:outline-none focus:border-[#0B4D9C]">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Wilayah Liputan</label>
                    <input type="text" name="ap_wilayah" value="<?php echo esc_attr( $wilayah ); ?>" placeholder="Contoh: Surabaya / Jawa Timur / Bali" class="w-full border border-slate-300 rounded-lg px-3 py-2.5 focus:outline-none focus:border-[#0B4D9C]">
                </div>
            </div>

            <div class="text-xs">
                <label class="font-bold text-slate-700 block mb-1">Bio Singkat Penulis</label>
                <textarea name="description" rows="3" placeholder="Tulis profil singkat Anda yang akan tampil di bawah setiap berita..." class="w-full border border-slate-300 rounded-lg px-3 py-2.5 focus:outline-none focus:border-[#0B4D9C]"><?php echo esc_textarea( $user->description ); ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">URL Instagram</label>
                    <input type="url" name="ap_instagram" value="<?php echo esc_attr( $ig ); ?>" placeholder="https://instagram.com/..." class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">URL X / Twitter</label>
                    <input type="url" name="ap_twitter" value="<?php echo esc_attr( $tw ); ?>" placeholder="https://x.com/..." class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">URL LinkedIn</label>
                    <input type="url" name="ap_linkedin" value="<?php echo esc_attr( $li ); ?>" placeholder="https://linkedin.com/in/..." class="w-full border border-slate-300 rounded-lg px-3 py-2">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 text-xs">
                <label class="font-bold text-slate-700 block mb-1">Ganti Kata Sandi (Opsional — kosongkan jika tidak ingin mengubah)</label>
                <input type="password" name="new_password" autocomplete="new-password" placeholder="Masukkan kata sandi baru (minimal 6 karakter)" class="w-full md:w-1/2 border border-slate-300 rounded-lg px-3 py-2.5 focus:outline-none focus:border-[#0B4D9C]">
            </div>

            <div>
                <button type="submit" class="bg-[#0B4D9C] hover:bg-[#DC2626] text-white font-extrabold text-xs px-6 py-3 rounded-xl shadow-sm transition cursor-pointer">
                    💾 Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
    <?php
}
