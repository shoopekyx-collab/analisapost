<?php
/**
 * Single Template: Detail Galeri Foto (/galeri-foto/<slug>/)
 */

get_header();

$galeri_url = get_post_type_archive_link( 'galeri_foto' ) ?: home_url( '/galeri-foto/' );
$bank_info  = analisapost_get_option( 'bank_info' );
$ap_wa      = analisapost_get_option( 'whatsapp', '6281234567890' );
?>

<div class="p-4 md:p-8">
  <?php while ( have_posts() ) : the_post();
      $pid             = (int) get_the_ID();
      $terms           = get_the_terms( $pid, 'kategori_foto' );
      $cat_name        = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Galeri Foto';
      $img             = get_the_post_thumbnail_url( $pid, 'large' ) ?: 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=900&q=80';
      $harga_pribadi   = (int) get_post_meta( $pid, '_foto_harga_pribadi', true ) ?: 50000;
      $harga_media     = (int) get_post_meta( $pid, '_foto_harga_media', true ) ?: 150000;
      $harga_komersial = (int) get_post_meta( $pid, '_foto_harga_komersial', true ) ?: 350000;
      $fotografer      = (string) get_post_meta( $pid, '_foto_fotografer', true ) ?: get_the_author();
      $kredit          = (string) get_post_meta( $pid, '_foto_kredit', true ) ?: 'AnalisaPost Photo';
      $resolusi        = (string) get_post_meta( $pid, '_foto_resolusi', true ) ?: '4000 x 2667 px (JPG High-Res)';
      $lokasi          = (string) get_post_meta( $pid, '_foto_lokasi', true );
      $hak_cipta       = (string) get_post_meta( $pid, '_foto_hak_cipta', true ) ?: 'Hak cipta resmi PT Mata Analisa Media — Izin publikasi terverifikasi';
  ?>

    <div class="flex items-center text-xs text-slate-400 space-x-2 mb-5 font-medium">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#0B4D9C]">Beranda</a>
      <span>›</span>
      <a href="<?php echo esc_url( $galeri_url ); ?>" class="hover:text-[#0B4D9C]">Galeri Foto</a>
      <span>›</span>
      <span class="text-slate-700 font-bold truncate"><?php the_title(); ?></span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <!-- Preview Foto Berwatermark -->
      <div class="lg:col-span-7 space-y-4">
        <div class="ap-watermark-wrap rounded-2xl overflow-hidden bg-slate-900 border border-slate-200 shadow-md" oncontextmenu="return false;">
          <img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full max-h-[520px] object-cover">
          <div class="ap-watermark-overlay"></div>
          <span class="absolute top-3 left-3 z-20 bg-[#DC2626] text-white text-xs font-extrabold px-3 py-1 rounded uppercase"><?php echo esc_html( $cat_name ); ?></span>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-2 text-xs text-slate-700">
          <h1 class="text-xl md:text-2xl font-extrabold text-slate-950"><?php the_title(); ?></h1>
          <div class="prose prose-sm max-w-none text-slate-600 pt-2">
            <?php the_content(); ?>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-3 mt-3 border-t border-slate-100 text-[11px]">
            <div><strong>Fotografer:</strong> <?php echo esc_html( $fotografer ); ?></div>
            <div><strong>Kredit Foto:</strong> <?php echo esc_html( $kredit ); ?></div>
            <div><strong>Resolusi Asli:</strong> <?php echo esc_html( $resolusi ); ?></div>
            <?php if ( ! empty( $lokasi ) ) : ?><div><strong>Lokasi:</strong> <?php echo esc_html( $lokasi ); ?></div><?php endif; ?>
            <div class="sm:col-span-2 text-amber-800 bg-amber-50 p-2 rounded border border-amber-200 mt-1">
              <strong>Hak Cipta:</strong> <?php echo esc_html( $hak_cipta ); ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Panel Pilihan Lisensi & Pembelian -->
      <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        <div>
          <span class="text-[10px] font-extrabold text-[#0B4D9C] uppercase tracking-wider">Lisensi Resmi Tanpa Watermark</span>
          <h2 class="text-lg font-extrabold text-slate-900 mt-0.5">Pilih Paket Lisensi Foto</h2>
        </div>

        <div class="space-y-3" id="ap-single-licenses">
          <label class="block p-3.5 rounded-xl border-2 border-[#0B4D9C] bg-blue-50/40 cursor-pointer">
            <div class="flex justify-between items-center">
              <span class="text-xs font-bold text-slate-900 flex items-center gap-2">
                <input type="radio" name="single_license" value="Pribadi" data-price="<?php echo (int) $harga_pribadi; ?>" checked> Lisensi Pribadi
              </span>
              <span class="text-sm font-extrabold text-[#0B4D9C]"><?php echo esc_html( analisapost_format_rupiah( $harga_pribadi ) ); ?></span>
            </div>
            <p class="text-[11px] text-slate-500 mt-1 pl-5">Koleksi pribadi / non-komersial.</p>
          </label>

          <label class="block p-3.5 rounded-xl border border-slate-200 hover:border-[#0B4D9C] cursor-pointer">
            <div class="flex justify-between items-center">
              <span class="text-xs font-bold text-slate-900 flex items-center gap-2">
                <input type="radio" name="single_license" value="Media / Publikasi" data-price="<?php echo (int) $harga_media; ?>"> Media / Publikasi
              </span>
              <span class="text-sm font-extrabold text-[#0B4D9C]"><?php echo esc_html( analisapost_format_rupiah( $harga_media ) ); ?></span>
            </div>
            <p class="text-[11px] text-slate-500 mt-1 pl-5">Untuk berita, portal online, majalah &amp; publikasi editorial.</p>
          </label>

          <label class="block p-3.5 rounded-xl border border-slate-200 hover:border-[#0B4D9C] cursor-pointer">
            <div class="flex justify-between items-center">
              <span class="text-xs font-bold text-slate-900 flex items-center gap-2">
                <input type="radio" name="single_license" value="Komersial" data-price="<?php echo (int) $harga_komersial; ?>"> Lisensi Komersial
              </span>
              <span class="text-sm font-extrabold text-[#DC2626]"><?php echo esc_html( analisapost_format_rupiah( $harga_komersial ) ); ?></span>
            </div>
            <p class="text-[11px] text-slate-500 mt-1 pl-5">Untuk iklan, promosi produk, company profile &amp; brand.</p>
          </label>
        </div>

        <button type="button" id="ap-single-add-cart" class="w-full bg-[#DC2626] hover:bg-[#0B4D9C] text-white font-extrabold text-xs py-3.5 rounded-xl transition shadow-md cursor-pointer">
          🛒 Tambahkan ke Keranjang &amp; Checkout di Galeri
        </button>

        <div class="text-[11px] text-slate-500 pt-3 border-t border-slate-100 space-y-1">
          <p><strong>Metode Pembayaran:</strong> Transfer Bank (<?php echo esc_html( $bank_info ); ?>) &amp; QRIS.</p>
          <p><strong>Pengiriman File:</strong> Tautan unduhan terproteksi otomatis aktif setelah verifikasi pembayaran.</p>
        </div>
      </div>
    </div>

    <script>
      document.getElementById('ap-single-add-cart').addEventListener('click', function() {
        const chosen = document.querySelector('input[name="single_license"]:checked');
        const cart = JSON.parse(localStorage.getItem('ap_photo_cart') || '[]');
        cart.push({
          id: <?php echo (int) $pid; ?>,
          title: <?php echo wp_json_encode( get_the_title() ); ?>,
          img: <?php echo wp_json_encode( $img ); ?>,
          license: chosen ? chosen.value : 'Pribadi',
          price: chosen ? Number(chosen.dataset.price) : <?php echo (int) $harga_pribadi; ?>
        });
        localStorage.setItem('ap_photo_cart', JSON.stringify(cart));
        window.location.href = <?php echo wp_json_encode( $galeri_url ); ?>;
      });
    </script>

  <?php endwhile; ?>
</div>

<?php get_footer(); ?>
