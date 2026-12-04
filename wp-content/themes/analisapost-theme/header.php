<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
  <script>
    if (typeof tailwind !== 'undefined') {
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              'brand-blue': '#0B4D9C',
              'brand-blue-hover': '#083B77',
              'brand-red': '#DC2626',
              'brand-red-hover': '#B91C1C',
              'brand-dark': '#0F172A',
            }
          }
        }
      }
    }
  </script>
</head>
<body <?php body_class( 'bg-slate-100 text-slate-800 antialiased pb-16 md:pb-0' ); ?>>
<?php wp_body_open(); ?>

<?php
$ap_slogan = analisapost_get_option( 'slogan', 'Simple and Independent' );
$ap_wa     = analisapost_get_option( 'whatsapp', '6281234567890' );
$ap_fb     = analisapost_get_option( 'facebook', 'https://facebook.com/analisapost' );
$ap_ig     = analisapost_get_option( 'instagram', 'https://instagram.com/analisapost' );
$ap_tk     = analisapost_get_option( 'tiktok', 'https://tiktok.com/@analisapost' );
$ap_yt     = analisapost_get_option( 'youtube', 'https://youtube.com/@analisapost' );
$ap_galeri_url = get_post_type_archive_link( 'galeri_foto' ) ?: home_url( '/galeri-foto/' );
$ap_video_url  = analisapost_get_cat_link_by_slug( 'video' );
$ap_iklan_url  = get_post_type_archive_link( 'iklan_baris' ) ?: home_url( '/iklan_baris/' );

// Menu Utama Desktop (sesuai tabel spesifikasi halaman 3)
$primary_nav_items = array(
    array( 'label' => 'Nasional',          'slug' => 'nasional',       'alt' => array() ),
    array( 'label' => 'Politik',           'slug' => 'politik',        'alt' => array() ),
    array( 'label' => 'Hukum & Kriminal',  'slug' => 'hukum-kriminal', 'alt' => array( 'hukum-dan-kriminal', 'hukum' ) ),
    array( 'label' => 'Ekonomi',           'slug' => 'ekonomi-bisnis', 'alt' => array( 'ekonomi', 'ekonomi-dan-bisnis' ) ),
    array( 'label' => 'Pariwisata',        'slug' => 'pariwisata',     'alt' => array() ),
    array( 'label' => 'Seni & Budaya',     'slug' => 'seni-budaya',    'alt' => array( 'seni-dan-budaya' ) ),
    array( 'label' => 'Lifestyle',         'slug' => 'lifestyle',      'alt' => array() ),
);

// Daftar Kategori di dalam Menu "Lainnya" (sesuai spesifikasi halaman 3)
$more_nav_items = array(
    array( 'label' => 'Peristiwa',             'slug' => 'peristiwa',           'alt' => array() ),
    array( 'label' => 'UMKM',                  'slug' => 'umkm',                'alt' => array() ),
    array( 'label' => 'Pendidikan',            'slug' => 'pendidikan',          'alt' => array() ),
    array( 'label' => 'Kesehatan',             'slug' => 'kesehatan',           'alt' => array() ),
    array( 'label' => 'Olahraga',              'slug' => 'olahraga',            'alt' => array() ),
    array( 'label' => 'Teknologi & Otomotif',  'slug' => 'teknologi-otomotif',  'alt' => array( 'teknologi' ) ),
    array( 'label' => 'Properti & Arsitektur', 'slug' => 'properti-arsitektur', 'alt' => array( 'properti' ) ),
    array( 'label' => 'Lingkungan',            'slug' => 'lingkungan',          'alt' => array() ),
    array( 'label' => 'Feature & Sosok',       'slug' => 'feature-sosok',       'alt' => array() ),
    array( 'label' => 'Opini',                 'slug' => 'opini',               'alt' => array() ),
    array( 'label' => 'Aspirasi Warga',        'slug' => 'aspirasi-warga',      'alt' => array() ),
    array( 'label' => 'Internasional',         'slug' => 'internasional',       'alt' => array() ),
);

// Daftar Kanal Regional (halaman 4)
$regional_nav_items = array(
    'jawa-timur' => 'Jawa Timur',
    'surabaya'   => 'Surabaya',
    'malang'     => 'Malang',
    'bali'       => 'Bali',
    'jawa-barat' => 'Jawa Barat',
    'jakarta'    => 'Jakarta',
    'sulawesi'   => 'Sulawesi',
    'sumatera'   => 'Sumatera',
);
?>

<!-- WRAPPER UTAMA SITUS -->
<div class="max-w-[1380px] mx-auto bg-white shadow-xl min-h-screen border-x border-slate-200">
  
  <!-- 1. TOP UTILITY BAR (DESKTOP & TABLET) -->
  <div class="bg-[#0F172A] text-slate-300 text-xs px-4 md:px-8 py-2 flex justify-between items-center border-b border-slate-800">
    <div class="flex items-center space-x-3 overflow-x-auto whitespace-nowrap no-scrollbar">
      <span class="text-slate-300 font-medium hidden sm:inline-flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <?php echo esc_html( date_i18n( 'l, j F Y' ) ); ?>
      </span>
      <span class="text-slate-600 hidden sm:inline">|</span>
      <span class="bg-[#DC2626] text-white text-[10px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider">TRENDING</span>
      <div class="flex space-x-3 text-slate-300 font-medium text-xs">
        <a href="<?php echo esc_url( analisapost_get_regional_link( 'surabaya' ) ); ?>" class="hover:text-white transition">#Surabaya</a>
        <a href="<?php echo esc_url( analisapost_get_regional_link( 'bali' ) ); ?>" class="hover:text-white transition">#Bali</a>
        <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'umkm' ) ); ?>" class="hover:text-white transition">#UMKM</a>
        <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'pariwisata' ) ); ?>" class="hover:text-white transition hidden md:inline">#Pariwisata</a>
      </div>
    </div>
    <div class="hidden md:flex items-center space-x-4 text-xs">
      <span class="text-slate-400">Media Online Independen • PT Mata Analisa Media</span>
      <span class="text-slate-700">|</span>
      <div class="flex space-x-2 text-slate-300 font-bold text-[11px]">
        <a href="<?php echo esc_url( $ap_fb ); ?>" target="_blank" rel="noopener" class="w-5 h-5 bg-slate-800 rounded flex items-center justify-center hover:bg-[#0B4D9C] transition" aria-label="Facebook">f</a>
        <a href="<?php echo esc_url( $ap_ig ); ?>" target="_blank" rel="noopener" class="w-5 h-5 bg-slate-800 rounded flex items-center justify-center hover:bg-[#DC2626] transition" aria-label="Instagram">ig</a>
        <a href="<?php echo esc_url( $ap_tk ); ?>" target="_blank" rel="noopener" class="w-5 h-5 bg-slate-800 rounded flex items-center justify-center hover:bg-slate-700 transition" aria-label="TikTok">tk</a>
        <a href="<?php echo esc_url( $ap_yt ); ?>" target="_blank" rel="noopener" class="w-5 h-5 bg-slate-800 rounded flex items-center justify-center hover:bg-red-600 transition" aria-label="YouTube">yt</a>
      </div>
    </div>
  </div>

  <!-- 2. BRANDING & RUANG IKLAN LEADERBOARD (DESKTOP) -->
  <header class="hidden md:flex px-4 md:px-8 py-4 items-center justify-between gap-6 border-b border-slate-100 bg-white">
    <!-- Logo + Tagline Resmi -->
    <div class="flex items-center gap-4">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col group">
        <div class="flex items-center gap-2">
          <span class="text-3xl lg:text-4xl font-extrabold tracking-tight font-sans">
            <span class="text-[#0B4D9C] group-hover:opacity-90 transition">Analisa</span><span class="text-[#DC2626]">Post</span>
          </span>
          <span class="bg-[#DC2626] text-white text-[9px] font-black px-1.5 py-0.5 rounded uppercase tracking-wider">NEWS</span>
        </div>
        <p class="text-[10px] text-slate-500 font-bold tracking-widest uppercase mt-0.5"><?php echo esc_html( $ap_slogan ); ?></p>
      </a>
    </div>

    <!-- RUANG IKLAN BANNER LEADERBOARD (728 x 90) -->
    <div class="w-full lg:w-[728px] h-[90px] rounded-lg border border-slate-200 bg-gradient-to-r from-blue-50 via-sky-50 to-indigo-50 flex items-center justify-between px-6 relative overflow-hidden shadow-2xs">
      <div class="z-10">
        <span class="text-[11px] font-extrabold text-[#0B4D9C] uppercase tracking-wider block">RUANG IKLAN</span>
        <p class="text-xs font-bold text-slate-700 mt-0.5">728 x 90 px</p>
        <p class="text-[10px] text-slate-400 mt-0.5 hidden sm:block">Slot Iklan Banner Utama Desktop — Hubungi Redaksi untuk Pemasangan</p>
      </div>
      <div class="z-10 text-right">
        <a href="https://wa.me/<?php echo esc_attr( $ap_wa ); ?>?text=Halo%20Redaksi%20AnalisaPost,%20saya%20ingin%20pasang%20iklan%20banner%20728x90" target="_blank" rel="noopener" class="text-[11px] font-bold bg-white text-[#0B4D9C] border border-[#0B4D9C]/30 hover:bg-[#0B4D9C] hover:text-white px-3 py-1 rounded transition shadow-2xs inline-block">
          Pasang Iklan →
        </a>
      </div>
      <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-blue-100/60 pointer-events-none"></div>
      <div class="absolute right-24 -top-8 w-24 h-24 rounded-full bg-indigo-100/40 pointer-events-none"></div>
    </div>
  </header>

  <!-- 2B. MOBILE HEADER -->
  <div class="md:hidden px-4 py-3 bg-white flex items-center justify-between border-b border-slate-200 sticky top-0 z-40">
    <button id="mobile-menu-toggle" type="button" class="p-1.5 text-[#0B4D9C] hover:bg-slate-100 rounded-lg focus:outline-none" aria-label="Buka Menu">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>

    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col items-center">
      <div class="flex items-center gap-1">
        <span class="text-2xl font-extrabold tracking-tight font-sans">
          <span class="text-[#0B4D9C]">Analisa</span><span class="text-[#DC2626]">Post</span>
        </span>
      </div>
      <span class="text-[9px] text-slate-500 font-semibold tracking-wider uppercase -mt-0.5"><?php echo esc_html( $ap_slogan ); ?></span>
    </a>

    <button id="mobile-search-toggle" type="button" class="p-1.5 text-[#0B4D9C] hover:bg-slate-100 rounded-lg focus:outline-none" aria-label="Cari Berita">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
      </svg>
    </button>
  </div>

  <!-- MOBILE SEARCH BAR -->
  <div id="mobile-search-bar" class="hidden md:hidden px-4 py-3 bg-slate-50 border-b border-slate-200">
    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2">
      <input type="search" name="s" placeholder="Ketik kata kunci berita..." class="w-full text-xs bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-800 focus:outline-none focus:border-[#0B4D9C]">
      <button type="submit" class="bg-[#0B4D9C] text-white text-xs font-bold px-4 py-2 rounded-lg">Cari</button>
    </form>
  </div>

  <!-- MOBILE SLIDE-OUT DRAWER MENU -->
  <div id="mobile-menu-drawer" class="hidden md:hidden bg-[#0F172A] text-white px-4 py-5 border-b border-slate-800 max-h-[75vh] overflow-y-auto">
    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-2">Kanal Utama</p>
    <div class="grid grid-cols-2 gap-2 text-xs font-bold uppercase tracking-wide mb-4">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="p-2.5 rounded bg-[#DC2626] text-white text-center">Home</a>
      <?php foreach ( $primary_nav_items as $item ) : ?>
        <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( $item['slug'], $item['alt'] ) ); ?>" class="p-2.5 rounded bg-slate-800 hover:bg-[#0B4D9C] text-center"><?php echo esc_html( $item['label'] ); ?></a>
      <?php endforeach; ?>
      <a href="<?php echo esc_url( $ap_galeri_url ); ?>" class="p-2.5 rounded bg-slate-800 hover:bg-[#0B4D9C] text-center">Galeri Foto</a>
      <a href="<?php echo esc_url( $ap_video_url ); ?>" class="p-2.5 rounded bg-slate-800 hover:bg-[#0B4D9C] text-center">Video</a>
    </div>

    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-2">Kanal Lainnya</p>
    <div class="grid grid-cols-2 gap-1.5 text-[11px] font-semibold mb-4">
      <?php foreach ( $more_nav_items as $m_item ) : ?>
        <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( $m_item['slug'], $m_item['alt'] ) ); ?>" class="px-2.5 py-2 rounded bg-slate-800/60 hover:bg-[#0B4D9C] text-slate-200"><?php echo esc_html( $m_item['label'] ); ?></a>
      <?php endforeach; ?>
    </div>

    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-2">Kabar Regional</p>
    <div class="flex flex-wrap gap-1.5 text-[11px] font-semibold mb-4">
      <?php foreach ( $regional_nav_items as $r_slug => $r_label ) : ?>
        <a href="<?php echo esc_url( analisapost_get_regional_link( $r_slug ) ); ?>" class="px-2.5 py-1 rounded-full bg-[#0B4D9C] text-white"><?php echo esc_html( $r_label ); ?></a>
      <?php endforeach; ?>
    </div>

    <div class="border-t border-slate-800 pt-3 flex justify-between items-center text-[11px] text-slate-400">
      <span>AnalisaPost Mobile</span>
      <a href="<?php echo esc_url( $ap_iklan_url ); ?>" class="text-emerald-400 font-bold hover:underline">Iklan Baris →</a>
    </div>
  </div>

  <!-- 3. MAIN NAVBAR MENU (SOLID ROYAL BLUE #0B4D9C - SESUAI SPESIFIKASI HALAMAN 3) -->
  <nav class="bg-[#0B4D9C] text-white sticky top-0 z-30 shadow-md">
    
    <!-- DESKTOP NAVBAR -->
    <div class="hidden md:flex items-center justify-between px-4 md:px-6 relative">
      <div class="flex items-center text-[11px] lg:text-[12px] font-bold tracking-wide flex-wrap">
        <!-- HOME TAB -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-3.5 py-3.5 <?php echo is_front_page() ? 'bg-[#DC2626] text-white font-extrabold' : 'text-white hover:bg-[#083B77]'; ?> transition uppercase">
          Home
        </a>

        <!-- KATEGORI UTAMA + SUBKATEGORI DROPDOWN -->
        <?php foreach ( $primary_nav_items as $nav ) :
            $cat_term = analisapost_get_cat_term_by_slugs( array_merge( array( $nav['slug'] ), $nav['alt'] ) );
            $cat_url  = analisapost_get_cat_link_by_slug( $nav['slug'], $nav['alt'] );
            $subcats  = ( $cat_term instanceof \WP_Term ) ? get_categories( array( 'parent' => $cat_term->term_id, 'hide_empty' => false ) ) : array();
            $is_active = ( $cat_term instanceof \WP_Term ) && is_category( $cat_term->term_id );
        ?>
          <div class="relative nav-dropdown-group">
            <a href="<?php echo esc_url( $cat_url ); ?>" class="px-2.5 lg:px-3 py-3.5 <?php echo $is_active ? 'bg-[#DC2626] text-white' : 'text-white/95 hover:text-white hover:bg-[#083B77]'; ?> transition flex items-center gap-1 uppercase whitespace-nowrap">
              <span><?php echo esc_html( $nav['label'] ); ?></span>
              <?php if ( ! empty( $subcats ) ) : ?>
                <svg class="w-3 h-3 text-white/75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
              <?php endif; ?>
            </a>

            <?php if ( ! empty( $subcats ) ) : ?>
              <div class="nav-dropdown-menu absolute left-0 top-full w-56 bg-white text-slate-800 shadow-xl rounded-b-xl border border-slate-200 py-2 z-50">
                <div class="px-3.5 py-1.5 border-b border-slate-100 text-[10px] font-extrabold text-[#0B4D9C] uppercase tracking-wider">
                  Subkategori <?php echo esc_html( $nav['label'] ); ?>
                </div>
                <?php foreach ( $subcats as $sub ) : ?>
                  <a href="<?php echo esc_url( get_category_link( $sub->term_id ) ); ?>" class="block px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0B4D9C] transition">
                    <?php echo esc_html( $sub->name ); ?>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>

        <!-- GALERI FOTO -->
        <a href="<?php echo esc_url( $ap_galeri_url ); ?>" class="px-2.5 lg:px-3 py-3.5 <?php echo ( is_post_type_archive( 'galeri_foto' ) || is_singular( 'galeri_foto' ) || is_tax( 'kategori_foto' ) ) ? 'bg-[#DC2626] text-white' : 'text-white/95 hover:text-white hover:bg-[#083B77]'; ?> transition uppercase whitespace-nowrap">
          Galeri Foto
        </a>

        <!-- VIDEO -->
        <a href="<?php echo esc_url( $ap_video_url ); ?>" class="px-2.5 lg:px-3 py-3.5 <?php echo is_category( 'video' ) ? 'bg-[#DC2626] text-white' : 'text-white/95 hover:text-white hover:bg-[#083B77]'; ?> transition uppercase whitespace-nowrap">
          Video
        </a>

        <!-- MENU LAINNYA (MEGA DROPDOWN KATEGORI TAMBAHAN & KABAR REGIONAL) -->
        <div class="relative nav-dropdown-group">
          <button type="button" class="px-2.5 lg:px-3 py-3.5 text-white/95 hover:text-white hover:bg-[#083B77] transition flex items-center gap-1 uppercase whitespace-nowrap cursor-pointer">
            <span>Lainnya</span>
            <svg class="w-3 h-3 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
          </button>

          <div class="nav-dropdown-menu absolute right-0 top-full w-[540px] bg-white text-slate-800 shadow-2xl rounded-b-xl border border-slate-200 p-5 z-50">
            <div class="grid grid-cols-3 gap-5">
              <!-- Kolom 1 & 2: Kategori Tambahan -->
              <div class="col-span-2">
                <p class="text-[10px] font-extrabold text-[#DC2626] uppercase tracking-wider pb-2 mb-2 border-b border-slate-100">
                  Kanal Berita &amp; Khusus
                </p>
                <div class="grid grid-cols-2 gap-1">
                  <?php foreach ( $more_nav_items as $m_item ) : ?>
                    <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( $m_item['slug'], $m_item['alt'] ) ); ?>" class="px-2 py-1.5 rounded text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0B4D9C] transition">
                      <?php echo esc_html( $m_item['label'] ); ?>
                    </a>
                  <?php endforeach; ?>
                </div>
              </div>

              <!-- Kolom 3: Kabar Regional & Iklan Baris -->
              <div class="border-l border-slate-100 pl-4">
                <p class="text-[10px] font-extrabold text-[#0B4D9C] uppercase tracking-wider pb-2 mb-2 border-b border-slate-100">
                  Kabar Regional
                </p>
                <div class="space-y-1 mb-3">
                  <?php foreach ( $regional_nav_items as $r_slug => $r_label ) : ?>
                    <a href="<?php echo esc_url( analisapost_get_regional_link( $r_slug ) ); ?>" class="block px-2 py-1 rounded text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0B4D9C] transition">
                      📍 <?php echo esc_html( $r_label ); ?>
                    </a>
                  <?php endforeach; ?>
                </div>
                <a href="<?php echo esc_url( $ap_iklan_url ); ?>" class="block text-center bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold py-1.5 rounded-lg transition">
                  Iklan Baris Jatim
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Search Box Desktop -->
      <div class="flex items-center pl-2">
        <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative flex items-center">
          <input type="search" name="s" placeholder="Cari berita..." class="bg-[#083B77] text-xs text-white placeholder-blue-200 pl-3 pr-7 py-1.5 rounded-full border border-blue-400/40 focus:outline-none focus:bg-white focus:text-slate-900 focus:placeholder-slate-400 w-32 xl:w-44 transition">
          <button type="submit" class="absolute right-2.5 text-white hover:text-slate-200" aria-label="Submit Cari">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          </button>
        </form>
      </div>
    </div>

    <!-- MOBILE SCROLLABLE CATEGORY BAR -->
    <div class="md:hidden flex items-center px-3 py-2 space-x-2 overflow-x-auto whitespace-nowrap no-scrollbar text-xs font-bold">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-3 py-1 rounded-full <?php echo is_front_page() ? 'bg-[#DC2626] text-white font-extrabold' : 'text-white/90 hover:text-white'; ?>">Home</a>
      <?php foreach ( $primary_nav_items as $nav ) : ?>
        <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( $nav['slug'], $nav['alt'] ) ); ?>" class="px-2.5 py-1 text-white/95 hover:text-white"><?php echo esc_html( $nav['label'] ); ?></a>
      <?php endforeach; ?>
      <a href="<?php echo esc_url( $ap_galeri_url ); ?>" class="px-2.5 py-1 text-white/95 hover:text-white">Galeri Foto</a>
      <a href="<?php echo esc_url( $ap_video_url ); ?>" class="px-2.5 py-1 text-white/95 hover:text-white">Video</a>
      <a href="<?php echo esc_url( analisapost_get_regional_link( 'jawa-timur' ) ); ?>" class="px-2.5 py-1 text-white/95 hover:text-white">Regional</a>
    </div>
  </nav>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const menuBtn = document.getElementById('mobile-menu-toggle');
      const drawer = document.getElementById('mobile-menu-drawer');
      const searchBtn = document.getElementById('mobile-search-toggle');
      const searchBar = document.getElementById('mobile-search-bar');

      if (menuBtn && drawer) {
        menuBtn.addEventListener('click', function() {
          drawer.classList.toggle('hidden');
        });
      }
      if (searchBtn && searchBar) {
        searchBtn.addEventListener('click', function() {
          searchBar.classList.toggle('hidden');
        });
      }
    });
  </script>
