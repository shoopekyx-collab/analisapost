<?php
/**
 * Archive Template: Galeri Foto & Penjualan Foto AnalisaPost (/galeri-foto/)
 * Fitur sesuai spesifikasi halaman 2 & 3:
 * - Grid foto + 8 Subkategori
 * - Watermark otomatis pada preview foto
 * - Pilihan Lisensi: Pribadi, Media/Publikasi, Komersial
 * - Keranjang Belanja + Checkout (Transfer Bank / QRIS)
 * - Nomor Transaksi, Bukti Pembelian & Tautan Unduhan Terproteksi
 */

get_header();

$current_tax  = is_tax( 'kategori_foto' ) ? get_queried_object() : null;
$active_slug  = ( $current_tax instanceof \WP_Term ) ? $current_tax->slug : '';
$photo_terms  = get_terms( array( 'taxonomy' => 'kategori_foto', 'hide_empty' => false ) );
$archive_link = get_post_type_archive_link( 'galeri_foto' ) ?: home_url( '/galeri-foto/' );
$bank_info    = analisapost_get_option( 'bank_info' );
$qris_info    = analisapost_get_option( 'qris_info' );
$ap_wa        = analisapost_get_option( 'whatsapp', '6282221118158' );

// Siapkan daftar foto dari database; bila belum ada yang diupload admin, tampilkan contoh katalog interaktif
$catalog_items = array();
if ( have_posts() ) {
    while ( have_posts() ) {
        the_post();
        $pid = (int) get_the_ID();
        $p_terms = get_the_terms( $pid, 'kategori_foto' );
        $p_cat   = ( ! empty( $p_terms ) && ! is_wp_error( $p_terms ) ) ? $p_terms[0]->name : 'Berita / Press Photo';
        $catalog_items[] = array(
            'id'              => $pid,
            'title'           => get_the_title(),
            'desc'            => wp_strip_all_tags( get_the_excerpt() ?: get_the_content() ),
            'permalink'       => get_permalink(),
            'cat'             => $p_cat,
            'img'             => get_the_post_thumbnail_url( $pid, 'large' ) ?: 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=800&q=80',
            'harga_pribadi'   => (int) get_post_meta( $pid, '_foto_harga_pribadi', true ) ?: 50000,
            'harga_media'     => (int) get_post_meta( $pid, '_foto_harga_media', true ) ?: 150000,
            'harga_komersial' => (int) get_post_meta( $pid, '_foto_harga_komersial', true ) ?: 350000,
            'fotografer'      => (string) get_post_meta( $pid, '_foto_fotografer', true ) ?: get_the_author(),
            'kredit'          => (string) get_post_meta( $pid, '_foto_kredit', true ) ?: 'AnalisaPost Photo',
            'resolusi'        => (string) get_post_meta( $pid, '_foto_resolusi', true ) ?: '4000 x 2667 px (JPG High-Res)',
            'hak_cipta'       => (string) get_post_meta( $pid, '_foto_hak_cipta', true ) ?: 'Hak cipta resmi PT Mata Analisa Media — Izin publikasi terverifikasi',
        );
    }
}

$is_demo_catalog = empty( $catalog_items );
if ( $is_demo_catalog ) {
    $catalog_items = array(
        array(
            'id' => 9001, 'title' => 'Aksi Jurnalistik Liputan Gedung Negara Grahadi Surabaya',
            'desc' => 'Dokumentasi peristiwa jurnalistik di pusat pemerintahan Jawa Timur dengan sudut pandang editorial tajam.',
            'permalink' => '#demo-foto', 'cat' => 'Berita / Press Photo',
            'img' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=800&q=80',
            'harga_pribadi' => 50000, 'harga_media' => 150000, 'harga_komersial' => 350000,
            'fotografer' => 'Tim Foto Redaksi', 'kredit' => 'AnalisaPost Photo / Surabaya',
            'resolusi' => '5472 x 3648 px (JPG RAW-Export)', 'hak_cipta' => 'Hak cipta resmi PT Mata Analisa Media — Izin publikasi terverifikasi',
        ),
        array(
            'id' => 9002, 'title' => 'Pesona Danau Beratan Bedugul Bali di Pagi Hari',
            'desc' => 'Foto lanskap destinasi wisata unggulan Pulau Dewata dengan cahaya matahari pagi yang jernih.',
            'permalink' => '#demo-foto', 'cat' => 'Pariwisata',
            'img' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80',
            'harga_pribadi' => 75000, 'harga_media' => 200000, 'harga_komersial' => 450000,
            'fotografer' => 'Putu Mahendra', 'kredit' => 'AnalisaPost Photo / Biro Bali',
            'resolusi' => '6000 x 4000 px (JPG High-Res)', 'hak_cipta' => 'Hak cipta resmi PT Mata Analisa Media — Izin publikasi terverifikasi',
        ),
        array(
            'id' => 9003, 'title' => 'Panorama Gunung Bromo & Lautan Pasir Jawa Timur',
            'desc' => 'Keindahan kaldera Tengger dan kabut tipis fajar yang cocok untuk publikasi wisata & komersial.',
            'permalink' => '#demo-foto', 'cat' => 'Pariwisata',
            'img' => 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=800&q=80',
            'harga_pribadi' => 75000, 'harga_media' => 200000, 'harga_komersial' => 450000,
            'fotografer' => 'Arif Hidayat', 'kredit' => 'AnalisaPost Photo / Malang',
            'resolusi' => '5800 x 3866 px (JPG High-Res)', 'hak_cipta' => 'Hak cipta resmi PT Mata Analisa Media — Izin publikasi terverifikasi',
        ),
        array(
            'id' => 9004, 'title' => 'Sentra Pengrajin & Pelaku UMKM Kuliner Lokal Surabaya',
            'desc' => 'Potret aktivitas produksi pelaku UMKM lokal yang menjadi penggerak ekonomi kerakyatan.',
            'permalink' => '#demo-foto', 'cat' => 'UMKM & Ekonomi',
            'img' => 'https://images.unsplash.com/photo-1556742049-0a67c5574f73?auto=format&fit=crop&w=800&q=80',
            'harga_pribadi' => 50000, 'harga_media' => 150000, 'harga_komersial' => 300000,
            'fotografer' => 'Dewi Lestari', 'kredit' => 'AnalisaPost Photo / Ekonomi',
            'resolusi' => '4500 x 3000 px (JPG High-Res)', 'hak_cipta' => 'Hak cipta resmi PT Mata Analisa Media — Model Release Tersedia',
        ),
        array(
            'id' => 9005, 'title' => 'Pertunjukan Seni Tradisi & Warisan Budaya Nusantara',
            'desc' => 'Dokumentasi festival budaya daerah yang menampilkan warna dan gerak tari tradisional.',
            'permalink' => '#demo-foto', 'cat' => 'Seni & Budaya',
            'img' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=800&q=80',
            'harga_pribadi' => 60000, 'harga_media' => 175000, 'harga_komersial' => 400000,
            'fotografer' => 'Raka Pratama', 'kredit' => 'AnalisaPost Photo / Budaya',
            'resolusi' => '5184 x 3456 px (JPG High-Res)', 'hak_cipta' => 'Hak cipta resmi PT Mata Analisa Media — Izin event resmi',
        ),
        array(
            'id' => 9006, 'title' => 'Laga Turnamen Sepak Bola Pembinaan Atlet Muda',
            'desc' => 'Momen aksi lapangan hijau dalam kejuaraan olahraga regional Jawa Timur.',
            'permalink' => '#demo-foto', 'cat' => 'Olahraga',
            'img' => 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=800&q=80',
            'harga_pribadi' => 50000, 'harga_media' => 150000, 'harga_komersial' => 350000,
            'fotografer' => 'Hendra Wijaya', 'kredit' => 'AnalisaPost Photo / Olahraga',
            'resolusi' => '4800 x 3200 px (JPG High-Res)', 'hak_cipta' => 'Hak cipta resmi PT Mata Analisa Media — Akreditasi Pers',
        ),
    );
}
?>

<div class="p-4 md:p-8">

  <!-- HEADER GALERI FOTO -->
  <div class="bg-[#0F172A] text-white rounded-2xl p-6 md:p-8 mb-7 relative overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-4 relative z-10">
      <div>
        <span class="inline-block bg-[#DC2626] text-white text-[10px] font-extrabold px-2.5 py-1 rounded uppercase tracking-wider mb-2">
          ANALISAPOST PHOTO BANK
        </span>
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">
          GALERI FOTO <?php echo ( $current_tax instanceof \WP_Term ) ? '— ' . esc_html( strtoupper( $current_tax->name ) ) : 'ANALISAPOST'; ?>
        </h1>
        <p class="text-xs md:text-sm text-slate-300 mt-1.5 max-w-2xl leading-relaxed">
          Koleksi foto jurnalistik, pariwisata, budaya, UMKM, dan dokumenter resolusi tinggi. Preview foto dilengkapi watermark otomatis; file asli tanpa watermark diberikan melalui tautan unduhan terproteksi setelah pembayaran terverifikasi.
        </p>
      </div>

      <!-- Tombol Keranjang Belanja -->
      <button type="button" id="ap-open-cart-btn" class="bg-[#0B4D9C] hover:bg-[#DC2626] text-white font-extrabold text-xs px-4 py-3 rounded-xl shadow-lg flex items-center gap-2 transition cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <span>Keranjang Foto</span>
        <span id="ap-cart-count" class="bg-[#DC2626] text-white text-[10px] font-black px-2 py-0.5 rounded-full">0</span>
      </button>
    </div>

    <!-- Alur Pembelian 4 Langkah -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-6 pt-5 border-t border-slate-800 text-[11px]">
      <div class="flex items-start gap-2"><span class="w-5 h-5 rounded-full bg-[#DC2626] text-white font-bold flex items-center justify-center shrink-0">1</span><span><strong>Pilih Foto:</strong> Lihat preview foto berwatermark.</span></div>
      <div class="flex items-start gap-2"><span class="w-5 h-5 rounded-full bg-[#0B4D9C] text-white font-bold flex items-center justify-center shrink-0">2</span><span><strong>Pilih Lisensi:</strong> Pribadi, Media/Publikasi, atau Komersial.</span></div>
      <div class="flex items-start gap-2"><span class="w-5 h-5 rounded-full bg-[#0B4D9C] text-white font-bold flex items-center justify-center shrink-0">3</span><span><strong>Pembayaran:</strong> Transfer Bank atau QRIS resmi.</span></div>
      <div class="flex items-start gap-2"><span class="w-5 h-5 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center shrink-0">4</span><span><strong>Foto Asli:</strong> Unduh file resolusi tinggi tanpa watermark.</span></div>
    </div>
  </div>

  <!-- FILTER 8 SUBKATEGORI GALERI FOTO -->
  <div class="flex flex-wrap items-center gap-2 mb-6 text-xs font-bold">
    <a href="<?php echo esc_url( $archive_link ); ?>" class="px-3.5 py-1.5 rounded-full transition <?php echo empty( $active_slug ) ? 'bg-[#0B4D9C] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'; ?>">
      Semua Foto
    </a>
    <?php if ( ! empty( $photo_terms ) && ! is_wp_error( $photo_terms ) ) : foreach ( $photo_terms as $pt ) : ?>
      <a href="<?php echo esc_url( get_term_link( $pt ) ); ?>" class="px-3.5 py-1.5 rounded-full transition <?php echo ( $active_slug === $pt->slug ) ? 'bg-[#DC2626] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-[#0B4D9C] hover:text-white'; ?>">
        <?php echo esc_html( $pt->name ); ?>
      </a>
    <?php endforeach; endif; ?>
  </div>

  <?php if ( $is_demo_catalog ) : ?>
    <div class="mb-5 p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-[#0B4D9C] flex items-center justify-between gap-3">
      <span><strong>Info Admin:</strong> Saat ini menampilkan contoh katalog foto interaktif. Tambahkan foto asli Anda melalui <strong>WP-Admin → Galeri Foto → Upload Foto Baru</strong>.</span>
    </div>
  <?php endif; ?>

  <!-- GRID FOTO -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ( $catalog_items as $item ) :
        $item_json = wp_json_encode( $item );
    ?>
      <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-lg transition flex flex-col justify-between group">
        <div>
          <!-- Foto Preview dengan Watermark Otomatis -->
          <div class="ap-watermark-wrap h-56 bg-slate-900 overflow-hidden cursor-pointer" oncontextmenu="return false;" onclick='apOpenPhotoModal(<?php echo esc_attr( $item_json ); ?>)'>
            <img src="<?php echo esc_url( $item['img'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            <div class="ap-watermark-overlay"></div>
            <span class="absolute top-2.5 left-2.5 z-20 bg-[#DC2626] text-white text-[10px] font-extrabold px-2 py-0.5 rounded uppercase">
              <?php echo esc_html( $item['cat'] ); ?>
            </span>
            <span class="absolute bottom-2.5 right-2.5 z-20 bg-black/75 text-white text-[10px] font-bold px-2 py-0.5 rounded">
              🔍 Preview &amp; Lisensi
            </span>
          </div>

          <!-- Judul, Keterangan & Fotografer -->
          <div class="p-4">
            <h2 class="news-title font-extrabold text-sm md:text-base text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug">
              <?php if ( $item['permalink'] !== '#demo-foto' ) : ?>
                <a href="<?php echo esc_url( $item['permalink'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
              <?php else : ?>
                <button type="button" class="text-left" onclick='apOpenPhotoModal(<?php echo esc_attr( $item_json ); ?>)'><?php echo esc_html( $item['title'] ); ?></button>
              <?php endif; ?>
            </h2>
            <p class="text-xs text-slate-500 mt-1.5 line-clamp-2"><?php echo esc_html( $item['desc'] ); ?></p>
            <div class="text-[11px] text-slate-400 mt-2.5 flex items-center justify-between">
              <span>📷 <?php echo esc_html( $item['fotografer'] ); ?></span>
              <span><?php echo esc_html( $item['kredit'] ); ?></span>
            </div>
          </div>
        </div>

        <!-- Harga & Tombol Pilih Lisensi -->
        <div class="px-4 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
          <div>
            <span class="text-[10px] text-slate-400 uppercase font-bold block">Mulai dari</span>
            <span class="text-sm font-extrabold text-[#0B4D9C]"><?php echo esc_html( analisapost_format_rupiah( (int) $item['harga_pribadi'] ) ); ?></span>
          </div>
          <button type="button" onclick='apOpenPhotoModal(<?php echo esc_attr( $item_json ); ?>)' class="bg-[#0B4D9C] hover:bg-[#DC2626] text-white text-xs font-bold px-3.5 py-2 rounded-lg transition cursor-pointer">
            Pilih Lisensi &amp; Beli
          </button>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <!-- Catatan Penting Hak Cipta (Sesuai PDF Halaman 3) -->
  <div class="mt-8 p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed">
    <strong>Catatan Penting Hak Cipta:</strong> Seluruh foto yang tersedia di Galeri Foto AnalisaPost memiliki kejelasan hak cipta dan izin penggunaan. Penggunaan foto tanpa lisensi resmi atau penghapusan watermark melanggar ketentuan hukum hak cipta yang berlaku.
  </div>

</div>

<!-- MODAL PREVIEW FOTO & PILIH LISENSI -->
<div id="ap-photo-modal" class="hidden fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl max-h-[92vh] overflow-y-auto">
    <div class="flex items-center justify-between px-5 py-3.5 bg-[#0F172A] text-white">
      <h3 id="ap-modal-title" class="font-extrabold text-sm md:text-base pr-4">Detail Foto</h3>
      <button type="button" onclick="apClosePhotoModal()" class="text-slate-300 hover:text-white text-xl font-bold px-2">&times;</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 p-5">
      <div class="md:col-span-7">
        <div class="ap-watermark-wrap rounded-xl overflow-hidden bg-slate-900 border border-slate-200" oncontextmenu="return false;">
          <img id="ap-modal-img" src="" alt="Preview Foto" class="w-full h-64 md:h-72 object-cover">
          <div class="ap-watermark-overlay"></div>
        </div>
        <p id="ap-modal-desc" class="text-xs text-slate-600 mt-3 leading-relaxed"></p>
        <div class="mt-3 p-3 rounded-lg bg-slate-50 border border-slate-200 text-[11px] text-slate-600 space-y-1">
          <div><strong>Fotografer:</strong> <span id="ap-modal-fotografer"></span></div>
          <div><strong>Kredit Foto:</strong> <span id="ap-modal-kredit"></span></div>
          <div><strong>Resolusi Asli:</strong> <span id="ap-modal-resolusi"></span></div>
          <div><strong>Hak Cipta:</strong> <span id="ap-modal-hakcipta"></span></div>
        </div>
      </div>

      <div class="md:col-span-5 flex flex-col justify-between">
        <div>
          <p class="text-xs font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Pilih Lisensi Penggunaan</p>
          <div class="space-y-2.5" id="ap-license-options">
            <label class="block p-3 rounded-xl border-2 border-[#0B4D9C] bg-blue-50/50 cursor-pointer">
              <div class="flex items-center justify-between">
                <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                  <input type="radio" name="ap_license" value="Pribadi" checked> Lisensi Pribadi
                </span>
                <span id="ap-price-pribadi" class="text-xs font-extrabold text-[#0B4D9C]"></span>
              </div>
              <p class="text-[10px] text-slate-500 mt-1 pl-5">Koleksi pribadi / non-komersial.</p>
            </label>

            <label class="block p-3 rounded-xl border border-slate-200 hover:border-[#0B4D9C] cursor-pointer">
              <div class="flex items-center justify-between">
                <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                  <input type="radio" name="ap_license" value="Media / Publikasi"> Media / Publikasi
                </span>
                <span id="ap-price-media" class="text-xs font-extrabold text-[#0B4D9C]"></span>
              </div>
              <p class="text-[10px] text-slate-500 mt-1 pl-5">Penerbitan berita, majalah &amp; editorial.</p>
            </label>

            <label class="block p-3 rounded-xl border border-slate-200 hover:border-[#0B4D9C] cursor-pointer">
              <div class="flex items-center justify-between">
                <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                  <input type="radio" name="ap_license" value="Komersial"> Lisensi Komersial
                </span>
                <span id="ap-price-komersial" class="text-xs font-extrabold text-[#DC2626]"></span>
              </div>
              <p class="text-[10px] text-slate-500 mt-1 pl-5">Iklan, promosi brand &amp; penggunaan bisnis.</p>
            </label>
          </div>
        </div>

        <div class="mt-5 pt-4 border-t border-slate-200">
          <button type="button" onclick="apAddCurrentToCart()" class="w-full bg-[#DC2626] hover:bg-[#0B4D9C] text-white font-extrabold text-xs py-3 rounded-xl transition shadow-md cursor-pointer">
            + Masukkan ke Keranjang Belanja
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- DRAWER KERANJANG BELANJA & CHECKOUT PEMBAYARAN -->
<div id="ap-cart-drawer" class="hidden fixed inset-0 z-50 bg-black/60 flex justify-end">
  <div class="bg-white w-full max-w-md h-full flex flex-col shadow-2xl">
    <div class="px-5 py-4 bg-[#0B4D9C] text-white flex items-center justify-between">
      <h3 class="font-extrabold text-sm uppercase tracking-wider">🛒 Keranjang Belanja Foto</h3>
      <button type="button" id="ap-close-cart-btn" class="text-white text-xl font-bold px-2">&times;</button>
    </div>

    <div class="flex-1 overflow-y-auto p-5 space-y-4">
      <div id="ap-cart-items-list" class="space-y-3"></div>

      <!-- Form Checkout Pembayaran -->
      <form id="ap-checkout-form" class="hidden pt-4 border-t border-slate-200 space-y-3">
        <p class="text-xs font-extrabold text-slate-900 uppercase">Data Pembeli &amp; Metode Pembayaran</p>
        <input type="text" id="ap-buyer-name" required placeholder="Nama Lengkap" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#0B4D9C]">
        <input type="email" id="ap-buyer-email" required placeholder="Email (untuk bukti transaksi & tautan foto)" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#0B4D9C]">
        <input type="text" id="ap-buyer-wa" required placeholder="Nomor WhatsApp aktif" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#0B4D9C]">

        <div>
          <label class="text-[11px] font-bold text-slate-700 block mb-1">Metode Pembayaran:</label>
          <select id="ap-payment-method" class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2 bg-white">
            <option value="Transfer Bank">Transfer Bank (<?php echo esc_html( $bank_info ); ?>)</option>
            <option value="QRIS">QRIS Resmi (<?php echo esc_html( $qris_info ); ?>)</option>
          </select>
        </div>

        <button type="submit" id="ap-submit-checkout" class="w-full bg-[#DC2626] hover:bg-[#0B4D9C] text-white font-extrabold text-xs py-3 rounded-xl transition cursor-pointer">
          Buat Nomor Transaksi &amp; Bayar Sekarang
        </button>
      </form>

      <!-- Bukti Pembelian & Tautan Unduhan Terproteksi -->
      <div id="ap-receipt-box" class="hidden p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs space-y-2.5">
        <div class="flex items-center gap-2 text-emerald-800 font-extrabold text-sm">✅ Pesanan Foto Berhasil Dibuat</div>
        <div class="bg-white p-3 rounded-lg border border-emerald-100 space-y-1 text-[11px]">
          <div><strong>No. Transaksi:</strong> <span id="ap-rec-trx" class="font-mono font-bold text-[#0B4D9C]"></span></div>
          <div><strong>Tanggal:</strong> <span id="ap-rec-date"></span></div>
          <div><strong>Total Bayar:</strong> <span id="ap-rec-total" class="font-extrabold text-[#DC2626]"></span></div>
          <div><strong>Metode:</strong> <span id="ap-rec-method"></span></div>
          <div class="pt-1 border-t border-slate-100"><strong>Instruksi Bayar:</strong><br><?php echo esc_html( $bank_info ); ?></div>
        </div>
        <p class="text-[11px] text-slate-700">Simpan tautan unduhan terproteksi Anda (aktif otomatis setelah pembayaran diverifikasi admin):</p>
        <a id="ap-rec-dl" href="#" target="_blank" class="block text-center bg-[#0B4D9C] text-white font-bold py-2 rounded-lg">Buka Tautan Unduhan Terproteksi</a>
        <a id="ap-rec-wa" href="#" target="_blank" rel="noopener" class="block text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 rounded-lg">💬 Konfirmasi Bukti Bayar via WhatsApp</a>
      </div>
    </div>

    <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-sm">
      <span class="font-bold text-slate-600">Total Keranjang:</span>
      <span id="ap-cart-total" class="font-extrabold text-[#0B4D9C]">Rp 0</span>
    </div>
  </div>
</div>

<script>
const apAjaxUrl = "<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>";
const apCheckoutNonce = "<?php echo esc_attr( wp_create_nonce( 'ap_foto_checkout_nonce' ) ); ?>";
const apAdminWa = "<?php echo esc_attr( $ap_wa ); ?>";
let apActivePhoto = null;
let apCart = JSON.parse(localStorage.getItem('ap_photo_cart') || '[]');

function apFormatRp(num) {
  return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
}

function apOpenPhotoModal(item) {
  apActivePhoto = item;
  document.getElementById('ap-modal-title').textContent = item.title;
  document.getElementById('ap-modal-img').src = item.img;
  document.getElementById('ap-modal-desc').textContent = item.desc;
  document.getElementById('ap-modal-fotografer').textContent = item.fotografer;
  document.getElementById('ap-modal-kredit').textContent = item.kredit;
  document.getElementById('ap-modal-resolusi').textContent = item.resolusi;
  document.getElementById('ap-modal-hakcipta').textContent = item.hak_cipta;
  document.getElementById('ap-price-pribadi').textContent = apFormatRp(item.harga_pribadi);
  document.getElementById('ap-price-media').textContent = apFormatRp(item.harga_media);
  document.getElementById('ap-price-komersial').textContent = apFormatRp(item.harga_komersial);
  document.getElementById('ap-photo-modal').classList.remove('hidden');
}

function apClosePhotoModal() {
  document.getElementById('ap-photo-modal').classList.add('hidden');
}

function apAddCurrentToCart() {
  if (!apActivePhoto) return;
  const selected = document.querySelector('input[name="ap_license"]:checked');
  const license = selected ? selected.value : 'Pribadi';
  let price = apActivePhoto.harga_pribadi;
  if (license === 'Media / Publikasi') price = apActivePhoto.harga_media;
  if (license === 'Komersial') price = apActivePhoto.harga_komersial;

  apCart.push({
    id: apActivePhoto.id,
    title: apActivePhoto.title,
    img: apActivePhoto.img,
    license: license,
    price: Number(price)
  });
  localStorage.setItem('ap_photo_cart', JSON.stringify(apCart));
  apRenderCart();
  apClosePhotoModal();
  document.getElementById('ap-cart-drawer').classList.remove('hidden');
}

function apRemoveCartItem(idx) {
  apCart.splice(idx, 1);
  localStorage.setItem('ap_photo_cart', JSON.stringify(apCart));
  apRenderCart();
}

function apRenderCart() {
  const listEl = document.getElementById('ap-cart-items-list');
  const countEl = document.getElementById('ap-cart-count');
  const totalEl = document.getElementById('ap-cart-total');
  const formEl = document.getElementById('ap-checkout-form');

  countEl.textContent = apCart.length;
  let total = 0;

  if (apCart.length === 0) {
    listEl.innerHTML = '<p class="text-xs text-slate-400 text-center py-8">Keranjang foto masih kosong. Klik foto untuk memilih lisensi.</p>';
    formEl.classList.add('hidden');
  } else {
    listEl.innerHTML = apCart.map((c, idx) => {
      total += Number(c.price);
      return `<div class="flex gap-3 p-2.5 rounded-xl border border-slate-200 bg-slate-50 items-center">
        <img src="${c.img}" class="w-14 h-14 rounded-lg object-cover shrink-0">
        <div class="flex-1 min-w-0">
          <p class="text-xs font-bold text-slate-900 truncate">${c.title}</p>
          <span class="text-[10px] font-bold text-[#0B4D9C] block">Lisensi: ${c.license}</span>
          <span class="text-xs font-extrabold text-[#DC2626]">${apFormatRp(c.price)}</span>
        </div>
        <button type="button" onclick="apRemoveCartItem(${idx})" class="text-slate-400 hover:text-red-600 text-sm font-bold px-1.5">&times;</button>
      </div>`;
    }).join('');
    formEl.classList.remove('hidden');
  }
  totalEl.textContent = apFormatRp(total);
}

document.addEventListener('DOMContentLoaded', function() {
  apRenderCart();
  document.getElementById('ap-open-cart-btn').addEventListener('click', () => {
    document.getElementById('ap-cart-drawer').classList.remove('hidden');
  });
  document.getElementById('ap-close-cart-btn').addEventListener('click', () => {
    document.getElementById('ap-cart-drawer').classList.add('hidden');
  });

  document.getElementById('ap-checkout-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('ap-submit-checkout');
    btn.disabled = true;
    btn.textContent = 'Memproses Transaksi...';

    const fd = new FormData();
    fd.append('action', 'ap_checkout_foto');
    fd.append('nonce', apCheckoutNonce);
    fd.append('nama', document.getElementById('ap-buyer-name').value);
    fd.append('email', document.getElementById('ap-buyer-email').value);
    fd.append('wa', document.getElementById('ap-buyer-wa').value);
    fd.append('metode', document.getElementById('ap-payment-method').value);
    fd.append('items', JSON.stringify(apCart));

    try {
      const res = await fetch(apAjaxUrl, { method: 'POST', body: fd });
      const json = await res.json();
      if (json.success) {
        const d = json.data;
        document.getElementById('ap-rec-trx').textContent = d.trx_id;
        document.getElementById('ap-rec-date').textContent = d.date;
        document.getElementById('ap-rec-total').textContent = d.total_fmt;
        document.getElementById('ap-rec-method').textContent = d.metode;
        document.getElementById('ap-rec-dl').href = d.download_url;
        const waText = encodeURIComponent(`Halo AnalisaPost, saya ingin konfirmasi pembayaran Galeri Foto.\nNo. Transaksi: ${d.trx_id}\nTotal: ${d.total_fmt}\nMetode: ${d.metode}\nDaftar Foto:\n${d.summary_text}`);
        document.getElementById('ap-rec-wa').href = `https://wa.me/${apAdminWa}?text=${waText}`;
        document.getElementById('ap-receipt-box').classList.remove('hidden');
        apCart = [];
        localStorage.removeItem('ap_photo_cart');
        apRenderCart();
      } else {
        alert(json.data?.message || 'Gagal membuat transaksi.');
      }
    } catch (err) {
      alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
    } finally {
      btn.disabled = false;
      btn.textContent = 'Buat Nomor Transaksi & Bayar Sekarang';
    }
  });
});
</script>

<?php get_footer(); ?>
