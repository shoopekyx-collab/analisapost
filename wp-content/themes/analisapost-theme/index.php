<?php
/**
 * Main Index / Homepage Template - AnalisaPost
 * Urutan Homepage sesuai dokumen spesifikasi resmi (1–13):
 * 1. Berita Terbaru (Hero Manual Sorotan Utama + Stacked + Liputan Terbaru)
 * 2. Berita Terpopuler (Sidebar Otomatis berdasarkan views)
 * 3. Fokus Regional (/regional/<daerah>)
 * 4. Ekonomi & UMKM
 * 5. Politik & 6. Hukum dan Kriminal
 * 7. Pariwisata
 * 8. Pendidikan & 9. Seni & Budaya
 * 10. Lifestyle & Kuliner
 * 11. Olahraga & 12. Teknologi & Otomotif
 * + Galeri Foto Preview Berwatermark & 13. Video AnalisaPost
 */

get_header();

// Helper lokal untuk mengambil artikel per daftar slug kategori
$ap_get_posts_by_cats = function( array $slugs, int $count = 3 ): array {
    $cat_ids = array();
    foreach ( $slugs as $slug ) {
        $term = get_category_by_slug( $slug );
        if ( $term instanceof \WP_Term ) {
            $cat_ids[] = (int) $term->term_id;
        }
    }
    if ( empty( $cat_ids ) ) {
        return array();
    }
    return get_posts( array(
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => $count,
        'category__in'   => $cat_ids,
    ) );
};

// 1. Ambil Sorotan Utama (prioritas yang dipilih manual via _analisapost_headline = 1)
$headline_posts = get_posts( array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 4,
    'meta_key'       => '_analisapost_headline',
    'meta_value'     => '1',
) );

$latest_posts = get_posts( array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 10,
) );

// Jika belum ada yang ditandai manual sebagai Berita Utama, pakai 4 berita terbaru
$hero_slides = ! empty( $headline_posts ) ? $headline_posts : array_slice( $latest_posts, 0, 4 );
$hero_ids    = array_map( fn( $p ) => (int) $p->ID, $hero_slides );

// Ambil berita untuk 3 kartu bertumpuk & 3 kartu daftar liputan terbaru (hindari duplikat dengan hero pertama)
$primary_hero_id = ! empty( $hero_ids ) ? $hero_ids[0] : 0;
$non_hero_latest = array_values( array_filter( $latest_posts, fn( $p ) => (int) $p->ID !== $primary_hero_id ) );
$stacked_posts   = array_slice( $non_hero_latest, 0, 3 );
$liputan_posts   = array_slice( $non_hero_latest, 3, 3 );
?>

<!-- MAIN CONTENT AREA -->
<div class="p-4 md:p-8">
  
  <!-- ===================================================================== -->
  <!-- 1. BERITA TERBARU & 2. BERITA TERPOPULER (SIDEBAR) -->
  <!-- ===================================================================== -->
  <div class="mb-6 pb-3 border-b border-slate-200 flex flex-wrap items-end justify-between gap-2">
    <div>
      <div class="flex items-center gap-2.5">
        <span class="w-2.5 h-6 md:h-7 bg-[#DC2626] rounded-xs inline-block"></span>
        <h2 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight">
          BERITA TERBARU
        </h2>
      </div>
      <p class="text-xs text-slate-500 mt-1 pl-4">Menyajikan berita terkini, aktual, kritis, dan berimbang</p>
    </div>
    <span class="text-[11px] font-semibold text-slate-400">Diperbarui secara berkala</span>
  </div>

  <div class="flex flex-wrap lg:flex-nowrap gap-7 items-start">
    
    <!-- KOLOM KONTEN UTAMA (68%) -->
    <main class="w-full lg:w-[68%] space-y-10">
      
      <!-- ROW 1: HERO SOROTAN UTAMA (MANUAL / SLIDER) + 3 STACKED ARTICLES -->
      <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-stretch">
        
        <!-- A. HERO CARD (SOROTAN UTAMA DENGAN SLIDER INTERAKTIF) -->
        <div class="md:col-span-7 relative" id="ap-hero-slider">
          <?php if ( ! empty( $hero_slides ) ) : ?>
            <?php foreach ( $hero_slides as $slide_idx => $hero_post ) :
                $h_cats     = get_the_category( $hero_post->ID );
                $h_cat_name = ! empty( $h_cats ) ? $h_cats[0]->name : 'Berita Utama';
                $h_thumb    = get_the_post_thumbnail_url( $hero_post->ID, 'large' );
                if ( ! $h_thumb ) {
                    $h_thumb = 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80';
                }
                $h_views = analisapost_get_post_views( $hero_post->ID );
            ?>
              <a href="<?php echo esc_url( get_permalink( $hero_post->ID ) ); ?>"
                 class="ap-hero-slide <?php echo $slide_idx === 0 ? 'block' : 'hidden'; ?> group relative rounded-2xl overflow-hidden h-[360px] md:h-[400px] shadow-sm bg-slate-900"
                 data-slide="<?php echo (int) $slide_idx; ?>">
                <img src="<?php echo esc_url( $h_thumb ); ?>" alt="<?php echo esc_attr( $hero_post->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-90">
                <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 to-transparent"></div>

                <span class="absolute top-3.5 left-3.5 bg-[#DC2626] text-white text-[10px] font-extrabold px-2.5 py-1 rounded shadow-xs tracking-wider uppercase">
                  SOROTAN UTAMA
                </span>

                <div class="absolute bottom-0 left-0 right-0 p-5 md:p-6 text-white">
                  <span class="inline-block bg-[#DC2626] text-white text-[10px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider mb-2">
                    <?php echo esc_html( $h_cat_name ); ?>
                  </span>
                  <h3 class="news-title text-lg md:text-xl font-extrabold text-white group-hover:text-blue-100 transition leading-tight line-clamp-3">
                    <?php echo esc_html( $hero_post->post_title ); ?>
                  </h3>
                  <div class="flex items-center justify-between text-xs text-slate-300 mt-3 pt-3 border-t border-white/20">
                    <div class="flex items-center gap-2">
                      <span>📅 <?php echo esc_html( get_the_date( 'j M Y', $hero_post->ID ) ); ?></span>
                      <span>|</span>
                      <span>👁 <?php echo esc_html( $h_views ); ?> dibaca</span>
                    </div>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>

            <?php if ( count( $hero_slides ) > 1 ) : ?>
              <div class="absolute bottom-5 right-5 z-20 flex items-center space-x-1.5">
                <?php foreach ( $hero_slides as $dot_idx => $unused ) : ?>
                  <button type="button"
                          class="ap-hero-dot w-2.5 h-2.5 rounded-full transition <?php echo $dot_idx === 0 ? 'bg-[#DC2626] scale-110' : 'bg-white/60 hover:bg-white'; ?>"
                          data-target="<?php echo (int) $dot_idx; ?>"
                          aria-label="Slide <?php echo (int) ( $dot_idx + 1 ); ?>"></button>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          <?php else : ?>
            <div class="relative rounded-2xl overflow-hidden h-[360px] md:h-[400px] shadow-sm bg-slate-900">
              <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80" alt="AnalisaPost" class="w-full h-full object-cover opacity-90">
              <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 to-transparent"></div>
              <span class="absolute top-3.5 left-3.5 bg-[#DC2626] text-white text-[10px] font-extrabold px-2.5 py-1 rounded uppercase">SOROTAN UTAMA</span>
              <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                <h3 class="news-title text-xl font-extrabold leading-tight">Selamat Datang di Portal Berita AnalisaPost</h3>
                <p class="text-xs text-slate-300 mt-2">Tambahkan artikel berita melalui WP-Admin → Pos untuk menampilkannya secara otomatis di sini.</p>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <!-- B. 3 STACKED HORIZONTAL CARDS -->
        <div class="md:col-span-5 flex flex-col justify-between space-y-3.5">
          <?php
          $fallback_stacked = array(
              array( 'title' => 'Pelatihan Akuntansi Dorong UMKM Surabaya Lebih Mandiri', 'cat' => 'EKONOMI', 'time' => '2 jam lalu', 'img' => 'https://images.unsplash.com/photo-1556742049-0a67c5574f73?auto=format&fit=crop&w=300&q=80' ),
              array( 'title' => 'Perlindungan Jurnalis Digital Kembali Disorot, Ini Tanggapan Pakar Hukum', 'cat' => 'HUKUM', 'time' => '4 jam lalu', 'img' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=300&q=80' ),
              array( 'title' => 'PRG Cup 2026 Resmi Dibuka, Jadi Ajang Pembinaan Talenta Muda', 'cat' => 'OLAHRAGA', 'time' => '5 jam lalu', 'img' => 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=300&q=80' ),
          );

          for ( $i = 0; $i < 3; $i++ ) :
              if ( isset( $stacked_posts[ $i ] ) ) {
                  $sp      = $stacked_posts[ $i ];
                  $s_title = $sp->post_title;
                  $s_link  = get_permalink( $sp->ID );
                  $s_cats  = get_the_category( $sp->ID );
                  $s_cat   = ! empty( $s_cats ) ? strtoupper( $s_cats[0]->name ) : $fallback_stacked[ $i ]['cat'];
                  $s_time  = human_time_diff( (int) get_the_time( 'U', $sp->ID ), (int) current_time( 'timestamp' ) ) . ' lalu';
                  $s_img   = get_the_post_thumbnail_url( $sp->ID, 'medium' ) ?: $fallback_stacked[ $i ]['img'];
              } else {
                  $s_title = $fallback_stacked[ $i ]['title'];
                  $s_link  = home_url( '/' );
                  $s_cat   = $fallback_stacked[ $i ]['cat'];
                  $s_time  = $fallback_stacked[ $i ]['time'];
                  $s_img   = $fallback_stacked[ $i ]['img'];
              }
          ?>
            <article class="flex gap-3.5 p-3 rounded-xl border border-slate-100 hover:border-slate-200 hover:bg-slate-50 transition group flex-1 items-center">
              <div class="w-28 sm:w-32 h-20 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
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

      <!-- MOBILE 8-GRID QUICK CATEGORY BUTTONS -->
      <div class="md:hidden pt-1">
        <div class="grid grid-cols-4 gap-2.5">
          <?php
          $mobile_quick = array(
              array( 'icon' => '🏛️', 'label' => 'Nasional',   'url' => analisapost_get_cat_link_by_slug( 'nasional' ) ),
              array( 'icon' => '👥', 'label' => 'Politik',    'url' => analisapost_get_cat_link_by_slug( 'politik' ) ),
              array( 'icon' => '⚖️', 'label' => 'Hukum',      'url' => analisapost_get_cat_link_by_slug( 'hukum-kriminal', array( 'hukum-dan-kriminal' ) ) ),
              array( 'icon' => '📊', 'label' => 'Ekonomi',    'url' => analisapost_get_cat_link_by_slug( 'ekonomi-bisnis', array( 'ekonomi' ) ) ),
              array( 'icon' => '🌴', 'label' => 'Pariwisata', 'url' => analisapost_get_cat_link_by_slug( 'pariwisata' ) ),
              array( 'icon' => '🎭', 'label' => 'Budaya',     'url' => analisapost_get_cat_link_by_slug( 'seni-budaya', array( 'seni-dan-budaya' ) ) ),
              array( 'icon' => '📷', 'label' => 'Galeri',     'url' => get_post_type_archive_link( 'galeri_foto' ) ?: home_url( '/galeri-foto/' ) ),
              array( 'icon' => '📍', 'label' => 'Regional',   'url' => analisapost_get_regional_link( 'jawa-timur' ) ),
          );
          foreach ( $mobile_quick as $mq ) : ?>
            <a href="<?php echo esc_url( $mq['url'] ); ?>" class="bg-white border border-slate-200 hover:border-[#0B4D9C] p-2.5 rounded-xl flex flex-col items-center justify-center text-center shadow-2xs group transition">
              <span class="text-[#0B4D9C] text-lg mb-1"><?php echo $mq['icon']; ?></span>
              <span class="text-[11px] font-bold text-slate-800 group-hover:text-[#0B4D9C]"><?php echo esc_html( $mq['label'] ); ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- DAFTAR LIPUTAN TERBARU (3 KOLOM) -->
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
              array( 'title' => 'Tenun Cagcag, Karya Tradisi Bali yang Tembus Pasar Modern', 'cat' => 'SENI & BUDAYA', 'date' => '21 Nov 2026', 'views' => '987', 'img' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=400&q=80' ),
              array( 'title' => 'Surabaya Siapkan Deretan Event Akhir Tahun, Dorong Kunjungan Wisata', 'cat' => 'PENDIDIKAN', 'date' => '22 Nov 2026', 'views' => '1.221', 'img' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=400&q=80' ),
              array( 'title' => 'Nasi Jinggo, Kuliner Khas Bali yang Tetap Digemari Lintas Generasi', 'cat' => 'KULINER', 'date' => '21 Nov 2026', 'views' => '1.105', 'img' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=400&q=80' ),
          );

          for ( $i = 0; $i < 3; $i++ ) :
              if ( isset( $liputan_posts[ $i ] ) ) {
                  $lp      = $liputan_posts[ $i ];
                  $l_title = $lp->post_title;
                  $l_link  = get_permalink( $lp->ID );
                  $l_cats  = get_the_category( $lp->ID );
                  $l_cat   = ! empty( $l_cats ) ? strtoupper( $l_cats[0]->name ) : $fallback_liputan[ $i ]['cat'];
                  $l_date  = get_the_date( 'j M Y', $lp->ID );
                  $l_views = analisapost_get_post_views( $lp->ID );
                  $l_img   = get_the_post_thumbnail_url( $lp->ID, 'editorial-grid' ) ?: $fallback_liputan[ $i ]['img'];
              } else {
                  $l_title = $fallback_liputan[ $i ]['title'];
                  $l_link  = home_url( '/' );
                  $l_cat   = $fallback_liputan[ $i ]['cat'];
                  $l_date  = $fallback_liputan[ $i ]['date'];
                  $l_views = $fallback_liputan[ $i ]['views'];
                  $l_img   = $fallback_liputan[ $i ]['img'];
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

      <!-- ===================================================================== -->
      <!-- 3. FOKUS REGIONAL (/regional/<daerah>) -->
      <!-- ===================================================================== -->
      <div>
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
          <div class="relative inline-flex items-center">
            <span class="w-2.5 h-8 bg-[#DC2626] -skew-x-12 inline-block mr-1 rounded-xs"></span>
            <div class="bg-[#0B4D9C] text-white font-extrabold text-xs md:text-sm uppercase tracking-wider px-5 py-1.5 -skew-x-12 shadow-sm rounded-xs">
              <span class="skew-x-12 inline-block">FOKUS REGIONAL</span>
            </div>
          </div>
          <div class="flex flex-wrap gap-1.5 text-[11px] font-bold">
            <?php
            $more_regions = array(
                'jakarta'    => 'Jakarta',
                'jawa-barat' => 'Jawa Barat',
                'sulawesi'   => 'Sulawesi',
                'sumatera'   => 'Sumatera',
            );
            foreach ( $more_regions as $mr_slug => $mr_name ) : ?>
              <a href="<?php echo esc_url( analisapost_get_regional_link( $mr_slug ) ); ?>" class="px-2.5 py-1 rounded-full bg-slate-100 hover:bg-[#0B4D9C] text-slate-700 hover:text-white transition">
                <?php echo esc_html( $mr_name ); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
          <?php
          $featured_regions = array(
              array( 'slug' => 'surabaya',   'label' => 'Surabaya',   'img' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=350&q=80' ),
              array( 'slug' => 'bali',       'label' => 'Bali',       'img' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=350&q=80' ),
              array( 'slug' => 'malang',     'label' => 'Malang',     'img' => 'https://images.unsplash.com/photo-1584810359583-96fc3448beaa?auto=format&fit=crop&w=350&q=80' ),
              array( 'slug' => 'jawa-timur', 'label' => 'Jawa Timur', 'img' => 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=350&q=80' ),
          );
          foreach ( $featured_regions as $reg ) : ?>
            <a href="<?php echo esc_url( analisapost_get_regional_link( $reg['slug'] ) ); ?>" class="group block relative rounded-xl overflow-hidden h-36 bg-slate-900 shadow-2xs">
              <img src="<?php echo esc_url( $reg['img'] ); ?>" alt="Kabar Regional <?php echo esc_attr( $reg['label'] ); ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500 opacity-85">
              <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
              <span class="absolute bottom-2.5 left-2.5 bg-[#DC2626] text-white text-xs font-bold px-3 py-1 rounded shadow-xs">
                <?php echo esc_html( $reg['label'] ); ?>
              </span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- ===================================================================== -->
      <!-- 4. EKONOMI & UMKM -->
      <!-- ===================================================================== -->
      <?php
      $ekonomi_posts = $ap_get_posts_by_cats( array( 'ekonomi-bisnis', 'ekonomi', 'umkm' ), 3 );
      ?>
      <div>
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-200">
          <div class="flex items-center gap-2">
            <span class="w-2 h-5 bg-[#0B4D9C] rounded-xs inline-block"></span>
            <h3 class="font-extrabold text-sm md:text-base text-slate-900 uppercase tracking-wider">EKONOMI &amp; UMKM</h3>
          </div>
          <div class="flex items-center gap-3 text-xs font-bold">
            <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'ekonomi-bisnis', array( 'ekonomi' ) ) ); ?>" class="text-[#0B4D9C] hover:underline">Ekonomi &amp; Bisnis</a>
            <span class="text-slate-300">|</span>
            <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'umkm' ) ); ?>" class="text-[#DC2626] hover:underline">UMKM →</a>
          </div>
        </div>

        <?php if ( ! empty( $ekonomi_posts ) ) : ?>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <?php foreach ( $ekonomi_posts as $ep ) :
                $e_img = get_the_post_thumbnail_url( $ep->ID, 'editorial-grid' ) ?: 'https://images.unsplash.com/photo-1556742049-0a67c5574f73?auto=format&fit=crop&w=400&q=80';
            ?>
              <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition group">
                <a href="<?php echo esc_url( get_permalink( $ep->ID ) ); ?>" class="block h-36 overflow-hidden bg-slate-100">
                  <img src="<?php echo esc_url( $e_img ); ?>" alt="<?php echo esc_attr( $ep->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </a>
                <div class="p-3.5">
                  <a href="<?php echo esc_url( get_permalink( $ep->ID ) ); ?>">
                    <h4 class="news-title font-bold text-sm text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2"><?php echo esc_html( $ep->post_title ); ?></h4>
                  </a>
                  <span class="text-[11px] text-slate-400 mt-2 block">📅 <?php echo esc_html( get_the_date( 'j M Y', $ep->ID ) ); ?></span>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php else : ?>
          <div class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-xs text-slate-500 flex items-center justify-between">
            <span>Belum ada berita di kanal Ekonomi &amp; UMKM. Terbitkan artikel dengan kategori <strong>Ekonomi &amp; Bisnis</strong> atau <strong>UMKM</strong>.</span>
            <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'ekonomi-bisnis', array( 'ekonomi' ) ) ); ?>" class="text-[#0B4D9C] font-bold shrink-0 ml-3">Lihat Kanal →</a>
          </div>
        <?php endif; ?>
      </div>

      <!-- ===================================================================== -->
      <!-- 5. POLITIK & 6. HUKUM DAN KRIMINAL (2 KOLOM SEJAJAR) -->
      <!-- ===================================================================== -->
      <?php
      $politik_posts = $ap_get_posts_by_cats( array( 'politik' ), 3 );
      $hukum_posts   = $ap_get_posts_by_cats( array( 'hukum-kriminal', 'hukum-dan-kriminal', 'hukum' ), 3 );
      ?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- 5. POLITIK -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
          <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
            <h3 class="font-extrabold text-sm text-slate-900 uppercase tracking-wider flex items-center gap-2">
              <span class="w-1.5 h-4 bg-[#DC2626] rounded-xs"></span> POLITIK
            </h3>
            <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'politik' ) ); ?>" class="text-[11px] font-bold text-[#0B4D9C] hover:underline">Lihat Semua →</a>
          </div>
          <div class="space-y-3">
            <?php if ( ! empty( $politik_posts ) ) : foreach ( $politik_posts as $idx => $pp ) :
                $p_img = get_the_post_thumbnail_url( $pp->ID, 'editorial-list' ) ?: 'https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=300&q=80';
            ?>
              <article class="flex gap-3 group <?php echo $idx > 0 ? 'pt-3 border-t border-slate-100' : ''; ?>">
                <a href="<?php echo esc_url( get_permalink( $pp->ID ) ); ?>" class="w-24 h-16 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                  <img src="<?php echo esc_url( $p_img ); ?>" alt="<?php echo esc_attr( $pp->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition">
                </a>
                <div class="flex-1">
                  <a href="<?php echo esc_url( get_permalink( $pp->ID ) ); ?>">
                    <h4 class="news-title text-xs font-bold text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2"><?php echo esc_html( $pp->post_title ); ?></h4>
                  </a>
                  <span class="text-[10px] text-slate-400 mt-1 block"><?php echo esc_html( get_the_date( 'j M Y', $pp->ID ) ); ?></span>
                </div>
              </article>
            <?php endforeach; else : ?>
              <p class="text-xs text-slate-400 py-3">Belum ada berita di kanal Politik.</p>
            <?php endif; ?>
          </div>
        </div>

        <!-- 6. HUKUM & KRIMINAL -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
          <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
            <h3 class="font-extrabold text-sm text-slate-900 uppercase tracking-wider flex items-center gap-2">
              <span class="w-1.5 h-4 bg-[#0B4D9C] rounded-xs"></span> HUKUM &amp; KRIMINAL
            </h3>
            <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'hukum-kriminal', array( 'hukum-dan-kriminal', 'hukum' ) ) ); ?>" class="text-[11px] font-bold text-[#0B4D9C] hover:underline">Lihat Semua →</a>
          </div>
          <div class="space-y-3">
            <?php if ( ! empty( $hukum_posts ) ) : foreach ( $hukum_posts as $idx => $hp ) :
                $h_img = get_the_post_thumbnail_url( $hp->ID, 'editorial-list' ) ?: 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=300&q=80';
            ?>
              <article class="flex gap-3 group <?php echo $idx > 0 ? 'pt-3 border-t border-slate-100' : ''; ?>">
                <a href="<?php echo esc_url( get_permalink( $hp->ID ) ); ?>" class="w-24 h-16 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                  <img src="<?php echo esc_url( $h_img ); ?>" alt="<?php echo esc_attr( $hp->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition">
                </a>
                <div class="flex-1">
                  <a href="<?php echo esc_url( get_permalink( $hp->ID ) ); ?>">
                    <h4 class="news-title text-xs font-bold text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2"><?php echo esc_html( $hp->post_title ); ?></h4>
                  </a>
                  <span class="text-[10px] text-slate-400 mt-1 block"><?php echo esc_html( get_the_date( 'j M Y', $hp->ID ) ); ?></span>
                </div>
              </article>
            <?php endforeach; else : ?>
              <p class="text-xs text-slate-400 py-3">Belum ada berita di kanal Hukum &amp; Kriminal.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- ===================================================================== -->
      <!-- 7. PARIWISATA -->
      <!-- ===================================================================== -->
      <?php $pariwisata_posts = $ap_get_posts_by_cats( array( 'pariwisata' ), 3 ); ?>
      <div>
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-200">
          <div class="flex items-center gap-2">
            <span class="w-2 h-5 bg-[#DC2626] rounded-xs inline-block"></span>
            <h3 class="font-extrabold text-sm md:text-base text-slate-900 uppercase tracking-wider">PARIWISATA</h3>
          </div>
          <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'pariwisata' ) ); ?>" class="text-xs font-bold text-[#0B4D9C] hover:underline">Jelajahi Pariwisata →</a>
        </div>
        <?php if ( ! empty( $pariwisata_posts ) ) : ?>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <?php foreach ( $pariwisata_posts as $wp_p ) :
                $w_img = get_the_post_thumbnail_url( $wp_p->ID, 'editorial-grid' ) ?: 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=400&q=80';
            ?>
              <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition group">
                <a href="<?php echo esc_url( get_permalink( $wp_p->ID ) ); ?>" class="block h-40 overflow-hidden bg-slate-100 relative">
                  <img src="<?php echo esc_url( $w_img ); ?>" alt="<?php echo esc_attr( $wp_p->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                  <span class="absolute bottom-2 left-2 bg-[#DC2626] text-white text-[9px] font-extrabold px-2 py-0.5 rounded uppercase">Pariwisata</span>
                </a>
                <div class="p-3.5">
                  <a href="<?php echo esc_url( get_permalink( $wp_p->ID ) ); ?>">
                    <h4 class="news-title font-bold text-sm text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2"><?php echo esc_html( $wp_p->post_title ); ?></h4>
                  </a>
                  <span class="text-[11px] text-slate-400 mt-2 block">📅 <?php echo esc_html( get_the_date( 'j M Y', $wp_p->ID ) ); ?></span>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php else : ?>
          <div class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-xs text-slate-500">Belum ada berita di kanal Pariwisata.</div>
        <?php endif; ?>
      </div>

      <!-- ===================================================================== -->
      <!-- 8. PENDIDIKAN & 9. SENI & BUDAYA (2 KOLOM SEJAJAR) -->
      <!-- ===================================================================== -->
      <?php
      $pendidikan_posts = $ap_get_posts_by_cats( array( 'pendidikan' ), 3 );
      $budaya_posts     = $ap_get_posts_by_cats( array( 'seni-budaya', 'seni-dan-budaya' ), 3 );
      ?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- 8. PENDIDIKAN -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
          <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
            <h3 class="font-extrabold text-sm text-slate-900 uppercase tracking-wider flex items-center gap-2">
              <span class="w-1.5 h-4 bg-[#0B4D9C] rounded-xs"></span> PENDIDIKAN
            </h3>
            <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'pendidikan' ) ); ?>" class="text-[11px] font-bold text-[#0B4D9C] hover:underline">Lihat Semua →</a>
          </div>
          <div class="space-y-3">
            <?php if ( ! empty( $pendidikan_posts ) ) : foreach ( $pendidikan_posts as $idx => $edp ) :
                $ed_img = get_the_post_thumbnail_url( $edp->ID, 'editorial-list' ) ?: 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=300&q=80';
            ?>
              <article class="flex gap-3 group <?php echo $idx > 0 ? 'pt-3 border-t border-slate-100' : ''; ?>">
                <a href="<?php echo esc_url( get_permalink( $edp->ID ) ); ?>" class="w-24 h-16 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                  <img src="<?php echo esc_url( $ed_img ); ?>" alt="<?php echo esc_attr( $edp->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition">
                </a>
                <div class="flex-1">
                  <a href="<?php echo esc_url( get_permalink( $edp->ID ) ); ?>">
                    <h4 class="news-title text-xs font-bold text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2"><?php echo esc_html( $edp->post_title ); ?></h4>
                  </a>
                  <span class="text-[10px] text-slate-400 mt-1 block"><?php echo esc_html( get_the_date( 'j M Y', $edp->ID ) ); ?></span>
                </div>
              </article>
            <?php endforeach; else : ?>
              <p class="text-xs text-slate-400 py-3">Belum ada berita di kanal Pendidikan.</p>
            <?php endif; ?>
          </div>
        </div>

        <!-- 9. SENI & BUDAYA -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
          <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
            <h3 class="font-extrabold text-sm text-slate-900 uppercase tracking-wider flex items-center gap-2">
              <span class="w-1.5 h-4 bg-[#DC2626] rounded-xs"></span> SENI &amp; BUDAYA
            </h3>
            <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'seni-budaya', array( 'seni-dan-budaya' ) ) ); ?>" class="text-[11px] font-bold text-[#0B4D9C] hover:underline">Lihat Semua →</a>
          </div>
          <div class="space-y-3">
            <?php if ( ! empty( $budaya_posts ) ) : foreach ( $budaya_posts as $idx => $bp ) :
                $b_img = get_the_post_thumbnail_url( $bp->ID, 'editorial-list' ) ?: 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=300&q=80';
            ?>
              <article class="flex gap-3 group <?php echo $idx > 0 ? 'pt-3 border-t border-slate-100' : ''; ?>">
                <a href="<?php echo esc_url( get_permalink( $bp->ID ) ); ?>" class="w-24 h-16 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                  <img src="<?php echo esc_url( $b_img ); ?>" alt="<?php echo esc_attr( $bp->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition">
                </a>
                <div class="flex-1">
                  <a href="<?php echo esc_url( get_permalink( $bp->ID ) ); ?>">
                    <h4 class="news-title text-xs font-bold text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2"><?php echo esc_html( $bp->post_title ); ?></h4>
                  </a>
                  <span class="text-[10px] text-slate-400 mt-1 block"><?php echo esc_html( get_the_date( 'j M Y', $bp->ID ) ); ?></span>
                </div>
              </article>
            <?php endforeach; else : ?>
              <p class="text-xs text-slate-400 py-3">Belum ada berita di kanal Seni &amp; Budaya.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- ===================================================================== -->
      <!-- 10. LIFESTYLE & KULINER -->
      <!-- ===================================================================== -->
      <?php $lifestyle_posts = $ap_get_posts_by_cats( array( 'lifestyle', 'kuliner', 'gaya-hidup' ), 3 ); ?>
      <div>
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-200">
          <div class="flex items-center gap-2">
            <span class="w-2 h-5 bg-[#DC2626] rounded-xs inline-block"></span>
            <h3 class="font-extrabold text-sm md:text-base text-slate-900 uppercase tracking-wider">LIFESTYLE &amp; KULINER</h3>
          </div>
          <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'lifestyle' ) ); ?>" class="text-xs font-bold text-[#0B4D9C] hover:underline">Lihat Semua →</a>
        </div>
        <?php if ( ! empty( $lifestyle_posts ) ) : ?>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <?php foreach ( $lifestyle_posts as $lsp ) :
                $ls_img = get_the_post_thumbnail_url( $lsp->ID, 'editorial-grid' ) ?: 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=400&q=80';
            ?>
              <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition group">
                <a href="<?php echo esc_url( get_permalink( $lsp->ID ) ); ?>" class="block h-36 overflow-hidden bg-slate-100">
                  <img src="<?php echo esc_url( $ls_img ); ?>" alt="<?php echo esc_attr( $lsp->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </a>
                <div class="p-3.5">
                  <a href="<?php echo esc_url( get_permalink( $lsp->ID ) ); ?>">
                    <h4 class="news-title font-bold text-sm text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2"><?php echo esc_html( $lsp->post_title ); ?></h4>
                  </a>
                  <span class="text-[11px] text-slate-400 mt-2 block">📅 <?php echo esc_html( get_the_date( 'j M Y', $lsp->ID ) ); ?></span>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php else : ?>
          <div class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-200 text-xs text-slate-500">Belum ada berita di kanal Lifestyle &amp; Kuliner.</div>
        <?php endif; ?>
      </div>

      <!-- ===================================================================== -->
      <!-- 11. OLAHRAGA & 12. TEKNOLOGI DAN OTOMOTIF (2 KOLOM SEJAJAR) -->
      <!-- ===================================================================== -->
      <?php
      $olahraga_posts = $ap_get_posts_by_cats( array( 'olahraga' ), 3 );
      $tekno_posts    = $ap_get_posts_by_cats( array( 'teknologi-otomotif', 'teknologi' ), 3 );
      ?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- 11. OLAHRAGA -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
          <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
            <h3 class="font-extrabold text-sm text-slate-900 uppercase tracking-wider flex items-center gap-2">
              <span class="w-1.5 h-4 bg-[#DC2626] rounded-xs"></span> OLAHRAGA
            </h3>
            <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'olahraga' ) ); ?>" class="text-[11px] font-bold text-[#0B4D9C] hover:underline">Lihat Semua →</a>
          </div>
          <div class="space-y-3">
            <?php if ( ! empty( $olahraga_posts ) ) : foreach ( $olahraga_posts as $idx => $op ) :
                $o_img = get_the_post_thumbnail_url( $op->ID, 'editorial-list' ) ?: 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?auto=format&fit=crop&w=300&q=80';
            ?>
              <article class="flex gap-3 group <?php echo $idx > 0 ? 'pt-3 border-t border-slate-100' : ''; ?>">
                <a href="<?php echo esc_url( get_permalink( $op->ID ) ); ?>" class="w-24 h-16 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                  <img src="<?php echo esc_url( $o_img ); ?>" alt="<?php echo esc_attr( $op->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition">
                </a>
                <div class="flex-1">
                  <a href="<?php echo esc_url( get_permalink( $op->ID ) ); ?>">
                    <h4 class="news-title text-xs font-bold text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2"><?php echo esc_html( $op->post_title ); ?></h4>
                  </a>
                  <span class="text-[10px] text-slate-400 mt-1 block"><?php echo esc_html( get_the_date( 'j M Y', $op->ID ) ); ?></span>
                </div>
              </article>
            <?php endforeach; else : ?>
              <p class="text-xs text-slate-400 py-3">Belum ada berita di kanal Olahraga.</p>
            <?php endif; ?>
          </div>
        </div>

        <!-- 12. TEKNOLOGI & OTOMOTIF -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs">
          <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
            <h3 class="font-extrabold text-sm text-slate-900 uppercase tracking-wider flex items-center gap-2">
              <span class="w-1.5 h-4 bg-[#0B4D9C] rounded-xs"></span> TEKNOLOGI &amp; OTOMOTIF
            </h3>
            <a href="<?php echo esc_url( analisapost_get_cat_link_by_slug( 'teknologi-otomotif', array( 'teknologi' ) ) ); ?>" class="text-[11px] font-bold text-[#0B4D9C] hover:underline">Lihat Semua →</a>
          </div>
          <div class="space-y-3">
            <?php if ( ! empty( $tekno_posts ) ) : foreach ( $tekno_posts as $idx => $tp ) :
                $t_img = get_the_post_thumbnail_url( $tp->ID, 'editorial-list' ) ?: 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=300&q=80';
            ?>
              <article class="flex gap-3 group <?php echo $idx > 0 ? 'pt-3 border-t border-slate-100' : ''; ?>">
                <a href="<?php echo esc_url( get_permalink( $tp->ID ) ); ?>" class="w-24 h-16 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                  <img src="<?php echo esc_url( $t_img ); ?>" alt="<?php echo esc_attr( $tp->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition">
                </a>
                <div class="flex-1">
                  <a href="<?php echo esc_url( get_permalink( $tp->ID ) ); ?>">
                    <h4 class="news-title text-xs font-bold text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2"><?php echo esc_html( $tp->post_title ); ?></h4>
                  </a>
                  <span class="text-[10px] text-slate-400 mt-1 block"><?php echo esc_html( get_the_date( 'j M Y', $tp->ID ) ); ?></span>
                </div>
              </article>
            <?php endforeach; else : ?>
              <p class="text-xs text-slate-400 py-3">Belum ada berita di kanal Teknologi &amp; Otomotif.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- ===================================================================== -->
      <!-- GALERI FOTO ANALISAPOST (PREVIEW BERWATERMARK & LISENSI) -->
      <!-- ===================================================================== -->
      <?php
      $galeri_url   = get_post_type_archive_link( 'galeri_foto' ) ?: home_url( '/galeri-foto/' );
      $galeri_posts = get_posts( array(
          'post_type'      => 'galeri_foto',
          'post_status'    => 'publish',
          'posts_per_page' => 4,
      ) );
      $sample_photos = array(
          array( 'title' => 'Pesona Matahari Terbit Gunung Bromo Jawa Timur', 'cat' => 'Pariwisata', 'price' => 50000, 'img' => 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=400&q=80' ),
          array( 'title' => 'Tari Tradisional Bali dalam Festival Budaya Nusantara', 'cat' => 'Seni & Budaya', 'price' => 75000, 'img' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=400&q=80' ),
          array( 'title' => 'Sentra Produk Kerajinan UMKM Lokal Surabaya', 'cat' => 'UMKM & Ekonomi', 'price' => 50000, 'img' => 'https://images.unsplash.com/photo-1556742049-0a67c5574f73?auto=format&fit=crop&w=400&q=80' ),
          array( 'title' => 'Arsitektur Ikonik Kawasan Kota Lama Surabaya', 'cat' => 'Properti & Arsitektur', 'price' => 60000, 'img' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=400&q=80' ),
      );
      ?>
      <div class="bg-[#0F172A] text-white rounded-2xl p-5 md:p-6 shadow-md">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-800">
          <div>
            <div class="flex items-center gap-2">
              <span class="w-2 h-5 bg-[#DC2626] rounded-xs inline-block"></span>
              <h3 class="font-extrabold text-sm md:text-base uppercase tracking-wider">GALERI FOTO ANALISAPOST</h3>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Karya foto jurnalistik &amp; dokumenter berlisensi resmi (Pribadi, Media, Komersial)</p>
          </div>
          <a href="<?php echo esc_url( $galeri_url ); ?>" class="bg-[#0B4D9C] hover:bg-[#DC2626] text-white text-xs font-bold px-3.5 py-2 rounded-lg transition">
            Buka Galeri Foto →
          </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
          <?php if ( ! empty( $galeri_posts ) ) : foreach ( $galeri_posts as $gp ) :
              $gp_img   = get_the_post_thumbnail_url( $gp->ID, 'editorial-grid' ) ?: $sample_photos[0]['img'];
              $gp_price = (int) get_post_meta( $gp->ID, '_foto_harga_pribadi', true ) ?: 50000;
              $gp_terms = get_the_terms( $gp->ID, 'kategori_foto' );
              $gp_cat   = ( ! empty( $gp_terms ) && ! is_wp_error( $gp_terms ) ) ? $gp_terms[0]->name : 'Press Photo';
          ?>
            <a href="<?php echo esc_url( get_permalink( $gp->ID ) ); ?>" class="group block bg-slate-900 rounded-xl overflow-hidden border border-slate-800 hover:border-[#0B4D9C] transition">
              <div class="ap-watermark-wrap h-28 overflow-hidden bg-slate-800" oncontextmenu="return false;">
                <img src="<?php echo esc_url( $gp_img ); ?>" alt="<?php echo esc_attr( $gp->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="ap-watermark-overlay"></div>
                <span class="absolute top-1.5 left-1.5 z-20 bg-black/75 text-white text-[9px] font-bold px-1.5 py-0.5 rounded"><?php echo esc_html( $gp_cat ); ?></span>
              </div>
              <div class="p-2.5">
                <h4 class="text-[11px] font-bold text-white group-hover:text-sky-300 line-clamp-2 leading-snug"><?php echo esc_html( $gp->post_title ); ?></h4>
                <span class="text-[10px] font-extrabold text-amber-400 mt-1.5 block">Mulai <?php echo esc_html( analisapost_format_rupiah( $gp_price ) ); ?></span>
              </div>
            </a>
          <?php endforeach; else : foreach ( $sample_photos as $sp_item ) : ?>
            <a href="<?php echo esc_url( $galeri_url ); ?>" class="group block bg-slate-900 rounded-xl overflow-hidden border border-slate-800 hover:border-[#0B4D9C] transition">
              <div class="ap-watermark-wrap h-28 overflow-hidden bg-slate-800" oncontextmenu="return false;">
                <img src="<?php echo esc_url( $sp_item['img'] ); ?>" alt="<?php echo esc_attr( $sp_item['title'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="ap-watermark-overlay"></div>
                <span class="absolute top-1.5 left-1.5 z-20 bg-black/75 text-white text-[9px] font-bold px-1.5 py-0.5 rounded"><?php echo esc_html( $sp_item['cat'] ); ?></span>
              </div>
              <div class="p-2.5">
                <h4 class="text-[11px] font-bold text-white group-hover:text-sky-300 line-clamp-2 leading-snug"><?php echo esc_html( $sp_item['title'] ); ?></h4>
                <span class="text-[10px] font-extrabold text-amber-400 mt-1.5 block">Mulai <?php echo esc_html( analisapost_format_rupiah( (int) $sp_item['price'] ) ); ?></span>
              </div>
            </a>
          <?php endforeach; endif; ?>
        </div>
      </div>

    </main>

    <!-- SIDEBAR KANAN (32% - BERITA TERPOPULER, VIDEO ANALISAPOST, GOOGLE ADS, IKLAN BARIS) -->
    <?php get_sidebar(); ?>

  </div>

</div>

<script>
// Interaktif Hero Slider (Sorotan Utama)
document.addEventListener('DOMContentLoaded', function() {
  const slides = document.querySelectorAll('.ap-hero-slide');
  const dots = document.querySelectorAll('.ap-hero-dot');
  if (slides.length <= 1) return;

  let current = 0;
  function showSlide(idx) {
    slides.forEach((s, i) => {
      s.classList.toggle('hidden', i !== idx);
      s.classList.toggle('block', i === idx);
    });
    dots.forEach((d, i) => {
      d.classList.toggle('bg-[#DC2626]', i === idx);
      d.classList.toggle('scale-110', i === idx);
      d.classList.toggle('bg-white/60', i !== idx);
    });
    current = idx;
  }

  dots.forEach((dot) => {
    dot.addEventListener('click', function(e) {
      e.preventDefault();
      showSlide(parseInt(this.dataset.target, 10));
    });
  });

  setInterval(() => {
    showSlide((current + 1) % slides.length);
  }, 6000);
});
</script>

<?php get_footer(); ?>
