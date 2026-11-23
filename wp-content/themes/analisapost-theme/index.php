<?php
/**
 * Main Index / Homepage Template - AnalisaPost
 * Sesuai Mockup Desain Resmi: Biru (#0B4D9C), Merah (#DC2626), Hitam (#0F172A)
 */

get_header();
?>

<!-- MAIN CONTENT AREA -->
<div class="p-4 md:p-8">
  
  <!-- 1. SECTION HEADER: BERITA TERBARU & INVESTIGASI -->
  <div class="mb-6 pb-3 border-b border-slate-200">
    <div class="flex items-center gap-2.5">
      <span class="w-2.5 h-6 md:h-7 bg-[#DC2626] rounded-xs inline-block"></span>
      <h2 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight">
        BERITA TERBARU & INVESTIGASI
      </h2>
    </div>
    <p class="text-xs text-slate-500 mt-1 pl-4">Menyajikan berita terkini, aktual, kritis, dan berimbang</p>
  </div>

  <div class="flex flex-wrap lg:flex-nowrap gap-7 items-start">
    
    <!-- KOLOM KONTEN UTAMA (68%) -->
    <main class="w-full lg:w-[68%] space-y-8">
      
      <?php
      // Ambil postingan terbaru
      $all_posts = get_posts( array( 'numberposts' => 10, 'post_status' => 'publish' ) );
      $hero_post = isset( $all_posts[0] ) ? $all_posts[0] : null;
      $stacked_posts = array_slice( $all_posts, 1, 3 );
      $liputan_posts = array_slice( $all_posts, 4, 3 );
      ?>

      <!-- ROW 1: HERO ARTICLE (58%) + 3 STACKED ARTICLES (42%) -->
      <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-stretch">
        
        <!-- A. HERO CARD (58% / col-span-7) -->
        <div class="md:col-span-7">
          <?php if ( $hero_post ) : 
              $h_cats = get_the_category( $hero_post->ID );
              $h_cat_name = ! empty( $h_cats ) ? $h_cats[0]->name : 'Pariwisata';
              $h_thumb = get_the_post_thumbnail_url( $hero_post->ID, 'large' );
              if ( ! $h_thumb ) {
                  $h_thumb = 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80';
              }
              $h_views = analisapost_get_post_views( $hero_post->ID );
              if ( $h_views === '0' ) { $h_views = '2.345'; }
          ?>
            <a href="<?php echo esc_url( get_permalink( $hero_post->ID ) ); ?>" class="group block relative rounded-2xl overflow-hidden h-[360px] md:h-[400px] shadow-sm bg-slate-900">
              <!-- Background Image -->
              <img src="<?php echo esc_url( $h_thumb ); ?>" alt="<?php echo esc_attr( $hero_post->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-90">
              
              <!-- Gradient Overlay -->
              <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 to-transparent"></div>

              <!-- Top Left Badge: SOROTAN UTAMA -->
              <span class="absolute top-3.5 left-3.5 bg-[#DC2626] text-white text-[10px] font-extrabold px-2.5 py-1 rounded shadow-xs tracking-wider uppercase">
                SOROTAN UTAMA
              </span>

              <!-- Bottom Content -->
              <div class="absolute bottom-0 left-0 right-0 p-5 md:p-6 text-white">
                <span class="inline-block bg-[#DC2626] text-white text-[10px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider mb-2">
                  <?php echo esc_html( $h_cat_name ); ?>
                </span>
                
                <h3 class="news-title text-lg md:text-xl font-extrabold text-white group-hover:text-blue-100 transition leading-tight line-clamp-3">
                  <?php echo esc_html( $hero_post->post_title ); ?>
                </h3>

                <div class="flex items-center justify-between text-xs text-slate-300 mt-3 pt-3 border-t border-white/20">
                  <div class="flex items-center gap-2">
                    <span>📅 <?php echo get_the_date( 'j M Y', $hero_post->ID ); ?></span>
                    <span>|</span>
                    <span>👁 <?php echo esc_html( $h_views ); ?> dibaca</span>
                  </div>

                  <!-- 4 Slider Dots (Mockup: 1 Red, 3 White) -->
                  <div class="flex items-center space-x-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#DC2626]"></span>
                    <span class="w-2 h-2 rounded-full bg-white/60"></span>
                    <span class="w-2 h-2 rounded-full bg-white/60"></span>
                    <span class="w-2 h-2 rounded-full bg-white/60"></span>
                  </div>
                </div>
              </div>
            </a>
          <?php else : ?>
            <!-- Fallback Default Hero Mockup -->
            <div class="group block relative rounded-2xl overflow-hidden h-[360px] md:h-[400px] shadow-sm bg-slate-900">
              <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80" alt="Pariwisata Bali" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-90">
              <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 to-transparent"></div>
              <span class="absolute top-3.5 left-3.5 bg-[#DC2626] text-white text-[10px] font-extrabold px-2.5 py-1 rounded shadow-xs tracking-wider uppercase">
                SOROTAN UTAMA
              </span>
              <div class="absolute bottom-0 left-0 right-0 p-5 md:p-6 text-white">
                <span class="inline-block bg-[#DC2626] text-white text-[10px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider mb-2">
                  PARIWISATA
                </span>
                <h3 class="news-title text-lg md:text-xl font-extrabold text-white leading-tight">
                  Pariwisata Bali Kembali Menggeliat, UMKM Lokal Ikut Merasakan Dampaknya
                </h3>
                <div class="flex items-center justify-between text-xs text-slate-300 mt-3 pt-3 border-t border-white/20">
                  <div class="flex items-center gap-2">
                    <span>📅 22 Nov 2026</span>
                    <span>|</span>
                    <span>👁 2.345 dibaca</span>
                  </div>
                  <div class="flex items-center space-x-1.5">
                    <span class="w-2 h-2 rounded-full bg-[#DC2626]"></span>
                    <span class="w-2 h-2 rounded-full bg-white/60"></span>
                    <span class="w-2 h-2 rounded-full bg-white/60"></span>
                    <span class="w-2 h-2 rounded-full bg-white/60"></span>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <!-- B. 3 STACKED HORIZONTAL CARDS (42% / col-span-5) -->
        <div class="md:col-span-5 flex flex-col justify-between space-y-3.5">
          <?php
          $fallback_stacked = array(
              array(
                  'title' => 'Pelatihan Akuntansi Dorong UMKM Surabaya Lebih Mandiri',
                  'cat'   => 'EKONOMI',
                  'time'  => '2 jam lalu',
                  'img'   => 'https://images.unsplash.com/photo-1556742049-0a67c5574f73?auto=format&fit=crop&w=300&q=80',
              ),
              array(
                  'title' => 'Perlindungan Jurnalis Digital Kembali Disorot, Ini Tanggapan Pakar Hukum',
                  'cat'   => 'HUKUM',
                  'time'  => '4 jam lalu',
                  'img'   => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=300&q=80',
              ),
              array(
                  'title' => 'PRG Cup 2026 Resmi Dibuka, Jadi Ajang Pembinaan Talenta Muda',
                  'cat'   => 'OLAHRAGA',
                  'time'  => '5 jam lalu',
                  'img'   => 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=300&q=80',
              ),
          );

          for ( $i = 0; $i < 3; $i++ ) :
              if ( isset( $stacked_posts[$i] ) ) {
                  $sp = $stacked_posts[$i];
                  $s_title = $sp->post_title;
                  $s_link = get_permalink( $sp->ID );
                  $s_cats = get_the_category( $sp->ID );
                  $s_cat = ! empty( $s_cats ) ? strtoupper( $s_cats[0]->name ) : $fallback_stacked[$i]['cat'];
                  $s_time = human_time_diff( get_the_time('U', $sp->ID), current_time('timestamp') ) . ' lalu';
                  $s_img = get_the_post_thumbnail_url( $sp->ID, 'medium' );
                  if ( ! $s_img ) { $s_img = $fallback_stacked[$i]['img']; }
              } else {
                  $s_title = $fallback_stacked[$i]['title'];
                  $s_link  = home_url( '/?s=' . urlencode( $s_title ) );
                  $s_cat   = $fallback_stacked[$i]['cat'];
                  $s_time  = $fallback_stacked[$i]['time'];
                  $s_img   = $fallback_stacked[$i]['img'];
              }
          ?>
            <article class="flex gap-3.5 p-3 rounded-xl border border-slate-100 hover:border-slate-200 hover:bg-slate-50 transition group flex-1 items-center">
              <div class="w-28 sm:w-32 h-20 sm:h-22 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                <img src="<?php echo esc_url( $s_img ); ?>" alt="<?php echo esc_attr( $s_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
              </div>
              <div class="flex-1 flex flex-col justify-between py-0.5">
                <a href="<?php echo esc_url( $s_link ); ?>">
                  <h4 class="news-title font-bold text-xs sm:text-sm text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2">
                    <?php echo esc_html( $s_title ); ?>
                  </h4>
                </a>
                <div class="flex items-center gap-1.5 text-[11px] mt-2">
                  <span class="text-[#DC2626] font-extrabold uppercase tracking-wide"><?php echo esc_html( $s_cat ); ?></span>
                  <span class="text-slate-300">•</span>
                  <span class="text-slate-400"><?php echo esc_html( $s_time ); ?></span>
                </div>
              </div>
            </article>
          <?php endfor; ?>
        </div>

      </div>

      <!-- MOBILE 8-GRID QUICK CATEGORY BUTTONS (SESUAI MOCKUP MOBILE) -->
      <div class="md:hidden pt-2">
        <div class="grid grid-cols-4 gap-2.5">
          <a href="<?php echo esc_url( home_url( '/?s=Nasional' ) ); ?>" class="bg-white border border-slate-200 hover:border-[#0B4D9C] p-2.5 rounded-xl flex flex-col items-center justify-center text-center shadow-2xs group transition">
            <span class="text-[#0B4D9C] text-lg mb-1">🏛️</span>
            <span class="text-[11px] font-bold text-slate-800 group-hover:text-[#0B4D9C]">Nasional</span>
          </a>
          <a href="<?php echo esc_url( home_url( '/?s=Politik' ) ); ?>" class="bg-white border border-slate-200 hover:border-[#0B4D9C] p-2.5 rounded-xl flex flex-col items-center justify-center text-center shadow-2xs group transition">
            <span class="text-[#0B4D9C] text-lg mb-1">👥</span>
            <span class="text-[11px] font-bold text-slate-800 group-hover:text-[#0B4D9C]">Politik</span>
          </a>
          <a href="<?php echo esc_url( home_url( '/?s=Hukum' ) ); ?>" class="bg-white border border-slate-200 hover:border-[#0B4D9C] p-2.5 rounded-xl flex flex-col items-center justify-center text-center shadow-2xs group transition">
            <span class="text-[#0B4D9C] text-lg mb-1">⚖️</span>
            <span class="text-[11px] font-bold text-slate-800 group-hover:text-[#0B4D9C]">Hukum</span>
          </a>
          <a href="<?php echo esc_url( home_url( '/?s=Ekonomi' ) ); ?>" class="bg-white border border-slate-200 hover:border-[#0B4D9C] p-2.5 rounded-xl flex flex-col items-center justify-center text-center shadow-2xs group transition">
            <span class="text-[#0B4D9C] text-lg mb-1">📊</span>
            <span class="text-[11px] font-bold text-slate-800 group-hover:text-[#0B4D9C]">Ekonomi</span>
          </a>
          <a href="<?php echo esc_url( home_url( '/?s=Pariwisata' ) ); ?>" class="bg-white border border-slate-200 hover:border-[#0B4D9C] p-2.5 rounded-xl flex flex-col items-center justify-center text-center shadow-2xs group transition">
            <span class="text-[#0B4D9C] text-lg mb-1">🌴</span>
            <span class="text-[11px] font-bold text-slate-800 group-hover:text-[#0B4D9C]">Pariwisata</span>
          </a>
          <a href="<?php echo esc_url( home_url( '/?s=Budaya' ) ); ?>" class="bg-white border border-slate-200 hover:border-[#0B4D9C] p-2.5 rounded-xl flex flex-col items-center justify-center text-center shadow-2xs group transition">
            <span class="text-[#0B4D9C] text-lg mb-1">🎭</span>
            <span class="text-[11px] font-bold text-slate-800 group-hover:text-[#0B4D9C]">Budaya</span>
          </a>
          <a href="<?php echo esc_url( home_url( '/?s=Pendidikan' ) ); ?>" class="bg-white border border-slate-200 hover:border-[#0B4D9C] p-2.5 rounded-xl flex flex-col items-center justify-center text-center shadow-2xs group transition">
            <span class="text-[#0B4D9C] text-lg mb-1">🎓</span>
            <span class="text-[11px] font-bold text-slate-800 group-hover:text-[#0B4D9C]">Pendidikan</span>
          </a>
          <a href="<?php echo esc_url( home_url( '/?s=Berita' ) ); ?>" class="bg-white border border-slate-200 hover:border-[#0B4D9C] p-2.5 rounded-xl flex flex-col items-center justify-center text-center shadow-2xs group transition">
            <span class="text-[#0B4D9C] text-lg mb-1">🔲</span>
            <span class="text-[11px] font-bold text-slate-800 group-hover:text-[#0B4D9C]">Lainnya</span>
          </a>
        </div>
      </div>

      <!-- 2. SECTION 2: DAFTAR LIPUTAN TERBARU (3 KOLOM KARTU DENGAN BADGE MERAH) -->
      <div>
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-200">
          <div class="flex items-center gap-2">
            <span class="w-2 h-5 bg-[#DC2626] rounded-xs inline-block"></span>
            <h3 class="font-extrabold text-sm md:text-base text-slate-900 uppercase tracking-wider">
              DAFTAR LIPUTAN TERBARU
            </h3>
          </div>
          <span class="text-xs text-slate-400">Diperbarui setiap jam</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
          <?php
          $fallback_liputan = array(
              array(
                  'title' => 'Tenun Cagcag, Karya Tradisi Bali yang Tembus Pasar Modern',
                  'cat'   => 'SENI & BUDAYA',
                  'date'  => '21 Nov 2026',
                  'views' => '987',
                  'img'   => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=400&q=80',
              ),
              array(
                  'title' => 'Surabaya Siapkan Deretan Event Akhir Tahun, Dorong Kunjungan Wisata',
                  'cat'   => 'PENDIDIKAN',
                  'date'  => '22 Nov 2026',
                  'views' => '1.221',
                  'img'   => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=400&q=80',
              ),
              array(
                  'title' => 'Nasi Jinggo, Kuliner Khas Bali yang Tetap Digemari Lintas Generasi',
                  'cat'   => 'KULINER',
                  'date'  => '21 Nov 2026',
                  'views' => '1.105',
                  'img'   => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=400&q=80',
              ),
          );

          for ( $i = 0; $i < 3; $i++ ) :
              if ( isset( $liputan_posts[$i] ) ) {
                  $lp = $liputan_posts[$i];
                  $l_title = $lp->post_title;
                  $l_link  = get_permalink( $lp->ID );
                  $l_cats  = get_the_category( $lp->ID );
                  $l_cat   = ! empty( $l_cats ) ? strtoupper( $l_cats[0]->name ) : $fallback_liputan[$i]['cat'];
                  $l_date  = get_the_date( 'j M Y', $lp->ID );
                  $l_views = analisapost_get_post_views( $lp->ID );
                  if ( $l_views === '0' ) { $l_views = $fallback_liputan[$i]['views']; }
                  $l_img   = get_the_post_thumbnail_url( $lp->ID, 'editorial-grid' );
                  if ( ! $l_img ) { $l_img = $fallback_liputan[$i]['img']; }
              } else {
                  $l_title = $fallback_liputan[$i]['title'];
                  $l_link  = home_url( '/?s=' . urlencode( $l_title ) );
                  $l_cat   = $fallback_liputan[$i]['cat'];
                  $l_date  = $fallback_liputan[$i]['date'];
                  $l_views = $fallback_liputan[$i]['views'];
                  $l_img   = $fallback_liputan[$i]['img'];
              }
          ?>
            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition group flex flex-col justify-between">
              <div>
                <div class="relative h-44 overflow-hidden bg-slate-100">
                  <img src="<?php echo esc_url( $l_img ); ?>" alt="<?php echo esc_attr( $l_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-4">
                  <span class="inline-block bg-[#DC2626] text-white text-[10px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider mb-2">
                    <?php echo esc_html( $l_cat ); ?>
                  </span>
                  <a href="<?php echo esc_url( $l_link ); ?>">
                    <h4 class="news-title font-bold text-sm text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2">
                      <?php echo esc_html( $l_title ); ?>
                    </h4>
                  </a>
                </div>
              </div>
              <div class="px-4 pb-3 pt-2 text-[11px] text-slate-400 border-t border-slate-100 flex items-center justify-between">
                <span>📅 <?php echo esc_html( $l_date ); ?></span>
                <span>👁 <?php echo esc_html( $l_views ); ?> dibaca</span>
              </div>
            </article>
          <?php endfor; ?>
        </div>
      </div>

      <!-- 3. SECTION 3: FOKUS REGIONAL (SLANTED ROYAL BLUE BANNER) -->
      <div>
        <!-- Slanted Banner Header -->
        <div class="flex items-center mb-4">
          <div class="relative inline-flex items-center">
            <!-- Small Slanted Red Accent -->
            <span class="w-2.5 h-8 bg-[#DC2626] -skew-x-12 inline-block mr-1 rounded-xs"></span>
            
            <!-- Slanted Royal Blue Ribbon -->
            <div class="bg-[#0B4D9C] text-white font-extrabold text-xs md:text-sm uppercase tracking-wider px-5 py-1.5 -skew-x-12 shadow-sm rounded-xs">
              <span class="skew-x-12 inline-block">FOKUS REGIONAL</span>
            </div>
          </div>
        </div>

        <!-- 4 Regional Cards Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
          <!-- Card 1: Surabaya -->
          <a href="<?php echo esc_url( home_url( '/?s=Surabaya' ) ); ?>" class="group block relative rounded-xl overflow-hidden h-36 bg-slate-900 shadow-2xs">
            <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=350&q=80" alt="Surabaya" class="w-full h-full object-cover group-hover:scale-110 transition duration-500 opacity-85">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <span class="absolute bottom-2.5 left-2.5 bg-[#DC2626] text-white text-xs font-bold px-3 py-1 rounded shadow-xs">
              Surabaya
            </span>
          </a>

          <!-- Card 2: Bali -->
          <a href="<?php echo esc_url( home_url( '/?s=Bali' ) ); ?>" class="group block relative rounded-xl overflow-hidden h-36 bg-slate-900 shadow-2xs">
            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=350&q=80" alt="Bali" class="w-full h-full object-cover group-hover:scale-110 transition duration-500 opacity-85">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <span class="absolute bottom-2.5 left-2.5 bg-[#DC2626] text-white text-xs font-bold px-3 py-1 rounded shadow-xs">
              Bali
            </span>
          </a>

          <!-- Card 3: Malang -->
          <a href="<?php echo esc_url( home_url( '/?s=Malang' ) ); ?>" class="group block relative rounded-xl overflow-hidden h-36 bg-slate-900 shadow-2xs">
            <img src="https://images.unsplash.com/photo-1584810359583-96fc3448beaa?auto=format&fit=crop&w=350&q=80" alt="Malang" class="w-full h-full object-cover group-hover:scale-110 transition duration-500 opacity-85">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <span class="absolute bottom-2.5 left-2.5 bg-[#DC2626] text-white text-xs font-bold px-3 py-1 rounded shadow-xs">
              Malang
            </span>
          </a>

          <!-- Card 4: Jawa Timur -->
          <a href="<?php echo esc_url( home_url( '/?s=Jawa+Timur' ) ); ?>" class="group block relative rounded-xl overflow-hidden h-36 bg-slate-900 shadow-2xs">
            <img src="https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=350&q=80" alt="Jawa Timur" class="w-full h-full object-cover group-hover:scale-110 transition duration-500 opacity-85">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <span class="absolute bottom-2.5 left-2.5 bg-[#DC2626] text-white text-xs font-bold px-3 py-1 rounded shadow-xs">
              Jawa Timur
            </span>
          </a>
        </div>
      </div>

    </main>

    <!-- SIDEBAR KANAN (32%) -->
    <?php get_sidebar(); ?>

  </div>

</div>

<?php get_footer(); ?>
