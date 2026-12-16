<?php
/**
 * AnalisaPost Functions & Definitions
 * Dioptimalkan untuk PHP 8.3 & WordPress 6.x
 * Mencakup: Kategori & Subkategori, Kabar Regional, Galeri Foto & Penjualan,
 * Berita Utama Manual, Profil Penulis, Pengaturan Footer via Dashboard, SEO, & Iklan Baris.
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// =========================================================================
// 1. SETUP TEMA DASAR
// =========================================================================
function analisapost_theme_setup(): void {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'responsive-embeds' );

    // Ukuran Gambar Editorial Modern
    add_image_size( 'editorial-hero', 800, 450, true );
    add_image_size( 'editorial-grid', 600, 340, true );
    add_image_size( 'editorial-list', 320, 220, true );
    add_image_size( 'editorial-thumb', 160, 160, true );

    // Registrasi Menu Navigasi
    register_nav_menus( array(
        'primary-menu' => __( 'Menu Utama (Navbar)', 'analisapost' ),
        'top-menu'     => __( 'Menu Bar Atas (Trending/Info)', 'analisapost' ),
        'footer-menu'  => __( 'Menu Footer', 'analisapost' ),
    ) );
}
add_action( 'after_setup_theme', 'analisapost_theme_setup' );

// =========================================================================
// 2. ENQUEUE STYLES & SCRIPTS
// =========================================================================
function analisapost_enqueue_scripts(): void {
    wp_enqueue_style( 'analisapost-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null );
    wp_enqueue_script( 'tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false );
    wp_enqueue_style( 'analisapost-style', get_stylesheet_uri(), array(), '2.0.0' );
}
add_action( 'wp_enqueue_scripts', 'analisapost_enqueue_scripts' );

// =========================================================================
// 3. CUSTOM TAXONOMY: REGIONAL (/regional/surabaya, /regional/bali, dll)
// =========================================================================
function analisapost_register_regional_taxonomy(): void {
    $labels = array(
        'name'              => 'Regional',
        'singular_name'     => 'Regional',
        'search_items'      => 'Cari Wilayah Regional',
        'all_items'         => 'Semua Wilayah Regional',
        'parent_item'       => 'Provinsi / Wilayah Induk',
        'parent_item_colon' => 'Provinsi / Wilayah Induk:',
        'edit_item'         => 'Edit Wilayah Regional',
        'update_item'       => 'Perbarui Wilayah Regional',
        'add_new_item'      => 'Tambah Wilayah Regional',
        'new_item_name'     => 'Nama Wilayah Regional Baru',
        'menu_name'         => 'Regional',
    );

    register_taxonomy( 'regional', array( 'post' ), array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array(
            'slug'         => 'regional',
            'with_front'   => false,
            'hierarchical' => false,
        ),
    ) );
}
add_action( 'init', 'analisapost_register_regional_taxonomy' );

// =========================================================================
// 4. CUSTOM POST TYPE: GALERI FOTO & PENJUALAN FOTO (/galeri-foto/)
// =========================================================================
function analisapost_register_galeri_foto(): void {
    $labels = array(
        'name'               => 'Galeri Foto',
        'singular_name'      => 'Foto',
        'menu_name'          => 'Galeri Foto',
        'add_new'            => 'Upload Foto Baru',
        'add_new_item'       => 'Tambah Foto Baru ke Galeri',
        'edit_item'          => 'Edit Detail Foto',
        'new_item'           => 'Foto Baru',
        'view_item'          => 'Lihat Foto',
        'all_items'          => 'Semua Galeri Foto',
        'search_items'       => 'Cari Foto',
        'not_found'          => 'Belum ada foto di galeri.',
    );

    register_post_type( 'galeri_foto', array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-camera',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'author' ),
        'show_in_rest'       => true,
        'rewrite'            => array( 'slug' => 'galeri-foto', 'with_front' => false ),
    ) );

    register_taxonomy( 'kategori_foto', array( 'galeri_foto' ), array(
        'hierarchical'      => true,
        'labels'            => array(
            'name'          => 'Kategori Foto',
            'singular_name' => 'Kategori Foto',
            'add_new_item'  => 'Tambah Kategori Foto',
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'kategori-foto', 'with_front' => false ),
    ) );

    // CPT Internal: Pesanan Foto (Nomor Transaksi, Bukti Pembelian, Proteksi Unduhan)
    register_post_type( 'pesanan_foto', array(
        'labels' => array(
            'name'          => 'Pesanan Foto',
            'singular_name' => 'Pesanan Foto',
            'menu_name'     => 'Pesanan Foto',
            'all_items'     => 'Semua Pesanan Foto',
            'edit_item'     => 'Kelola Pesanan Foto',
        ),
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => 'edit.php?post_type=galeri_foto',
        'supports'        => array( 'title' ),
        'capability_type' => 'post',
    ) );
}
add_action( 'init', 'analisapost_register_galeri_foto' );

// Meta Box Detail Galeri Foto
function analisapost_foto_meta_boxes(): void {
    add_meta_box( 'ap_foto_details', 'Detail Penjualan, Lisensi & Kredit Foto', 'analisapost_foto_details_callback', 'galeri_foto', 'normal', 'high' );
    add_meta_box( 'ap_pesanan_details', 'Detail Transaksi & Verifikasi Unduhan Foto', 'analisapost_pesanan_details_callback', 'pesanan_foto', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'analisapost_foto_meta_boxes' );

function analisapost_foto_details_callback( \WP_Post $post ): void {
    $harga_pribadi   = (string) get_post_meta( $post->ID, '_foto_harga_pribadi', true );
    $harga_media     = (string) get_post_meta( $post->ID, '_foto_harga_media', true );
    $harga_komersial = (string) get_post_meta( $post->ID, '_foto_harga_komersial', true );
    $harga_paket     = (string) get_post_meta( $post->ID, '_foto_harga_paket', true );
    $fotografer      = (string) get_post_meta( $post->ID, '_foto_fotografer', true );
    $kredit          = (string) get_post_meta( $post->ID, '_foto_kredit', true );
    $resolusi        = (string) get_post_meta( $post->ID, '_foto_resolusi', true );
    $lokasi_foto     = (string) get_post_meta( $post->ID, '_foto_lokasi', true );
    $file_asli       = (string) get_post_meta( $post->ID, '_foto_file_asli', true );
    $hak_cipta       = (string) get_post_meta( $post->ID, '_foto_hak_cipta', true );

    wp_nonce_field( 'analisapost_save_foto_meta', 'analisapost_foto_nonce' );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="foto_harga_pribadi">Harga Lisensi Pribadi (Rp)</label></th>
            <td><input type="number" id="foto_harga_pribadi" name="foto_harga_pribadi" value="<?php echo esc_attr( $harga_pribadi ?: '50000' ); ?>" class="regular-text" /> <p class="description">Penggunaan non-komersial / arsip pribadi.</p></td>
        </tr>
        <tr>
            <th><label for="foto_harga_media">Harga Lisensi Media / Publikasi (Rp)</label></th>
            <td><input type="number" id="foto_harga_media" name="foto_harga_media" value="<?php echo esc_attr( $harga_media ?: '150000' ); ?>" class="regular-text" /> <p class="description">Penggunaan berita, majalah, atau publikasi editorial.</p></td>
        </tr>
        <tr>
            <th><label for="foto_harga_komersial">Harga Lisensi Komersial (Rp)</label></th>
            <td><input type="number" id="foto_harga_komersial" name="foto_harga_komersial" value="<?php echo esc_attr( $harga_komersial ?: '350000' ); ?>" class="regular-text" /> <p class="description">Penggunaan iklan, promosi brand, atau komersial penuh.</p></td>
        </tr>
        <tr>
            <th><label for="foto_harga_paket">Harga Paket Khusus (Opsional, Rp)</label></th>
            <td><input type="number" id="foto_harga_paket" name="foto_harga_paket" value="<?php echo esc_attr( $harga_paket ); ?>" class="regular-text" placeholder="Kosongkan jika per foto" /></td>
        </tr>
        <tr>
            <th><label for="foto_fotografer">Nama Fotografer</label></th>
            <td><input type="text" id="foto_fotografer" name="foto_fotografer" value="<?php echo esc_attr( $fotografer ); ?>" class="regular-text" placeholder="Contoh: Budi Santoso" /></td>
        </tr>
        <tr>
            <th><label for="foto_kredit">Kredit Foto</label></th>
            <td><input type="text" id="foto_kredit" name="foto_kredit" value="<?php echo esc_attr( $kredit ?: 'AnalisaPost Photo' ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="foto_resolusi">Resolusi & Format Asli</label></th>
            <td><input type="text" id="foto_resolusi" name="foto_resolusi" value="<?php echo esc_attr( $resolusi ?: '4000 x 2667 px (JPG High-Res)' ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="foto_lokasi">Lokasi Pemotretan</label></th>
            <td><input type="text" id="foto_lokasi" name="foto_lokasi" value="<?php echo esc_attr( $lokasi_foto ); ?>" class="regular-text" placeholder="Contoh: Surabaya, Jawa Timur" /></td>
        </tr>
        <tr>
            <th><label for="foto_file_asli">URL File Asli Tanpa Watermark</label></th>
            <td><input type="url" id="foto_file_asli" name="foto_file_asli" value="<?php echo esc_attr( $file_asli ); ?>" class="large-text" placeholder="https://... (Disembunyikan dari publik, dikirim via tautan terproteksi)" /></td>
        </tr>
        <tr>
            <th><label for="foto_hak_cipta">Kejelasan Hak Cipta & Izin</label></th>
            <td><input type="text" id="foto_hak_cipta" name="foto_hak_cipta" value="<?php echo esc_attr( $hak_cipta ?: 'Hak cipta resmi PT Mata Analisa Media — Izin publikasi terverifikasi' ); ?>" class="large-text" /></td>
        </tr>
    </table>
    <?php
}

function analisapost_save_foto_meta( int $post_id ): void {
    if ( ! isset( $_POST['analisapost_foto_nonce'] ) || ! wp_verify_nonce( (string) $_POST['analisapost_foto_nonce'], 'analisapost_save_foto_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    $fields = array(
        'foto_harga_pribadi'   => '_foto_harga_pribadi',
        'foto_harga_media'     => '_foto_harga_media',
        'foto_harga_komersial' => '_foto_harga_komersial',
        'foto_harga_paket'     => '_foto_harga_paket',
        'foto_fotografer'      => '_foto_fotografer',
        'foto_kredit'          => '_foto_kredit',
        'foto_resolusi'        => '_foto_resolusi',
        'foto_lokasi'          => '_foto_lokasi',
        'foto_file_asli'       => '_foto_file_asli',
        'foto_hak_cipta'       => '_foto_hak_cipta',
    );
    foreach ( $fields as $input => $meta_key ) {
        if ( isset( $_POST[ $input ] ) ) {
            $val = ( $input === 'foto_file_asli' ) ? esc_url_raw( (string) $_POST[ $input ] ) : sanitize_text_field( (string) $_POST[ $input ] );
            update_post_meta( $post_id, $meta_key, $val );
        }
    }
}
add_action( 'save_post_galeri_foto', 'analisapost_save_foto_meta' );

function analisapost_pesanan_details_callback( \WP_Post $post ): void {
    $trx_id  = (string) get_post_meta( $post->ID, '_trx_id', true );
    $nama    = (string) get_post_meta( $post->ID, '_buyer_name', true );
    $email   = (string) get_post_meta( $post->ID, '_buyer_email', true );
    $wa      = (string) get_post_meta( $post->ID, '_buyer_wa', true );
    $metode  = (string) get_post_meta( $post->ID, '_payment_method', true );
    $total   = (int) get_post_meta( $post->ID, '_total_price', true );
    $items   = (string) get_post_meta( $post->ID, '_order_items', true );
    $status  = (string) get_post_meta( $post->ID, '_order_status', true ) ?: 'pending';
    $token   = (string) get_post_meta( $post->ID, '_download_token', true );
    $dl_url  = $token ? add_query_arg( array( 'ap_download_foto' => $token ), home_url( '/' ) ) : '-';

    wp_nonce_field( 'analisapost_save_pesanan_meta', 'analisapost_pesanan_nonce' );
    ?>
    <table class="form-table">
        <tr><th>Nomor Transaksi</th><td><strong><?php echo esc_html( $trx_id ); ?></strong></td></tr>
        <tr><th>Pembeli</th><td><?php echo esc_html( $nama ); ?> (<?php echo esc_html( $email ); ?> | WA: <?php echo esc_html( $wa ); ?>)</td></tr>
        <tr><th>Metode Pembayaran</th><td><?php echo esc_html( $metode ); ?></td></tr>
        <tr><th>Total Pembayaran</th><td><strong>Rp <?php echo esc_html( number_format( $total, 0, ',', '.' ) ); ?></strong></td></tr>
        <tr><th>Daftar Foto & Lisensi</th><td><pre style="white-space: pre-wrap; background: #f8fafc; padding: 10px; border-radius: 6px;"><?php echo esc_html( $items ); ?></pre></td></tr>
        <tr>
            <th><label for="order_status">Status Verifikasi Pembayaran</label></th>
            <td>
                <select id="order_status" name="order_status">
                    <option value="pending" <?php selected( $status, 'pending' ); ?>>Menunggu Pembayaran</option>
                    <option value="verified" <?php selected( $status, 'verified' ); ?>>Terverifikasi (Unduhan Aktif)</option>
                    <option value="cancelled" <?php selected( $status, 'cancelled' ); ?>>Dibatalkan</option>
                </select>
            </td>
        </tr>
        <tr>
            <th>Tautan Unduhan Terproteksi</th>
            <td>
                <code><?php echo esc_html( $dl_url ); ?></code>
                <p class="description">Tautan ini hanya aktif apabila status diubah menjadi <strong>Terverifikasi (Unduhan Aktif)</strong> dan memiliki batas maksimal 3x unduhan agar tidak dibagikan sembarangan.</p>
            </td>
        </tr>
    </table>
    <?php
}

function analisapost_save_pesanan_meta( int $post_id ): void {
    if ( ! isset( $_POST['analisapost_pesanan_nonce'] ) || ! wp_verify_nonce( (string) $_POST['analisapost_pesanan_nonce'], 'analisapost_save_pesanan_meta' ) ) {
        return;
    }
    if ( isset( $_POST['order_status'] ) ) {
        update_post_meta( $post_id, '_order_status', sanitize_text_field( (string) $_POST['order_status'] ) );
    }
}
add_action( 'save_post_pesanan_foto', 'analisapost_save_pesanan_meta' );

// AJAX Handler: Buat Pesanan Foto dari Keranjang Belanja
function analisapost_ajax_checkout_foto(): void {
    check_ajax_referer( 'ap_foto_checkout_nonce', 'nonce' );

    $nama   = sanitize_text_field( (string) ( $_POST['nama'] ?? '' ) );
    $email  = sanitize_email( (string) ( $_POST['email'] ?? '' ) );
    $wa     = sanitize_text_field( (string) ( $_POST['wa'] ?? '' ) );
    $metode = sanitize_text_field( (string) ( $_POST['metode'] ?? 'Transfer Bank' ) );
    $items_raw = stripslashes( (string) ( $_POST['items'] ?? '[]' ) );
    $items = json_decode( $items_raw, true );

    if ( empty( $nama ) || empty( $email ) || ! is_array( $items ) || empty( $items ) ) {
        wp_send_json_error( array( 'message' => 'Mohon lengkapi nama, email, dan pastikan keranjang foto tidak kosong.' ) );
    }

    $total = 0;
    $summary_lines = array();
    $photo_ids = array();
    foreach ( $items as $item ) {
        $pid     = isset( $item['id'] ) ? (int) $item['id'] : 0;
        $title   = sanitize_text_field( (string) ( $item['title'] ?? 'Foto' ) );
        $license = sanitize_text_field( (string) ( $item['license'] ?? 'Pribadi' ) );
        $price   = isset( $item['price'] ) ? (int) $item['price'] : 50000;
        $total  += $price;
        if ( $pid > 0 ) {
            $photo_ids[] = $pid;
        }
        $summary_lines[] = sprintf( '- %s [Lisensi: %s] — Rp %s', $title, $license, number_format( $price, 0, ',', '.' ) );
    }

    $trx_id = 'AP-FOTO-' . date( 'Ymd' ) . '-' . strtoupper( wp_generate_password( 4, false, false ) );
    $token  = wp_generate_password( 28, false, false );

    $order_id = wp_insert_post( array(
        'post_type'   => 'pesanan_foto',
        'post_title'  => $trx_id . ' — ' . $nama,
        'post_status' => 'publish',
    ) );

    if ( ! is_wp_error( $order_id ) && $order_id > 0 ) {
        update_post_meta( $order_id, '_trx_id', $trx_id );
        update_post_meta( $order_id, '_buyer_name', $nama );
        update_post_meta( $order_id, '_buyer_email', $email );
        update_post_meta( $order_id, '_buyer_wa', $wa );
        update_post_meta( $order_id, '_payment_method', $metode );
        update_post_meta( $order_id, '_total_price', $total );
        update_post_meta( $order_id, '_order_items', implode( "\n", $summary_lines ) );
        update_post_meta( $order_id, '_photo_ids', $photo_ids );
        update_post_meta( $order_id, '_order_status', 'pending' );
        update_post_meta( $order_id, '_download_token', $token );
        update_post_meta( $order_id, '_download_count', 0 );
    }

    $dl_url = add_query_arg( array( 'ap_download_foto' => $token ), home_url( '/' ) );

    wp_send_json_success( array(
        'trx_id'        => $trx_id,
        'total'         => $total,
        'total_fmt'     => 'Rp ' . number_format( $total, 0, ',', '.' ),
        'metode'        => $metode,
        'download_url'  => $dl_url,
        'summary_text'  => implode( "\n", $summary_lines ),
        'date'          => date_i18n( 'j F Y, H:i' ) . ' WIB',
    ) );
}
add_action( 'wp_ajax_ap_checkout_foto', 'analisapost_ajax_checkout_foto' );
add_action( 'wp_ajax_nopriv_ap_checkout_foto', 'analisapost_ajax_checkout_foto' );

// Proteksi Tautan Unduhan Foto (?ap_download_foto=TOKEN)
function analisapost_handle_protected_download(): void {
    if ( empty( $_GET['ap_download_foto'] ) ) {
        return;
    }
    $token = sanitize_text_field( (string) $_GET['ap_download_foto'] );
    $orders = get_posts( array(
        'post_type'      => 'pesanan_foto',
        'posts_per_page' => 1,
        'meta_key'       => '_download_token',
        'meta_value'     => $token,
    ) );

    if ( empty( $orders ) ) {
        wp_die( 'Tautan unduhan tidak valid atau sudah kedaluwarsa.', 'Proteksi Unduhan AnalisaPost', array( 'response' => 403 ) );
    }

    $order  = $orders[0];
    $status = (string) get_post_meta( $order->ID, '_order_status', true );
    $count  = (int) get_post_meta( $order->ID, '_download_count', true );
    $trx_id = (string) get_post_meta( $order->ID, '_trx_id', true );

    if ( $status !== 'verified' ) {
        wp_die(
            '<h2>Menunggu Verifikasi Pembayaran</h2><p>Nomor Transaksi: <strong>' . esc_html( $trx_id ) . '</strong></p><p>Pembayaran Anda sedang diverifikasi oleh admin AnalisaPost. Setelah terverifikasi, silakan muat ulang halaman ini untuk mengunduh foto resolusi tinggi tanpa watermark.</p>',
            'Status Pesanan ' . $trx_id,
            array( 'response' => 200 )
        );
    }

    if ( $count >= 3 ) {
        wp_die( 'Batas maksimal unduhan (3x) untuk tautan terproteksi ini telah tercapai. Hubungi redaksi jika memerlukan bantuan.', 'Batas Unduhan Tercapai', array( 'response' => 403 ) );
    }

    update_post_meta( $order->ID, '_download_count', $count + 1 );
    $photo_ids = (array) get_post_meta( $order->ID, '_photo_ids', true );
    $links_html = '<ul>';
    foreach ( $photo_ids as $pid ) {
        $pid = (int) $pid;
        if ( $pid <= 0 ) continue;
        $file_url = (string) get_post_meta( $pid, '_foto_file_asli', true );
        if ( empty( $file_url ) ) {
            $file_url = (string) get_the_post_thumbnail_url( $pid, 'full' );
        }
        $links_html .= '<li style="margin:8px 0;"><strong>' . esc_html( get_the_title( $pid ) ) . '</strong> — <a href="' . esc_url( $file_url ) . '" download style="color:#0B4D9C;font-weight:bold;">Unduh File Resolusi Tinggi</a></li>';
    }
    $links_html .= '</ul>';

    wp_die(
        '<h2>Unduhan Resmi Foto AnalisaPost</h2><p>Nomor Transaksi: <strong>' . esc_html( $trx_id ) . '</strong> (Sisa akses tautan: ' . ( 3 - ( $count + 1 ) ) . 'x)</p>' . $links_html,
        'Unduhan Foto ' . $trx_id,
        array( 'response' => 200 )
    );
}
add_action( 'template_redirect', 'analisapost_handle_protected_download' );

// =========================================================================
// 5. CUSTOM POST TYPE: IKLAN BARIS (PERTAHANKAN FITUR EXISTING)
// =========================================================================
function analisapost_register_iklan_baris(): void {
    $labels = array(
        'name'               => 'Iklan Baris',
        'singular_name'      => 'Iklan Baris',
        'menu_name'          => 'Iklan Baris',
        'add_new'            => 'Tambah Iklan Baris',
        'add_new_item'       => 'Tambah Iklan Baris Baru',
        'edit_item'          => 'Edit Iklan Baris',
        'all_items'          => 'Semua Iklan Baris',
    );

    register_post_type( 'iklan_baris', array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-megaphone',
        'supports'           => array( 'title', 'editor' ),
        'show_in_rest'       => true,
    ) );

    register_taxonomy( 'kategori_iklan', 'iklan_baris', array(
        'hierarchical'      => true,
        'labels'            => array(
            'name'          => 'Kategori Iklan',
            'singular_name' => 'Kategori Iklan',
        ),
        'show_ui'           => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'kategori-iklan' ),
    ) );
}
add_action( 'init', 'analisapost_register_iklan_baris' );

function analisapost_iklan_meta_boxes(): void {
    add_meta_box( 'iklan_details', 'Detail Iklan Baris', 'analisapost_iklan_details_callback', 'iklan_baris', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'analisapost_iklan_meta_boxes' );

function analisapost_iklan_details_callback( \WP_Post $post ): void {
    $harga    = (string) get_post_meta( $post->ID, '_iklan_harga', true );
    $whatsapp = (string) get_post_meta( $post->ID, '_iklan_wa', true );
    $lokasi   = (string) get_post_meta( $post->ID, '_iklan_lokasi', true );
    wp_nonce_field( 'analisapost_save_iklan_meta', 'analisapost_iklan_nonce' );
    ?>
    <table style="width: 100%; border-spacing: 10px;">
        <tr>
            <td style="width: 150px;"><label for="iklan_harga"><strong>Harga / Tarif:</strong></label></td>
            <td><input type="text" id="iklan_harga" name="iklan_harga" value="<?php echo esc_attr( $harga ); ?>" placeholder="Contoh: Rp 1,8 M (Nego)" style="width: 100%; padding: 6px;" /></td>
        </tr>
        <tr>
            <td><label for="iklan_wa"><strong>Nomor WhatsApp:</strong></label></td>
            <td><input type="text" id="iklan_wa" name="iklan_wa" value="<?php echo esc_attr( $whatsapp ); ?>" placeholder="Contoh: 081234567890 (Gunakan awalan 08 atau 62)" style="width: 100%; padding: 6px;" /></td>
        </tr>
        <tr>
            <td><label for="iklan_lokasi"><strong>Lokasi / Wilayah:</strong></label></td>
            <td><input type="text" id="iklan_lokasi" name="iklan_lokasi" value="<?php echo esc_attr( $lokasi ); ?>" placeholder="Contoh: Surabaya Barat, Sidoarjo, dll" style="width: 100%; padding: 6px;" /></td>
        </tr>
    </table>
    <?php
}

function analisapost_save_iklan_meta( int $post_id ): void {
    if ( ! isset( $_POST['analisapost_iklan_nonce'] ) || ! wp_verify_nonce( (string) $_POST['analisapost_iklan_nonce'], 'analisapost_save_iklan_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( isset( $_POST['iklan_harga'] ) ) {
        update_post_meta( $post_id, '_iklan_harga', sanitize_text_field( (string) $_POST['iklan_harga'] ) );
    }
    if ( isset( $_POST['iklan_wa'] ) ) {
        update_post_meta( $post_id, '_iklan_wa', sanitize_text_field( (string) $_POST['iklan_wa'] ) );
    }
    if ( isset( $_POST['iklan_lokasi'] ) ) {
        update_post_meta( $post_id, '_iklan_lokasi', sanitize_text_field( (string) $_POST['iklan_lokasi'] ) );
    }
}
add_action( 'save_post_iklan_baris', 'analisapost_save_iklan_meta' );

// =========================================================================
// 6. META BOX POST: BERITA UTAMA (MANUAL) & VIDEO ANALISAPOST
// =========================================================================
function analisapost_post_editorial_meta_box(): void {
    add_meta_box(
        'ap_editorial_settings',
        'Pengaturan Redaksi AnalisaPost (Berita Utama & Video)',
        'analisapost_post_editorial_callback',
        'post',
        'side',
        'high'
    );
}
add_action( 'add_meta_boxes', 'analisapost_post_editorial_meta_box' );

function analisapost_post_editorial_callback( \WP_Post $post ): void {
    $is_headline = (string) get_post_meta( $post->ID, '_analisapost_headline', true );
    $video_url   = (string) get_post_meta( $post->ID, '_analisapost_video_url', true );
    $video_dur   = (string) get_post_meta( $post->ID, '_analisapost_video_duration', true );
    wp_nonce_field( 'analisapost_save_editorial_meta', 'analisapost_editorial_nonce' );
    ?>
    <p>
        <label style="display:flex;align-items:center;gap:6px;font-weight:600;">
            <input type="checkbox" name="analisapost_headline" value="1" <?php checked( $is_headline, '1' ); ?> />
            Jadikan Headline (Berita Utama)
        </label>
        <span class="description">Centang agar berita ini tampil di kotak Headline halaman depan secara manual.</span>
    </p>
    <hr />
    <p>
        <label for="analisapost_video_url"><strong>URL Video YouTube / Embed (Opsional):</strong></label>
        <input type="url" id="analisapost_video_url" name="analisapost_video_url" value="<?php echo esc_attr( $video_url ); ?>" placeholder="https://www.youtube.com/watch?v=..." style="width:100%;margin-top:4px;" />
    </p>
    <p>
        <label for="analisapost_video_duration"><strong>Durasi Video (Contoh: 04:56):</strong></label>
        <input type="text" id="analisapost_video_duration" name="analisapost_video_duration" value="<?php echo esc_attr( $video_dur ); ?>" placeholder="04:56" style="width:100%;margin-top:4px;" />
    </p>
    <?php
}

function analisapost_save_editorial_meta( int $post_id ): void {
    if ( ! isset( $_POST['analisapost_editorial_nonce'] ) || ! wp_verify_nonce( (string) $_POST['analisapost_editorial_nonce'], 'analisapost_save_editorial_meta' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    $is_headline = isset( $_POST['analisapost_headline'] ) ? '1' : '0';
    update_post_meta( $post_id, '_analisapost_headline', $is_headline );

    if ( isset( $_POST['analisapost_video_url'] ) ) {
        update_post_meta( $post_id, '_analisapost_video_url', esc_url_raw( (string) $_POST['analisapost_video_url'] ) );
    }
    if ( isset( $_POST['analisapost_video_duration'] ) ) {
        update_post_meta( $post_id, '_analisapost_video_duration', sanitize_text_field( (string) $_POST['analisapost_video_duration'] ) );
    }
}
add_action( 'save_post_post', 'analisapost_save_editorial_meta' );

// =========================================================================
// 7. PROFIL PENULIS (FIELD TAMBAHAN DI USER PROFILE)
// =========================================================================
function analisapost_author_contact_methods( array $methods ): array {
    $methods['ap_jabatan']   = 'Jabatan Redaksi (Contoh: Wartawan Senior / Redaktur)';
    $methods['ap_wilayah']   = 'Wilayah Liputan (Contoh: Biro Surabaya / Bali)';
    $methods['ap_instagram'] = 'URL Instagram Penulis';
    $methods['ap_twitter']   = 'URL X / Twitter Penulis';
    $methods['ap_linkedin']  = 'URL LinkedIn Penulis';
    return $methods;
}
add_filter( 'user_contactmethods', 'analisapost_author_contact_methods' );

// =========================================================================
// 8. PENGATURAN ANALISAPOST DI DASHBOARD (PROFIL, KONTAK, MEDSOS, PEMBAYARAN)
// =========================================================================
function analisapost_default_options(): array {
    return array(
        'slogan'           => 'Simple and Independent',
        'profil_singkat'   => 'Media online independen di bawah PT Mata Analisa Media yang menyajikan informasi aktual, berimbang, dan berpegang teguh pada Kode Etik Jurnalistik Indonesia.',
        'alamat'           => 'Surabaya, Jawa Timur - Indonesia',
        'email'            => 'redaksi@analisapost.com',
        'telepon'          => '082221118158',
        'whatsapp'         => '6282221118158',
        'whatsapp_display' => '082221118158',
        'facebook'         => 'https://facebook.com/analisapost',
        'instagram'        => 'https://instagram.com/analisapost',
        'tiktok'           => 'https://tiktok.com/@analisapost',
        'youtube'          => 'https://youtube.com/@analisapost',
        'twitter'          => 'https://x.com/analisapost',
        'bank_info'        => 'Bank BCA 1234567890 a.n. PT Mata Analisa Media',
        'qris_info'        => 'QRIS Resmi PT Mata Analisa Media (Konfirmasi bukti via WhatsApp Redaksi)',
        'login_slug'       => 'login-redaksi',
        'hide_wp_login'    => '1',
    );
}

function analisapost_get_option( string $key, string $fallback = '' ): string {
    $defaults     = analisapost_default_options();
    $saved        = get_option( 'analisapost_settings', array() );
    $legacy_dummy = array( '(031) 1234-5678', '6281234567890', '+62 812-3456-7890', 'masuk-redaksi' );
    if ( is_array( $saved ) && isset( $saved[ $key ] ) && $saved[ $key ] !== '' && ! in_array( (string) $saved[ $key ], $legacy_dummy, true ) ) {
        return (string) $saved[ $key ];
    }
    $mod = get_theme_mod( 'ap_' . $key, '' );
    if ( is_string( $mod ) && $mod !== '' && ! in_array( $mod, $legacy_dummy, true ) ) {
        return $mod;
    }
    if ( isset( $defaults[ $key ] ) ) {
        return (string) $defaults[ $key ];
    }
    return $fallback;
}

// Daftarkan Halaman Menu "Pengaturan AnalisaPost" di WP-Admin Dashboard
function analisapost_register_admin_menu(): void {
    add_menu_page(
        'Pengaturan AnalisaPost',
        'AnalisaPost',
        'manage_options',
        'analisapost-settings',
        'analisapost_settings_page_html',
        'dashicons-admin-site-alt3',
        3
    );
}
add_action( 'admin_menu', 'analisapost_register_admin_menu' );

function analisapost_settings_page_html(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $notice = '';

    // Simpan Pengaturan Kontak, Profil & Portal Redaksi
    if ( isset( $_POST['ap_save_settings'] ) && check_admin_referer( 'ap_settings_action', 'ap_settings_nonce' ) ) {
        $defaults = analisapost_default_options();
        $new_opts = array();
        foreach ( array_keys( $defaults ) as $k ) {
            if ( $k === 'hide_wp_login' ) {
                $new_opts[ $k ] = isset( $_POST['hide_wp_login'] ) ? '1' : '0';
                continue;
            }
            if ( isset( $_POST[ $k ] ) ) {
                if ( $k === 'login_slug' ) {
                    $clean_slug = sanitize_title( (string) $_POST[ $k ] );
                    $new_opts[ $k ] = ! empty( $clean_slug ) ? $clean_slug : 'login-redaksi';
                } else {
                    $new_opts[ $k ] = ( $k === 'profil_singkat' || $k === 'alamat' )
                        ? sanitize_textarea_field( (string) $_POST[ $k ] )
                        : sanitize_text_field( (string) $_POST[ $k ] );
                }
            }
        }
        update_option( 'analisapost_settings', $new_opts );
        $notice = 'Pengaturan Profil, Kontak, Media Sosial & Portal Redaksi berhasil disimpan.';
    }

    // Buat Akun Redaktur Baru (1-Klik dengan Role Khusus White-Label)
    $error_notice = '';
    if ( isset( $_POST['ap_create_redaktur'] ) && check_admin_referer( 'ap_redaktur_action', 'ap_redaktur_nonce' ) ) {
        $r_user = sanitize_user( (string) ( $_POST['r_username'] ?? '' ) );
        $r_name = sanitize_text_field( (string) ( $_POST['r_display_name'] ?? '' ) );
        $r_mail = sanitize_email( (string) ( $_POST['r_email'] ?? '' ) );
        $r_pass = (string) ( $_POST['r_password'] ?? '' );

        if ( empty( $r_user ) || empty( $r_mail ) || empty( $r_pass ) ) {
            $error_notice = 'Username, Email, dan Kata Sandi Redaktur wajib diisi.';
        } elseif ( username_exists( $r_user ) || email_exists( $r_mail ) ) {
            $error_notice = 'Username atau Email sudah terdaftar. Gunakan yang lain.';
        } else {
            $uid = wp_insert_user( array(
                'user_login'   => $r_user,
                'user_pass'    => $r_pass,
                'user_email'   => $r_mail,
                'display_name' => $r_name ?: $r_user,
                'role'         => 'redaktur_analisapost',
            ) );
            if ( is_wp_error( $uid ) ) {
                $error_notice = $uid->get_error_message();
            } else {
                update_user_meta( (int) $uid, 'ap_jabatan', 'Redaktur AnalisaPost' );
                $notice = 'Akun Redaktur "' . $r_user . '" berhasil dibuat! Berikan URL login: ' . home_url( '/' . analisapost_get_option( 'login_slug', 'login-redaksi' ) . '/' );
            }
        }
    }

    // Sinkronkan Struktur Kategori, Subkategori, Regional, Galeri Foto & Halaman Info
    if ( isset( $_POST['ap_run_seeder'] ) && check_admin_referer( 'ap_seeder_action', 'ap_seeder_nonce' ) ) {
        analisapost_seed_full_structure( true );
        $notice = 'Seluruh Kategori Utama, Subkategori, Wilayah Regional, Kategori Galeri Foto, dan Halaman Informasi resmi AnalisaPost berhasil disinkronkan!';
    }

    $current_login_slug = analisapost_get_option( 'login_slug', 'login-redaksi' );
    $current_login_url  = home_url( '/' . $current_login_slug . '/' );
    $hide_wp_login      = analisapost_get_option( 'hide_wp_login', '1' ) === '1';
    ?>
    <div class="wrap">
        <h1>Pengaturan Portal Berita AnalisaPost</h1>
        <p>Edit profil singkat redaksi, informasi kontak, tautan media sosial, rekening Galeri Foto, serta Portal Login Redaksi (White-Label).</p>

        <?php if ( ! empty( $notice ) ) : ?>
            <div class="notice notice-success is-dismissible"><p><strong><?php echo esc_html( $notice ); ?></strong></p></div>
        <?php endif; ?>
        <?php if ( ! empty( $error_notice ) ) : ?>
            <div class="notice notice-error is-dismissible"><p><strong><?php echo esc_html( $error_notice ); ?></strong></p></div>
        <?php endif; ?>

        <div style="display:grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start; margin-top: 16px;">
            <form method="post" style="background:#fff; padding:20px 24px; border:1px solid #ccd0d4; border-radius:8px;">
                <?php wp_nonce_field( 'ap_settings_action', 'ap_settings_nonce' ); ?>
                <h2>Identitas, Kontak, Media Sosial &amp; URL Login Redaksi</h2>
                <table class="form-table">
                    <tr>
                        <th><label for="login_slug">URL Login Kustom Redaksi</label></th>
                        <td>
                            <code><?php echo esc_html( home_url( '/' ) ); ?></code>
                            <input type="text" id="login_slug" name="login_slug" value="<?php echo esc_attr( $current_login_slug ); ?>" class="regular-text" style="width:180px;" />
                            <p class="description">URL Login aktif saat ini: <a href="<?php echo esc_url( $current_login_url ); ?>" target="_blank"><strong><?php echo esc_html( $current_login_url ); ?></strong></a> (atau <code><?php echo esc_html( home_url( '/?portal=' . $current_login_slug ) ); ?></code>)</p>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="hide_wp_login">Sembunyikan Login WordPress</label></th>
                        <td>
                            <label>
                                <input type="checkbox" id="hide_wp_login" name="hide_wp_login" value="1" <?php checked( $hide_wp_login ); ?> />
                                <strong>Aktifkan proteksi</strong> — Blokir akses langsung ke <code>/wp-login.php</code> &amp; <code>/wp-admin</code> (tampilkan 404 bagi yang belum login).
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="slogan">Slogan</label></th>
                        <td><input type="text" id="slogan" name="slogan" value="<?php echo esc_attr( analisapost_get_option( 'slogan' ) ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th><label for="profil_singkat">Profil Singkat Footer</label></th>
                        <td><textarea id="profil_singkat" name="profil_singkat" rows="3" class="large-text"><?php echo esc_textarea( analisapost_get_option( 'profil_singkat' ) ); ?></textarea></td>
                    </tr>
                    <tr>
                        <th><label for="alamat">Alamat Kantor Redaksi</label></th>
                        <td><textarea id="alamat" name="alamat" rows="2" class="large-text"><?php echo esc_textarea( analisapost_get_option( 'alamat' ) ); ?></textarea></td>
                    </tr>
                    <tr>
                        <th><label for="email">Email Resmi (Otomatis jadi tautan)</label></th>
                        <td><input type="email" id="email" name="email" value="<?php echo esc_attr( analisapost_get_option( 'email' ) ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th><label for="telepon">Nomor Telepon</label></th>
                        <td><input type="text" id="telepon" name="telepon" value="<?php echo esc_attr( analisapost_get_option( 'telepon' ) ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th><label for="whatsapp">Nomor WhatsApp (Format 628xxx)</label></th>
                        <td><input type="text" id="whatsapp" name="whatsapp" value="<?php echo esc_attr( analisapost_get_option( 'whatsapp' ) ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th><label for="whatsapp_display">Tampilan Nomor WhatsApp</label></th>
                        <td><input type="text" id="whatsapp_display" name="whatsapp_display" value="<?php echo esc_attr( analisapost_get_option( 'whatsapp_display' ) ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr><th><label for="facebook">Facebook Resmi</label></th><td><input type="url" id="facebook" name="facebook" value="<?php echo esc_attr( analisapost_get_option( 'facebook' ) ); ?>" class="large-text" /></td></tr>
                    <tr><th><label for="instagram">Instagram Resmi</label></th><td><input type="url" id="instagram" name="instagram" value="<?php echo esc_attr( analisapost_get_option( 'instagram' ) ); ?>" class="large-text" /></td></tr>
                    <tr><th><label for="tiktok">TikTok Resmi</label></th><td><input type="url" id="tiktok" name="tiktok" value="<?php echo esc_attr( analisapost_get_option( 'tiktok' ) ); ?>" class="large-text" /></td></tr>
                    <tr><th><label for="youtube">YouTube Resmi</label></th><td><input type="url" id="youtube" name="youtube" value="<?php echo esc_attr( analisapost_get_option( 'youtube' ) ); ?>" class="large-text" /></td></tr>
                    <tr><th><label for="twitter">X / Twitter Resmi</label></th><td><input type="url" id="twitter" name="twitter" value="<?php echo esc_attr( analisapost_get_option( 'twitter' ) ); ?>" class="large-text" /></td></tr>
                    <tr><th><label for="bank_info">Rekening Bank (Galeri Foto)</label></th><td><input type="text" id="bank_info" name="bank_info" value="<?php echo esc_attr( analisapost_get_option( 'bank_info' ) ); ?>" class="large-text" /></td></tr>
                    <tr><th><label for="qris_info">Keterangan QRIS (Galeri Foto)</label></th><td><input type="text" id="qris_info" name="qris_info" value="<?php echo esc_attr( analisapost_get_option( 'qris_info' ) ); ?>" class="large-text" /></td></tr>
                </table>
                <p><button type="submit" name="ap_save_settings" class="button button-primary button-large">Simpan Pengaturan</button></p>
            </form>

            <div style="display:flex; flex-direction:column; gap:20px;">
                <!-- KARTU BUAT AKUN REDAKTUR BARU -->
                <div style="background:#fff; padding:20px 24px; border:1px solid #0B4D9C; border-radius:8px;">
                    <h2 style="margin-top:0;color:#0B4D9C;">👤 Buat Akun Redaktur Baru</h2>
                    <p style="font-size:12.5px;color:#475569;">Akun dengan peran <strong>Redaktur AnalisaPost</strong> otomatis diarahkan ke aplikasi mandiri <a href="<?php echo esc_url( home_url( '/ruang-redaksi/' ) ); ?>" target="_blank"><strong>/ruang-redaksi/</strong></a> (100% bebas /wp-admin/ &amp; WordPress).</p>
                    <form method="post">
                        <?php wp_nonce_field( 'ap_redaktur_action', 'ap_redaktur_nonce' ); ?>
                        <p><label><strong>Username</strong><br><input type="text" name="r_username" required placeholder="misal: redaktur1" style="width:100%;" /></label></p>
                        <p><label><strong>Nama Tampilan (Penulis)</strong><br><input type="text" name="r_display_name" required placeholder="misal: Budi Redaktur" style="width:100%;" /></label></p>
                        <p><label><strong>Email</strong><br><input type="email" name="r_email" required placeholder="budi@analisapost.com" style="width:100%;" /></label></p>
                        <p><label><strong>Kata Sandi</strong><br><input type="text" name="r_password" required placeholder="Minimal 8 karakter" style="width:100%;" /></label></p>
                        <p><button type="submit" name="ap_create_redaktur" class="button button-primary" style="width:100%;">+ Buat Akun Redaktur</button></p>
                    </form>
                </div>

                <!-- KARTU SINKRONISASI STRUKTUR -->
                <div style="background:#fff; padding:20px 24px; border:1px solid #ccd0d4; border-radius:8px;">
                    <h2 style="margin-top:0;">Sinkronisasi Struktur Web</h2>
                    <p>Klik tombol di bawah untuk memastikan seluruh struktur resmi AnalisaPost tercipta lengkap di database (aman dijalankan berulang, tidak menghapus data lama):</p>
                    <ul style="list-style:disc; padding-left:18px; line-height:1.6;">
                        <li><strong>19 Kategori Utama &amp; 80+ Subkategori</strong> (lengkap dengan slug &amp; deskripsi SEO)</li>
                        <li><strong>8 Kanal Regional</strong> (Jawa Timur, Surabaya, Malang, Bali, Jawa Barat, Jakarta, Sulawesi, Sumatera)</li>
                        <li><strong>8 Subkategori Galeri Foto</strong></li>
                        <li><strong>Halaman Tentang Kami, Redaksi &amp; Layanan Footer</strong></li>
                    </ul>
                    <form method="post" style="margin-top:16px;">
                        <?php wp_nonce_field( 'ap_seeder_action', 'ap_seeder_nonce' ); ?>
                        <button type="submit" name="ap_run_seeder" class="button button-secondary button-large" style="width:100%;">🔄 Sinkronkan Struktur &amp; Flush Permalink</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
}

// =========================================================================
// 9. AUTO-SEEDER STRUKTUR KATEGORI, SUBKATEGORI, REGIONAL, GALERI FOTO & HALAMAN
// =========================================================================
function analisapost_seed_full_structure( bool $force = false ): void {
    if ( ! $force && get_option( 'analisapost_structure_seeded_v2' ) === 'done' ) {
        return;
    }

    // A. Daftar Lengkap Kategori Utama & Subkategori sesuai dokumen resmi
    $categories_tree = array(
        'nasional' => array(
            'name' => 'Nasional',
            'desc' => 'Berita terkini seputar pemerintahan, kebijakan publik, BUMN/BUMD, dan isu nasional Indonesia.',
            'subs' => array( 'Pemerintahan', 'Kebijakan Publik', 'BUMN/BUMD', 'Isu Nasional' ),
        ),
        'politik' => array(
            'name' => 'Politik',
            'desc' => 'Informasi pemilu, pilkada, partai politik, dan dinamika perpolitikan nasional maupun daerah.',
            'subs' => array( 'Pemilu dan Pilkada', 'Partai Politik', 'Dinamika Politik' ),
        ),
        'hukum-kriminal' => array(
            'name' => 'Hukum & Kriminal',
            'desc' => 'Liputan penegakan hukum, kriminal, korupsi, peradilan, serta hukum dan hak asasi manusia.',
            'subs' => array( 'Penegakan Hukum', 'Kriminal', 'Korupsi', 'Peradilan', 'Hukum dan HAM' ),
        ),
        'peristiwa' => array(
            'name' => 'Peristiwa',
            'desc' => 'Kabar peristiwa terkini meliputi kecelakaan, bencana, kejadian daerah, dan kejadian nasional.',
            'subs' => array( 'Kecelakaan', 'Bencana', 'Kejadian Daerah', 'Kejadian Nasional' ),
        ),
        'ekonomi-bisnis' => array(
            'name' => 'Ekonomi & Bisnis',
            'desc' => 'Berita ekonomi makro, keuangan, investasi, perdagangan, dan perkembangan industri.',
            'subs' => array( 'Ekonomi Makro', 'Keuangan', 'Investasi', 'Perdagangan', 'Industri' ),
        ),
        'umkm' => array(
            'name' => 'UMKM',
            'desc' => 'Liputan usaha mikro, produk lokal, kuliner UMKM, profil pengusaha, dan dunia kewirausahaan.',
            'subs' => array( 'Usaha Mikro', 'Produk Lokal', 'Kuliner UMKM', 'Profil Pengusaha', 'Kewirausahaan' ),
        ),
        'pariwisata' => array(
            'name' => 'Pariwisata',
            'desc' => 'Panduan destinasi wisata, travel & itinerary, hotel & penginapan, serta agen perjalanan.',
            'subs' => array( 'Destinasi Wisata', 'Travel & Itinerary', 'Hotel & Penginapan', 'Agen Perjalanan' ),
        ),
        'pendidikan' => array(
            'name' => 'Pendidikan',
            'desc' => 'Berita sekolah, perguruan tinggi, informasi beasiswa, pendidikan karakter, riset dan inovasi.',
            'subs' => array( 'Sekolah', 'Perguruan Tinggi', 'Beasiswa', 'Pendidikan Karakter', 'Riset dan Inovasi' ),
        ),
        'kesehatan' => array(
            'name' => 'Kesehatan',
            'desc' => 'Informasi kesehatan, layanan kesehatan, tips pola hidup sehat, dan konsultasi medis.',
            'subs' => array( 'Informasi Kesehatan', 'Layanan Kesehatan', 'Pola Hidup Sehat', 'Konsultasi' ),
        ),
        'lifestyle' => array(
            'name' => 'Lifestyle',
            'desc' => 'Artikel gaya hidup, fashion, kecantikan, kuliner, resep, inspirasi, ramalan bintang, dan shio.',
            'subs' => array( 'Gaya Hidup', 'Fashion', 'Kecantikan', 'Kuliner', 'Resep', 'Inspirasi', 'Ramalan Bintang', 'Shio' ),
        ),
        'seni-budaya' => array(
            'name' => 'Seni & Budaya',
            'desc' => 'Liputan seni pertunjukan, budaya daerah, tradisi dan warisan, komunitas seni, event budaya, cerpen, puisi, dan esai sastra.',
            'subs' => array( 'Seni Pertunjukan', 'Budaya Daerah', 'Tradisi dan Warisan', 'Komunitas Seni', 'Event Budaya', 'Cerpen', 'Puisi', 'Esai Sastra' ),
        ),
        'olahraga' => array(
            'name' => 'Olahraga',
            'desc' => 'Berita sepak bola, olahraga nasional, turnamen, dan profil atlet berprestasi.',
            'subs' => array( 'Sepak Bola', 'Olahraga Nasional', 'Turnamen', 'Profil Atlet' ),
        ),
        'teknologi-otomotif' => array(
            'name' => 'Teknologi & Otomotif',
            'desc' => 'Perkembangan teknologi digital, gadget, AI dan inovasi, otomotif, serta transportasi modern.',
            'subs' => array( 'Teknologi Digital', 'Gadget', 'AI dan Inovasi', 'Otomotif', 'Transportasi' ),
        ),
        'properti-arsitektur' => array(
            'name' => 'Properti & Arsitektur',
            'desc' => 'Berita properti, perumahan, arsitektur, desain interior, dan pembangunan infrastruktur.',
            'subs' => array( 'Properti', 'Perumahan', 'Arsitektur', 'Interior', 'Infrastruktur' ),
        ),
        'lingkungan' => array(
            'name' => 'Lingkungan',
            'desc' => 'Liputan lingkungan hidup, energi terbarukan, konservasi alam, dan mitigasi kebencanaan.',
            'subs' => array( 'Lingkungan Hidup', 'Energi Terbarukan', 'Konservasi', 'Kebencanaan' ),
        ),
        'feature-sosok' => array(
            'name' => 'Feature & Sosok',
            'desc' => 'Profil tokoh, kisah inspiratif, dan liputan mendalam human interest.',
            'subs' => array( 'Profil Tokoh', 'Kisah Inspiratif', 'Human Interest' ),
        ),
        'opini' => array(
            'name' => 'Opini',
            'desc' => 'Kumpulan opini publik, esai pemikiran, dan kolom penulis AnalisaPost.',
            'subs' => array( 'Opini Publik', 'Esai', 'Kolom' ),
        ),
        'aspirasi-warga' => array(
            'name' => 'Aspirasi Warga',
            'desc' => 'Kanal suara masyarakat, pengaduan warga, pelayanan publik, dan aspirasi daerah.',
            'subs' => array( 'Suara Masyarakat', 'Pengaduan', 'Pelayanan Publik', 'Aspirasi Daerah' ),
        ),
        'internasional' => array(
            'name' => 'Internasional',
            'desc' => 'Berita politik dunia, ekonomi global, dan peristiwa internasional terkini.',
            'subs' => array( 'Politik Dunia', 'Ekonomi Global', 'Peristiwa Dunia' ),
        ),
        'video' => array(
            'name' => 'Video',
            'desc' => 'Liputan video jurnalistik, dokumenter singkat, dan tayangan resmi Video AnalisaPost.',
            'subs' => array(),
        ),
    );

    foreach ( $categories_tree as $slug => $data ) {
        $parent_term = term_exists( $slug, 'category' );
        if ( ! $parent_term ) {
            $parent_term = term_exists( $data['name'], 'category' );
        }
        if ( ! $parent_term ) {
            $parent_term = wp_insert_term( $data['name'], 'category', array(
                'slug'        => $slug,
                'description' => $data['desc'],
            ) );
        } elseif ( is_array( $parent_term ) && ! empty( $parent_term['term_id'] ) ) {
            $existing = get_term( (int) $parent_term['term_id'], 'category' );
            if ( $existing && ! is_wp_error( $existing ) && empty( $existing->description ) ) {
                wp_update_term( (int) $parent_term['term_id'], 'category', array( 'description' => $data['desc'] ) );
            }
        }

        if ( is_wp_error( $parent_term ) || empty( $parent_term['term_id'] ) ) {
            continue;
        }
        $parent_id = (int) $parent_term['term_id'];

        foreach ( $data['subs'] as $sub_name ) {
            $sub_slug = sanitize_title( $sub_name );
            if ( ! term_exists( $sub_slug, 'category' ) && ! term_exists( $sub_name, 'category' ) ) {
                wp_insert_term( $sub_name, 'category', array(
                    'slug'        => $sub_slug,
                    'parent'      => $parent_id,
                    'description' => 'Berita dan liputan terkini rubrik ' . $sub_name . ' di kanal ' . $data['name'] . ' AnalisaPost.',
                ) );
            }
        }
    }

    // B. Wilayah Regional (Taksonomi 'regional' -> /regional/<slug>/)
    $regionals = array(
        'jawa-timur' => array( 'name' => 'Jawa Timur', 'desc' => 'Berita Regional Jawa Timur: berita aktual dari seluruh kabupaten dan kota di Jawa Timur.' ),
        'surabaya'   => array( 'name' => 'Surabaya', 'desc' => 'Berita Regional Surabaya: berita kota pahlawan, pemerintahan daerah, ekonomi, dan peristiwa terkini.' ),
        'malang'     => array( 'name' => 'Malang', 'desc' => 'Berita Regional Malang Raya: informasi wisata, pendidikan, budaya, dan berita harian Malang.' ),
        'bali'       => array( 'name' => 'Bali', 'desc' => 'Berita Regional Bali: berita pariwisata, seni budaya, UMKM, dan peristiwa terkini Pulau Dewata.' ),
        'jawa-barat' => array( 'name' => 'Jawa Barat', 'desc' => 'Berita Regional Jawa Barat: berita terkini Bandung dan seluruh wilayah Jawa Barat.' ),
        'jakarta'    => array( 'name' => 'Jakarta', 'desc' => 'Berita Regional DKI Jakarta: dinamika ibu kota, kebijakan publik, ekonomi, dan peristiwa.' ),
        'sulawesi'   => array( 'name' => 'Sulawesi', 'desc' => 'Berita Regional Sulawesi: berita kontributor dari berbagai provinsi di Pulau Sulawesi.' ),
        'sumatera'   => array( 'name' => 'Sumatera', 'desc' => 'Berita Regional Sumatera: informasi aktual ekonomi, pembangunan, dan peristiwa Pulau Sumatera.' ),
    );
    foreach ( $regionals as $r_slug => $r_data ) {
        if ( ! term_exists( $r_slug, 'regional' ) ) {
            wp_insert_term( $r_data['name'], 'regional', array(
                'slug'        => $r_slug,
                'description' => $r_data['desc'],
            ) );
        }
    }

    // C. Kategori Galeri Foto
    $photo_cats = array(
        'berita-press-photo'   => array( 'name' => 'Berita / Press Photo', 'desc' => 'Foto peristiwa dan dokumentasi jurnalistik resmi AnalisaPost.' ),
        'event-kegiatan'       => array( 'name' => 'Event & Kegiatan', 'desc' => 'Dokumentasi seminar, konser, festival, dan acara pelantikan.' ),
        'pariwisata-foto'      => array( 'name' => 'Pariwisata', 'desc' => 'Foto pemandangan alam, hotel, dan destinasi wisata unggulan.' ),
        'seni-budaya-foto'     => array( 'name' => 'Seni & Budaya', 'desc' => 'Dokumentasi tari tradisional, upacara adat, dan kesenian daerah.' ),
        'umkm-ekonomi-foto'    => array( 'name' => 'UMKM & Ekonomi', 'desc' => 'Foto produk lokal, aktivitas usaha mikro, dan kuliner nusantara.' ),
        'lifestyle-masyarakat' => array( 'name' => 'Lifestyle & Masyarakat', 'desc' => 'Potret kehidupan masyarakat dan aktivitas sehari-hari.' ),
        'olahraga-foto'        => array( 'name' => 'Olahraga', 'desc' => 'Dokumentasi pertandingan, turnamen, dan kegiatan olahraga.' ),
        'properti-arsitektur-foto' => array( 'name' => 'Properti & Arsitektur', 'desc' => 'Foto bangunan modern, interior, dan desain arsitektur.' ),
    );
    foreach ( $photo_cats as $p_slug => $p_data ) {
        if ( ! term_exists( $p_slug, 'kategori_foto' ) ) {
            wp_insert_term( $p_data['name'], 'kategori_foto', array(
                'slug'        => $p_slug,
                'description' => $p_data['desc'],
            ) );
        }
    }

    // D. Halaman Informasi & Layanan Footer (jika belum ada)
    $pages = array(
        'tentang-kami'         => 'Tentang Kami',
        'susunan-redaksi'      => 'Susunan Redaksi',
        'pedoman-media-siber'  => 'Pedoman Media Siber',
        'kode-etik-jurnalistik'=> 'Kode Etik Jurnalistik',
        'kebijakan-privasi'    => 'Kebijakan Privasi',
        'pasang-iklan'         => 'Pasang Iklan',
        'kerjasama'            => 'Kerjasama',
        'liputan-event'        => 'Liputan & Event',
        'rilis'                => 'Kirim Rilis',
        'kontributor'          => 'Gabung Kontributor',
    );
    foreach ( $pages as $pg_slug => $pg_title ) {
        if ( ! get_page_by_path( $pg_slug ) ) {
            wp_insert_post( array(
                'post_type'    => 'page',
                'post_title'   => $pg_title,
                'post_name'    => $pg_slug,
                'post_status'  => 'publish',
                'post_content' => '<p>Halaman resmi <strong>' . esc_html( $pg_title ) . '</strong> AnalisaPost (PT Mata Analisa Media). Silakan sunting konten halaman ini melalui WP-Admin → Laman.</p>',
            ) );
        }
    }

    update_option( 'analisapost_structure_seeded_v2', 'done' );
    flush_rewrite_rules();
}
add_action( 'init', function(): void {
    if ( get_option( 'analisapost_structure_seeded_v2' ) !== 'done' ) {
        analisapost_seed_full_structure( false );
    }
}, 20 );
add_action( 'after_switch_theme', function(): void {
    analisapost_seed_full_structure( true );
} );

// =========================================================================
// 10. SEO META TAGS (SLUG & DESKRIPSI KATEGORI, REGIONAL, SINGLE, AUTHOR)
// =========================================================================
function analisapost_seo_meta_tags(): void {
    $desc = analisapost_get_option( 'profil_singkat' );
    if ( is_category() || is_tax( 'regional' ) || is_tax( 'kategori_foto' ) ) {
        $term = get_queried_object();
        if ( $term instanceof \WP_Term && ! empty( $term->description ) ) {
            $desc = wp_strip_all_tags( $term->description );
        }
    } elseif ( is_singular() ) {
        $excerpt = get_the_excerpt();
        if ( ! empty( $excerpt ) ) {
            $desc = wp_strip_all_tags( $excerpt );
        }
    } elseif ( is_author() ) {
        $author_bio = get_the_author_meta( 'description' );
        if ( ! empty( $author_bio ) ) {
            $desc = wp_strip_all_tags( $author_bio );
        }
    }
    $desc = mb_substr( trim( $desc ), 0, 160 );
    if ( ! empty( $desc ) ) {
        echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'analisapost_seo_meta_tags', 5 );

// =========================================================================
// 11. HELPER FUNCTIONS (LINK KATEGORI, REGIONAL, VIEWS, READING TIME)
// =========================================================================
function analisapost_get_cat_term_by_slugs( array $slugs ): ?\WP_Term {
    foreach ( $slugs as $slug ) {
        $term = get_category_by_slug( $slug );
        if ( $term instanceof \WP_Term ) {
            return $term;
        }
    }
    return null;
}

function analisapost_get_cat_link_by_slug( string $slug, array $alt_slugs = array() ): string {
    $all = array_merge( array( $slug ), $alt_slugs );
    $term = analisapost_get_cat_term_by_slugs( $all );
    if ( $term instanceof \WP_Term ) {
        $link = get_category_link( $term->term_id );
        if ( is_string( $link ) ) {
            return $link;
        }
    }
    return home_url( '/category/' . $slug . '/' );
}

function analisapost_get_regional_link( string $slug ): string {
    $term = get_term_by( 'slug', $slug, 'regional' );
    if ( $term instanceof \WP_Term ) {
        $link = get_term_link( $term );
        if ( is_string( $link ) ) {
            return $link;
        }
    }
    return home_url( '/regional/' . $slug . '/' );
}

function analisapost_format_rupiah( int $amount ): string {
    return 'Rp ' . number_format( $amount, 0, ',', '.' );
}

// Hitung View Artikel (Untuk Widget Terpopuler Otomatis)
function analisapost_track_post_views( int $post_id = 0 ): void {
    if ( ! is_single() ) return;
    if ( empty( $post_id ) ) {
        $post = get_post();
        $post_id = $post ? (int) $post->ID : 0;
    }
    if ( ! $post_id ) return;

    $views = (int) get_post_meta( $post_id, 'analisapost_views', true );
    $views = ( $views <= 0 ) ? 1 : $views + 1;
    update_post_meta( $post_id, 'analisapost_views', $views );
}
add_action( 'wp_head', function(): void {
    if ( is_single() ) {
        analisapost_track_post_views( (int) get_the_ID() );
    }
} );

function analisapost_get_post_views( int $post_id ): string {
    $views = (int) get_post_meta( $post_id, 'analisapost_views', true );
    return ( $views <= 0 ) ? '0' : number_format_i18n( $views );
}

function analisapost_reading_time( int $post_id = 0 ): int {
    if ( $post_id <= 0 ) {
        $post_id = (int) get_the_ID();
    }
    $content = (string) get_post_field( 'post_content', $post_id );
    if ( empty( $content ) ) {
        return 1;
    }
    $word_count = str_word_count( strip_tags( $content ) );
    $reading_time = (int) ceil( $word_count / 200 );
    return max( 1, $reading_time );
}

function analisapost_get_youtube_embed( string $url ): string {
    if ( empty( $url ) ) return '';
    if ( preg_match( '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $m ) ) {
        return 'https://www.youtube.com/embed/' . $m[1];
    }
    return '';
}

// =========================================================================
// 12. MODUL PORTAL REDAKSI WHITE-LABEL, CUSTOM LOGIN & RUANG REDAKSI MANDIRI
// =========================================================================
$ap_redaksi_module = get_template_directory() . '/inc/redaksi-portal.php';
if ( file_exists( $ap_redaksi_module ) ) {
    require_once $ap_redaksi_module;
}
$ap_newsroom_app = get_template_directory() . '/inc/ruang-redaksi-app.php';
if ( file_exists( $ap_newsroom_app ) ) {
    require_once $ap_newsroom_app;
}
