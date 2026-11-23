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

<!-- WRAPPER UTAMA SITUS -->
<div class="max-w-[1380px] mx-auto bg-white shadow-xl min-h-screen border-x border-slate-200">
  
  <!-- 1. TOP UTILITY BAR (DESKTOP & TABLET) -->
  <div class="bg-[#0F172A] text-slate-300 text-xs px-4 md:px-8 py-2 flex justify-between items-center border-b border-slate-800">
    <div class="flex items-center space-x-3 overflow-x-auto whitespace-nowrap no-scrollbar">
      <span class="text-slate-300 font-medium hidden sm:inline flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <?php echo date_i18n( 'l, j F Y' ); ?>
      </span>
      <span class="text-slate-600 hidden sm:inline">|</span>
      <span class="bg-[#DC2626] text-white text-[10px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider">TRENDING</span>
      <div class="flex space-x-3 text-slate-300 font-medium text-xs">
        <a href="<?php echo esc_url( home_url( '/?s=Pilkada' ) ); ?>" class="hover:text-white transition">#PilkadaJatim</a>
        <a href="<?php echo esc_url( home_url( '/?s=Investasi' ) ); ?>" class="hover:text-white transition">#InvestasiSurabaya</a>
        <a href="<?php echo esc_url( home_url( '/?s=UMKM' ) ); ?>" class="hover:text-white transition">#UMKMBali</a>
        <a href="<?php echo esc_url( home_url( '/?s=Wisata' ) ); ?>" class="hover:text-white transition hidden md:inline">#WisataKuliner</a>
      </div>
    </div>
    <div class="hidden md:flex items-center space-x-4 text-xs">
      <span class="text-slate-400">Media Online Independen • Surabaya, Jawa Timur</span>
      <span class="text-slate-700">|</span>
      <div class="flex space-x-2 text-slate-300 font-bold text-[11px]">
        <a href="https://facebook.com" target="_blank" rel="noopener" class="w-5 h-5 bg-slate-800 rounded flex items-center justify-center hover:bg-[#0B4D9C] transition">f</a>
        <a href="https://instagram.com" target="_blank" rel="noopener" class="w-5 h-5 bg-slate-800 rounded flex items-center justify-center hover:bg-[#DC2626] transition">ig</a>
        <a href="https://tiktok.com" target="_blank" rel="noopener" class="w-5 h-5 bg-slate-800 rounded flex items-center justify-center hover:bg-slate-700 transition">tk</a>
        <a href="https://youtube.com" target="_blank" rel="noopener" class="w-5 h-5 bg-slate-800 rounded flex items-center justify-center hover:bg-red-600 transition">yt</a>
      </div>
    </div>
  </div>

  <!-- 2. BRANDING & RUANG IKLAN LEADERBOARD (DESKTOP) -->
  <header class="hidden md:flex px-4 md:px-8 py-4 items-center justify-between gap-6 border-b border-slate-100 bg-white">
    <!-- Logo + Tagline + Slogan -->
    <div class="flex items-center gap-4">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col group">
        <div class="flex items-center gap-2">
          <!-- Logo Symbol + Text -->
          <span class="text-3xl lg:text-4xl font-extrabold tracking-tight font-sans">
            <span class="text-[#0B4D9C] group-hover:opacity-90 transition">Analisa</span><span class="text-[#DC2626]">Post</span>
          </span>
          <span class="bg-[#DC2626] text-white text-[9px] font-black px-1.5 py-0.5 rounded uppercase tracking-wider">NEWS</span>
        </div>
        <p class="text-[10px] text-slate-500 font-bold tracking-widest uppercase mt-0.5">Simple and Independent</p>
      </a>

      <!-- Slogan Divider & Text -->
      <div class="h-9 w-[1.5px] bg-slate-300 hidden lg:block"></div>
      <div class="hidden lg:block text-xs leading-tight text-slate-600">
        <span class="font-medium text-slate-500">Suara Warga,</span><br>
        <span class="font-extrabold text-slate-800">Cerita Nyata</span>
      </div>
    </div>

    <!-- RUANG IKLAN BANNER LEADERBOARD (728 x 90) -->
    <div class="w-full lg:w-[728px] h-[90px] rounded-lg border border-slate-200 bg-gradient-to-r from-blue-50 via-sky-50 to-indigo-50 flex items-center justify-between px-6 relative overflow-hidden shadow-2xs">
      <div class="z-10">
        <span class="text-[11px] font-extrabold text-[#0B4D9C] uppercase tracking-wider block">RUANG IKLAN</span>
        <p class="text-xs font-bold text-slate-700 mt-0.5">728 x 90 px</p>
        <p class="text-[10px] text-slate-400 mt-0.5 hidden sm:block">Slot Iklan Banner Utama Desktop — Hubungi Redaksi untuk Pemasangan</p>
      </div>
      <div class="z-10 text-right">
        <a href="https://wa.me/6281234567890?text=Halo%20Redaksi%20AnalisaPost,%20saya%20ingin%20pasang%20iklan%20banner%20728x90" target="_blank" rel="noopener" class="text-[11px] font-bold bg-white text-[#0B4D9C] border border-[#0B4D9C]/30 hover:bg-[#0B4D9C] hover:text-white px-3 py-1 rounded transition shadow-2xs inline-block">
          Pasang Iklan →
        </a>
      </div>
      <!-- Background Graphic Accents -->
      <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-blue-100/60 pointer-events-none"></div>
      <div class="absolute right-24 -top-8 w-24 h-24 rounded-full bg-indigo-100/40 pointer-events-none"></div>
    </div>
  </header>

  <!-- 2B. MOBILE HEADER (BAR TOP KHUSUS HP) -->
  <div class="md:hidden px-4 py-3 bg-white flex items-center justify-between border-b border-slate-200 sticky top-0 z-40">
    <!-- Hamburger Button -->
    <button id="mobile-menu-toggle" type="button" class="p-1.5 text-[#0B4D9C] hover:bg-slate-100 rounded-lg focus:outline-none" aria-label="Buka Menu">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>

    <!-- Centered Logo -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col items-center">
      <div class="flex items-center gap-1">
        <span class="text-2xl font-extrabold tracking-tight font-sans">
          <span class="text-[#0B4D9C]">Analisa</span><span class="text-[#DC2626]">Post</span>
        </span>
      </div>
      <span class="text-[9px] text-slate-500 font-semibold tracking-wider uppercase -mt-0.5">Simple and Independent</span>
    </a>

    <!-- Mobile Search Toggle -->
    <button id="mobile-search-toggle" type="button" class="p-1.5 text-[#0B4D9C] hover:bg-slate-100 rounded-lg focus:outline-none" aria-label="Cari Berita">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
      </svg>
    </button>
  </div>

  <!-- MOBILE SEARCH BAR (DROPDOWN) -->
  <div id="mobile-search-bar" class="hidden md:hidden px-4 py-3 bg-slate-50 border-b border-slate-200">
    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2">
      <input type="search" name="s" placeholder="Ketik kata kunci berita..." class="w-full text-xs bg-white border border-slate-300 rounded-lg px-3 py-2 text-slate-800 focus:outline-none focus:border-[#0B4D9C]">
      <button type="submit" class="bg-[#0B4D9C] text-white text-xs font-bold px-4 py-2 rounded-lg">Cari</button>
    </form>
  </div>

  <!-- MOBILE SLIDE-OUT DRAWER MENU -->
  <div id="mobile-menu-drawer" class="hidden md:hidden bg-slate-900 text-white px-4 py-5 border-b border-slate-800 transition">
    <div class="grid grid-cols-2 gap-2 text-xs font-bold uppercase tracking-wider mb-4">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="p-2.5 rounded bg-[#DC2626] text-white text-center">HOME</a>
      <a href="<?php echo esc_url( home_url( '/?s=Nasional' ) ); ?>" class="p-2.5 rounded bg-slate-800 hover:bg-[#0B4D9C] text-center">Nasional</a>
      <a href="<?php echo esc_url( home_url( '/?s=Politik' ) ); ?>" class="p-2.5 rounded bg-slate-800 hover:bg-[#0B4D9C] text-center">Politik</a>
      <a href="<?php echo esc_url( home_url( '/?s=Hukum' ) ); ?>" class="p-2.5 rounded bg-slate-800 hover:bg-[#0B4D9C] text-center">Hukum</a>
      <a href="<?php echo esc_url( home_url( '/?s=Ekonomi' ) ); ?>" class="p-2.5 rounded bg-slate-800 hover:bg-[#0B4D9C] text-center">Ekonomi</a>
      <a href="<?php echo esc_url( home_url( '/?s=Pariwisata' ) ); ?>" class="p-2.5 rounded bg-slate-800 hover:bg-[#0B4D9C] text-center">Pariwisata</a>
      <a href="<?php echo esc_url( home_url( '/?s=Seni' ) ); ?>" class="p-2.5 rounded bg-slate-800 hover:bg-[#0B4D9C] text-center">Seni & Budaya</a>
      <a href="<?php echo esc_url( home_url( '/?s=Regional' ) ); ?>" class="p-2.5 rounded bg-slate-800 hover:bg-[#0B4D9C] text-center">Regional</a>
    </div>
    <div class="border-t border-slate-800 pt-3 flex justify-between items-center text-[11px] text-slate-400">
      <span>AnalisaPost Mobile</span>
      <a href="<?php echo esc_url( get_post_type_archive_link( 'iklan_baris' ) ); ?>" class="text-emerald-400 font-bold hover:underline">Pasang Iklan Baris →</a>
    </div>
  </div>

  <!-- 3. MAIN NAVBAR MENU (SOLID ROYAL BLUE #0B4D9C) -->
  <nav class="bg-[#0B4D9C] text-white sticky top-0 z-30 shadow-md">
    
    <!-- DESKTOP NAVBAR -->
    <div class="hidden md:flex items-center justify-between px-4 md:px-8">
      <div class="flex items-center space-x-0.5 text-xs lg:text-[13px] font-bold tracking-wide overflow-x-auto whitespace-nowrap no-scrollbar">
        <!-- HOME TAB (SOLID RED #DC2626) -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-5 py-3.5 <?php echo is_front_page() ? 'bg-[#DC2626] text-white font-extrabold' : 'bg-transparent text-white hover:bg-[#083B77]'; ?> transition flex items-center">
          HOME
        </a>

        <!-- DAFTAR KATEGORI UTAMA DENGAN DROPDOWN CHEVRON -->
        <?php
        $nav_categories = array(
            'Nasional'      => '/?s=Nasional',
            'Politik'       => '/?s=Politik',
            'Hukum'         => '/?s=Hukum',
            'Ekonomi'       => '/?s=Ekonomi',
            'Pariwisata'    => '/?s=Pariwisata',
            'Seni & Budaya' => '/?s=Seni',
            'Lifestyle'     => '/?s=Lifestyle',
            'Regional'      => '/?s=Regional',
        );

        // Jika WordPress sudah memiliki kategori asli, kita cocokkan
        $wp_cats = get_categories( array( 'hide_empty' => false, 'number' => 8 ) );
        $cat_slug_map = array();
        foreach ( $wp_cats as $wc ) {
            $cat_slug_map[ strtolower( $wc->name ) ] = get_category_link( $wc->term_id );
        }

        foreach ( $nav_categories as $name => $fallback_url ) :
            $target_url = $fallback_url;
            $lower_name = strtolower( $name );
            foreach ( $cat_slug_map as $cname => $clink ) {
                if ( str_contains( $cname, $lower_name ) || str_contains( $lower_name, $cname ) ) {
                    $target_url = $clink;
                    break;
                }
            }
        ?>
          <a href="<?php echo esc_url( home_url( $target_url ) ); ?>" class="px-3.5 py-3.5 text-white/95 hover:text-white hover:bg-[#083B77] transition flex items-center gap-1 uppercase">
            <span><?php echo esc_html( $name ); ?></span>
            <svg class="w-3 h-3 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
          </a>
        <?php endforeach; ?>

        <!-- Menu Khusus Iklan Baris -->
        <a href="<?php echo esc_url( get_post_type_archive_link( 'iklan_baris' ) ); ?>" class="px-3.5 py-3.5 text-emerald-300 hover:text-white hover:bg-[#083B77] transition flex items-center gap-1 uppercase font-bold">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
          <span>IKLAN BARIS</span>
        </a>
      </div>

      <!-- Search Icon Desktop -->
      <div class="flex items-center pl-3">
        <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative flex items-center">
          <input type="search" name="s" placeholder="Cari berita..." class="bg-[#083B77] text-xs text-white placeholder-blue-200 pl-3 pr-8 py-1.5 rounded-full border border-blue-400/40 focus:outline-none focus:bg-white focus:text-slate-900 focus:placeholder-slate-400 w-36 lg:w-48 transition">
          <button type="submit" class="absolute right-2.5 text-white hover:text-slate-200" aria-label="Submit Cari">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          </button>
        </form>
      </div>
    </div>

    <!-- MOBILE SCROLLABLE CATEGORY BAR (SOLID ROYAL BLUE) -->
    <div class="md:hidden flex items-center px-3 py-2 space-x-2 overflow-x-auto whitespace-nowrap no-scrollbar text-xs font-bold">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-3 py-1 rounded-full <?php echo is_front_page() ? 'bg-white/20 text-white font-extrabold border border-white/40' : 'text-white/90 hover:text-white'; ?>">
        Home
      </a>
      <a href="<?php echo esc_url( home_url( '/?s=Nasional' ) ); ?>" class="px-3 py-1 text-white/90 hover:text-white">Nasional</a>
      <a href="<?php echo esc_url( home_url( '/?s=Politik' ) ); ?>" class="px-3 py-1 text-white/90 hover:text-white">Politik</a>
      <a href="<?php echo esc_url( home_url( '/?s=Hukum' ) ); ?>" class="px-3 py-1 text-white/90 hover:text-white">Hukum</a>
      <a href="<?php echo esc_url( home_url( '/?s=Ekonomi' ) ); ?>" class="px-3 py-1 text-white/90 hover:text-white">Ekonomi</a>
      <a href="<?php echo esc_url( home_url( '/?s=Pariwisata' ) ); ?>" class="px-3 py-1 text-white/90 hover:text-white">Pariwisata</a>
      <a href="<?php echo esc_url( home_url( '/?s=Budaya' ) ); ?>" class="px-3 py-1 text-white/90 hover:text-white">Budaya</a>
      <a href="<?php echo esc_url( home_url( '/?s=Pendidikan' ) ); ?>" class="px-3 py-1 text-white/90 hover:text-white">Pendidikan</a>
      <a href="<?php echo esc_url( home_url( '/?s=Kuliner' ) ); ?>" class="px-3 py-1 text-white/90 hover:text-white">Kuliner</a>
      <a href="<?php echo esc_url( home_url( '/?s=Regional' ) ); ?>" class="px-3 py-1 text-white/90 hover:text-white">Regional</a>
    </div>
  </nav>

  <script>
    // Toggle Mobile Drawer & Search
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
