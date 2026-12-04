<?php
$ap_slogan      = analisapost_get_option( 'slogan', 'Simple and Independent' );
$ap_profil      = analisapost_get_option( 'profil_singkat' );
$ap_alamat      = analisapost_get_option( 'alamat' );
$ap_email       = analisapost_get_option( 'email', 'redaksi@analisapost.com' );
$ap_telepon     = analisapost_get_option( 'telepon', '(031) 1234-5678' );
$ap_tel_clean   = (string) preg_replace( '/[^0-9+]/', '', $ap_telepon );
$ap_wa          = analisapost_get_option( 'whatsapp', '6281234567890' );
$ap_wa_display  = analisapost_get_option( 'whatsapp_display', '+62 812-3456-7890' );
$ap_fb          = analisapost_get_option( 'facebook', 'https://facebook.com/analisapost' );
$ap_ig          = analisapost_get_option( 'instagram', 'https://instagram.com/analisapost' );
$ap_tk          = analisapost_get_option( 'tiktok', 'https://tiktok.com/@analisapost' );
$ap_yt          = analisapost_get_option( 'youtube', 'https://youtube.com/@analisapost' );
$ap_tw          = analisapost_get_option( 'twitter', 'https://x.com/analisapost' );
$ap_galeri_url  = get_post_type_archive_link( 'galeri_foto' ) ?: home_url( '/galeri-foto/' );
$ap_video_url   = analisapost_get_cat_link_by_slug( 'video' );

$footer_channels = array(
    array( 'label' => 'Nasional',       'slug' => 'nasional',       'alt' => array() ),
    array( 'label' => 'Politik',        'slug' => 'politik',        'alt' => array() ),
    array( 'label' => 'Hukum',          'slug' => 'hukum-kriminal', 'alt' => array( 'hukum-dan-kriminal', 'hukum' ) ),
    array( 'label' => 'Ekonomi',        'slug' => 'ekonomi-bisnis', 'alt' => array( 'ekonomi' ) ),
    array( 'label' => 'Pariwisata',     'slug' => 'pariwisata',     'alt' => array() ),
    array( 'label' => 'Peristiwa',      'slug' => 'peristiwa',      'alt' => array() ),
    array( 'label' => 'Seni & Budaya',  'slug' => 'seni-budaya',    'alt' => array( 'seni-dan-budaya' ) ),
    array( 'label' => 'Lifestyle',      'slug' => 'lifestyle',      'alt' => array() ),
    array( 'label' => 'Olahraga',       'slug' => 'olahraga',       'alt' => array() ),
    array( 'label' => 'Pendidikan',     'slug' => 'pendidikan',     'alt' => array() ),
);

$footer_regions = array(
    'jawa-timur' => 'Jawa Timur',
    'bali'       => 'Bali',
    'jawa-barat' => 'Jawa Barat',
    'jakarta'    => 'Jakarta',
    'sulawesi'   => 'Sulawesi',
    'sumatera'   => 'Sumatera',
);
?>
  <!-- 5. FOOTER LENGKAP (SESUAI SPESIFIKASI HALAMAN 5) -->
  <footer class="bg-[#0F172A] text-slate-300 pt-12 pb-8 px-5 md:px-8 border-t-4 border-[#DC2626] mt-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 pb-10 border-b border-slate-800 text-xs">

      <!-- KOLOM 1: IDENTITAS (3 col) -->
      <div class="lg:col-span-3">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center gap-2 mb-1.5">
          <span class="text-2xl font-extrabold text-white">
            <span class="text-sky-400">Analisa</span><span class="text-[#DC2626]">Post</span>
          </span>
          <span class="bg-[#DC2626] text-white text-[9px] font-extrabold px-1.5 py-0.5 rounded uppercase">News</span>
        </a>
        <p class="text-[11px] text-slate-400 font-bold tracking-widest uppercase mb-3"><?php echo esc_html( $ap_slogan ); ?></p>
        <p class="text-slate-400 leading-relaxed">
          <?php echo esc_html( $ap_profil ); ?>
        </p>
      </div>

      <!-- KOLOM 2: KANAL BERITA (2 col) -->
      <div class="lg:col-span-2">
        <h5 class="text-white font-extrabold uppercase tracking-wider mb-3.5 pb-1.5 border-b border-slate-800">Kanal Berita</h5>
        <ul class="grid grid-cols-2 lg:grid-cols-1 gap-x-3 gap-y-2 text-slate-400">
          <?php foreach ( $footer_channels as $fc ) : ?>
            <li>
              <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( $fc['slug'], $fc['alt'] ) ); ?>" class="hover:text-white transition">
                <?php echo esc_html( $fc['label'] ); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- KOLOM 3: REGIONAL (2 col) -->
      <div class="lg:col-span-2">
        <h5 class="text-white font-extrabold uppercase tracking-wider mb-3.5 pb-1.5 border-b border-slate-800">Regional</h5>
        <ul class="space-y-2 text-slate-400">
          <?php foreach ( $footer_regions as $fr_slug => $fr_name ) : ?>
            <li>
              <a href="<?php echo esc_url( analisapost_get_regional_link( $fr_slug ) ); ?>" class="hover:text-white transition flex items-center gap-1.5">
                <span class="text-[#DC2626]">›</span> <?php echo esc_html( $fr_name ); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- KOLOM 4: INFORMASI & LAYANAN (2 col) -->
      <div class="lg:col-span-2 space-y-6">
        <div>
          <h5 class="text-white font-extrabold uppercase tracking-wider mb-3 pb-1.5 border-b border-slate-800">Informasi</h5>
          <ul class="space-y-2 text-slate-400">
            <li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>" class="hover:text-white transition">Tentang Kami</a></li>
            <li><a href="<?php echo esc_url( home_url( '/susunan-redaksi/' ) ); ?>" class="hover:text-white transition">Redaksi</a></li>
            <li><a href="<?php echo esc_url( home_url( '/pedoman-media-siber/' ) ); ?>" class="hover:text-white transition">Pedoman Media Siber</a></li>
            <li><a href="<?php echo esc_url( home_url( '/kode-etik-jurnalistik/' ) ); ?>" class="hover:text-white transition">Kode Etik Jurnalistik</a></li>
            <li><a href="<?php echo esc_url( home_url( '/kebijakan-privasi/' ) ); ?>" class="hover:text-white transition">Kebijakan Privasi</a></li>
          </ul>
        </div>
        <div>
          <h5 class="text-white font-extrabold uppercase tracking-wider mb-3 pb-1.5 border-b border-slate-800">Layanan</h5>
          <ul class="space-y-2 text-slate-400">
            <li><a href="<?php echo esc_url( home_url( '/pasang-iklan/' ) ); ?>" class="hover:text-white transition">Pasang Iklan</a></li>
            <li><a href="<?php echo esc_url( home_url( '/kerjasama/' ) ); ?>" class="hover:text-white transition">Kerjasama</a></li>
            <li><a href="<?php echo esc_url( home_url( '/liputan-event/' ) ); ?>" class="hover:text-white transition">Liputan / Event</a></li>
            <li><a href="<?php echo esc_url( home_url( '/rilis/' ) ); ?>" class="hover:text-white transition">Rilis</a></li>
            <li><a href="<?php echo esc_url( home_url( '/kontributor/' ) ); ?>" class="hover:text-white transition">Kontributor</a></li>
          </ul>
        </div>
      </div>

      <!-- KOLOM 5: HUBUNGI KAMI (3 col) -->
      <div class="lg:col-span-3">
        <h5 class="text-white font-extrabold uppercase tracking-wider mb-3.5 pb-1.5 border-b border-slate-800">Hubungi Kami</h5>
        <ul class="space-y-2.5 text-slate-400 mb-4">
          <li class="flex items-start gap-2">
            <span>📍</span>
            <span class="leading-relaxed"><?php echo esc_html( $ap_alamat ); ?></span>
          </li>
          <li class="flex items-center gap-2">
            <span>✉️</span>
            <a href="mailto:<?php echo esc_attr( $ap_email ); ?>" class="text-sky-400 hover:text-white hover:underline transition"><?php echo esc_html( $ap_email ); ?></a>
          </li>
          <li class="flex items-center gap-2">
            <span>☎️</span>
            <a href="tel:<?php echo esc_attr( $ap_tel_clean ); ?>" class="hover:text-white hover:underline transition"><?php echo esc_html( $ap_telepon ); ?></a>
          </li>
          <li class="flex items-center gap-2">
            <span>💬</span>
            <a href="https://wa.me/<?php echo esc_attr( $ap_wa ); ?>" target="_blank" rel="noopener" class="text-emerald-400 font-bold hover:text-emerald-300 hover:underline transition">WhatsApp: <?php echo esc_html( $ap_wa_display ); ?></a>
          </li>
        </ul>

        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Media Sosial Resmi</p>
        <div class="flex flex-wrap gap-2">
          <a href="<?php echo esc_url( $ap_fb ); ?>" target="_blank" rel="noopener" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center text-xs font-bold text-slate-300 hover:bg-[#0B4D9C] hover:text-white transition" aria-label="Facebook">f</a>
          <a href="<?php echo esc_url( $ap_ig ); ?>" target="_blank" rel="noopener" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center text-xs font-bold text-slate-300 hover:bg-[#DC2626] hover:text-white transition" aria-label="Instagram">ig</a>
          <a href="<?php echo esc_url( $ap_tk ); ?>" target="_blank" rel="noopener" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center text-xs font-bold text-slate-300 hover:bg-slate-700 hover:text-white transition" aria-label="TikTok">tk</a>
          <a href="<?php echo esc_url( $ap_yt ); ?>" target="_blank" rel="noopener" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center text-xs font-bold text-slate-300 hover:bg-red-600 hover:text-white transition" aria-label="YouTube">yt</a>
          <a href="<?php echo esc_url( $ap_tw ); ?>" target="_blank" rel="noopener" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center text-xs font-bold text-slate-300 hover:bg-slate-600 hover:text-white transition" aria-label="X">𝕏</a>
        </div>
      </div>

    </div>

    <!-- BAGIAN BAWAH: COPYRIGHT & IDENTITAS PT MATA ANALISA MEDIA -->
    <div class="pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-400 gap-3 text-center sm:text-left">
      <p>© <?php echo esc_html( date( 'Y' ) ); ?> <strong class="text-white">AnalisaPost</strong> — <strong class="text-white">PT Mata Analisa Media</strong>. All rights reserved. <em><?php echo esc_html( $ap_slogan ); ?></em>.</p>
      <div class="flex flex-wrap justify-center gap-4 text-[11px]">
        <a href="<?php echo esc_url( home_url( '/kebijakan-privasi/' ) ); ?>" class="hover:text-white transition">Kebijakan Privasi</a>
        <a href="<?php echo esc_url( home_url( '/pedoman-media-siber/' ) ); ?>" class="hover:text-white transition">Pedoman Media Siber</a>
        <a href="<?php echo esc_url( home_url( '/kode-etik-jurnalistik/' ) ); ?>" class="hover:text-white transition">Kode Etik Jurnalistik</a>
      </div>
    </div>
  </footer>

</div><!-- End Wrapper Utama -->

<!-- 6. MOBILE STICKY BOTTOM APP NAVIGATION -->
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-slate-200 shadow-2xl px-1 py-1.5 flex items-center justify-around text-center">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col items-center justify-center py-1 px-2 <?php echo is_front_page() ? 'text-[#DC2626]' : 'text-slate-500 hover:text-[#0B4D9C]'; ?>">
    <svg class="w-5 h-5 mb-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
    <span class="text-[10px] font-bold">Beranda</span>
  </a>

  <a href="<?php echo esc_url( $ap_galeri_url ); ?>" class="flex flex-col items-center justify-center py-1 px-2 <?php echo ( is_post_type_archive( 'galeri_foto' ) || is_singular( 'galeri_foto' ) ) ? 'text-[#DC2626]' : 'text-slate-500 hover:text-[#0B4D9C]'; ?>">
    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
    <span class="text-[10px] font-medium">Galeri</span>
  </a>

  <a href="<?php echo esc_url( $ap_video_url ); ?>" class="flex flex-col items-center justify-center py-1 px-2 <?php echo is_category( 'video' ) ? 'text-[#DC2626]' : 'text-slate-500 hover:text-[#0B4D9C]'; ?>">
    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <span class="text-[10px] font-medium">Video</span>
  </a>

  <a href="<?php echo esc_url( analisapost_get_regional_link( 'jawa-timur' ) ); ?>" class="flex flex-col items-center justify-center py-1 px-2 <?php echo is_tax( 'regional' ) ? 'text-[#DC2626]' : 'text-slate-500 hover:text-[#0B4D9C]'; ?>">
    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
    <span class="text-[10px] font-medium">Regional</span>
  </a>

  <a href="<?php echo esc_url( home_url( '/susunan-redaksi/' ) ); ?>" class="flex flex-col items-center justify-center py-1 px-2 text-slate-500 hover:text-[#0B4D9C]">
    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
    <span class="text-[10px] font-medium">Redaksi</span>
  </a>
</nav>

<?php wp_footer(); ?>
</body>
</html>
