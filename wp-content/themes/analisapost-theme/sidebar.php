<?php
/**
 * Sidebar AnalisaPost
 * Mencakup: Berita Terpopuler (Otomatis), Video AnalisaPost, Kabar Regional, Google Ads 300x250, & Iklan Baris.
 */
$ap_wa = analisapost_get_option( 'whatsapp', '6281234567890' );
?>
<aside class="w-full lg:w-[32%] space-y-6 mt-8 lg:mt-0">
  
  <!-- WIDGET 1: BERITA TERPOPULER (OTOMATIS BERDASARKAN PEMBACA) -->
  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
      <h4 class="font-extrabold text-sm text-slate-900 uppercase tracking-wider flex items-center gap-2">
        <span class="text-[#DC2626] text-base">🔥</span> TERPOPULER
      </h4>
      <span class="text-[11px] text-slate-400 font-medium">Terbanyak Dibaca</span>
    </div>

    <div class="space-y-3.5">
      <?php
      $popular_query = new WP_Query( array(
          'post_type'      => 'post',
          'post_status'    => 'publish',
          'posts_per_page' => 5,
          'meta_key'       => 'analisapost_views',
          'orderby'        => 'meta_value_num',
          'order'          => 'DESC',
      ) );
      $rank = 1;

      if ( $popular_query->have_posts() && $popular_query->found_posts >= 3 ) :
          while ( $popular_query->have_posts() ) : $popular_query->the_post();
      ?>
          <div class="flex items-start gap-3 group cursor-pointer <?php echo ( $rank > 1 ) ? 'pt-3 border-t border-slate-100' : ''; ?>">
            <span class="w-6 h-6 rounded bg-[#DC2626] text-white font-extrabold text-xs flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
              <?php echo (int) $rank; ?>
            </span>
            <div class="flex-1">
              <a href="<?php the_permalink(); ?>">
                <h5 class="news-title text-xs font-bold text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug">
                  <?php the_title(); ?>
                </h5>
              </a>
              <span class="text-[10px] text-slate-400 mt-1 block">👁 <?php echo esc_html( analisapost_get_post_views( (int) get_the_ID() ) ); ?> pembaca</span>
            </div>
          </div>
      <?php
              $rank++;
          endwhile;
          wp_reset_postdata();
      else :
          $recent_posts = get_posts( array( 'numberposts' => 5, 'post_status' => 'publish' ) );
          $fallback_titles = array(
              'Salib Merah Kembali Muncul, Ribuan Mahasiswa Surabaya Sampaikan Empat Tuntutan',
              'Usai Ungkap Kasus Narkoba Anggota DPRD, 7 Polisi Polrestabes Surabaya Dimutasi',
              'Srikandi Bergerak Bagikan Pembalut kepada Polwan dan Suarakan Lima Tuntutan',
              'Toko Wong, Ruang Nostalgia Kota Lama',
              'Ini Strategi Pelaku Wisata Hadapi Lonjakan Wisatawan Akhir Tahun',
          );
          for ( $i = 0; $i < 5; $i++ ) :
              $item_rank  = $i + 1;
              $item_title = isset( $recent_posts[ $i ] ) ? $recent_posts[ $i ]->post_title : $fallback_titles[ $i ];
              $item_link  = isset( $recent_posts[ $i ] ) ? get_permalink( $recent_posts[ $i ]->ID ) : home_url( '/' );
              $item_views = isset( $recent_posts[ $i ] ) ? analisapost_get_post_views( (int) $recent_posts[ $i ]->ID ) : number_format_i18n( 2850 - ( $i * 340 ) );
      ?>
          <div class="flex items-start gap-3 group cursor-pointer <?php echo ( $item_rank > 1 ) ? 'pt-3 border-t border-slate-100' : ''; ?>">
            <span class="w-6 h-6 rounded bg-[#DC2626] text-white font-extrabold text-xs flex items-center justify-center flex-shrink-0 mt-0.5 shadow-xs">
              <?php echo (int) $item_rank; ?>
            </span>
            <div class="flex-1">
              <a href="<?php echo esc_url( $item_link ); ?>">
                <h5 class="news-title text-xs font-bold text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug">
                  <?php echo esc_html( $item_title ); ?>
                </h5>
              </a>
              <span class="text-[10px] text-slate-400 mt-1 block">👁 <?php echo esc_html( $item_views ); ?> pembaca</span>
            </div>
          </div>
      <?php endfor; endif; ?>
    </div>
  </div>

  <!-- WIDGET 2: VIDEO ANALISAPOST -->
  <?php
  $video_cat_link = analisapost_get_cat_link_by_slug( 'video' );
  $video_posts = get_posts( array(
      'post_type'      => 'post',
      'post_status'    => 'publish',
      'posts_per_page' => 2,
      'category_name'  => 'video',
  ) );
  ?>
  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
      <div class="flex items-center gap-2.5">
        <span class="w-1.5 h-4 bg-[#DC2626] -skew-x-12 inline-block"></span>
        <h4 class="font-extrabold text-sm text-slate-900 uppercase tracking-wider">VIDEO ANALISAPOST</h4>
      </div>
      <a href="<?php echo esc_url( $video_cat_link ); ?>" class="text-[11px] font-bold text-[#0B4D9C] hover:underline">Semua →</a>
    </div>

    <?php if ( ! empty( $video_posts ) ) :
        $vp_main = $video_posts[0];
        $vp_img  = get_the_post_thumbnail_url( $vp_main->ID, 'editorial-grid' ) ?: 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80';
        $vp_dur  = (string) get_post_meta( $vp_main->ID, '_analisapost_video_duration', true ) ?: '04:56';
    ?>
      <a href="<?php echo esc_url( get_permalink( $vp_main->ID ) ); ?>" class="block group relative rounded-xl overflow-hidden shadow-xs border border-slate-200">
        <div class="relative h-44 w-full bg-slate-900 overflow-hidden">
          <img src="<?php echo esc_url( $vp_img ); ?>" alt="<?php echo esc_attr( $vp_main->post_title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-90">
          <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
          <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-12 h-12 rounded-full bg-white/90 group-hover:bg-[#DC2626] text-slate-900 group-hover:text-white flex items-center justify-center shadow-lg transition transform group-hover:scale-110">
              <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            </div>
          </div>
          <span class="absolute bottom-2.5 right-2.5 bg-black/80 text-white text-[10px] font-bold px-2 py-0.5 rounded"><?php echo esc_html( $vp_dur ); ?></span>
        </div>
        <div class="p-3 bg-white">
          <h5 class="text-xs font-bold text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2"><?php echo esc_html( $vp_main->post_title ); ?></h5>
          <div class="flex items-center gap-2 text-[10px] text-slate-400 mt-1.5">
            <span>AnalisaPost TV</span>
            <span>•</span>
            <span><?php echo esc_html( get_the_date( 'j M Y', $vp_main->ID ) ); ?></span>
          </div>
        </div>
      </a>
    <?php else : ?>
      <a href="<?php echo esc_url( $video_cat_link ); ?>" class="block group relative rounded-xl overflow-hidden shadow-xs border border-slate-200">
        <div class="relative h-44 w-full bg-slate-900 overflow-hidden">
          <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80" alt="Video AnalisaPost" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-90">
          <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
          <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-12 h-12 rounded-full bg-white/90 group-hover:bg-[#DC2626] text-slate-900 group-hover:text-white flex items-center justify-center shadow-lg transition transform group-hover:scale-110">
              <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            </div>
          </div>
          <span class="absolute bottom-2.5 right-2.5 bg-black/80 text-white text-[10px] font-bold px-2 py-0.5 rounded">04:56</span>
        </div>
        <div class="p-3 bg-white">
          <h5 class="text-xs font-bold text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug line-clamp-2">
            Eksotisme Pesona Danau Beratan Bedugul &amp; Kebangkitan UMKM Tradisional
          </h5>
          <div class="flex items-center gap-2 text-[10px] text-slate-400 mt-1.5">
            <span>AnalisaPost TV</span>
            <span>•</span>
            <span>1.8 rb ditonton</span>
          </div>
        </div>
      </a>
    <?php endif; ?>
  </div>

  <!-- WIDGET 3: KABAR REGIONAL (KANAL DAERAH) -->
  <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
    <div class="flex items-center gap-2 border-b border-slate-200 pb-3 mb-3.5">
      <span class="w-1.5 h-4 bg-[#0B4D9C] rounded-xs inline-block"></span>
      <h4 class="font-extrabold text-sm text-slate-900 uppercase tracking-wider">KABAR REGIONAL</h4>
    </div>
    <div class="flex flex-wrap gap-2 text-xs font-bold">
      <?php
      $sidebar_regions = array(
          'jawa-timur' => 'Jawa Timur',
          'surabaya'   => 'Surabaya',
          'malang'     => 'Malang',
          'bali'       => 'Bali',
          'jawa-barat' => 'Jawa Barat',
          'jakarta'    => 'Jakarta',
          'sulawesi'   => 'Sulawesi',
          'sumatera'   => 'Sumatera',
      );
      foreach ( $sidebar_regions as $sr_slug => $sr_name ) : ?>
        <a href="<?php echo esc_url( analisapost_get_regional_link( $sr_slug ) ); ?>" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-[#0B4D9C] text-slate-700 hover:text-white transition">
          📍 <?php echo esc_html( $sr_name ); ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- WIDGET 4: SLOT GOOGLE ADS SIDEBAR MEDIUM RECTANGLE (300 x 250) -->
  <div class="w-full max-w-[300px] h-[250px] mx-auto ad-google rounded-xl flex flex-col justify-between p-4 text-center">
    <div class="flex justify-between items-center text-[10px]">
      <span class="font-extrabold text-[#0B4D9C] bg-blue-50 px-2 py-0.5 rounded">GOOGLE ADS (SIDEBAR)</span>
      <span class="text-slate-400">AdChoices</span>
    </div>
    <div class="my-auto">
      <p class="text-xs font-bold text-slate-800">MEDIUM RECTANGLE</p>
      <p class="text-[11px] font-bold text-[#0B4D9C] mt-0.5">STANDAR IAB: 300 x 250 PX</p>
      <p class="text-[10px] text-slate-500 mt-2 leading-tight">Posisi paling premium di sidebar dengan nilai RPM tertinggi</p>
    </div>
    <span class="text-[9px] text-slate-400">Iklan oleh Google</span>
  </div>

  <!-- WIDGET 5: SLOT IKLAN BARIS JAWA TIMUR -->
  <div class="ad-baris rounded-xl p-5 shadow-xs">
    <div class="flex items-center justify-between border-b border-emerald-200 pb-2.5 mb-3.5">
      <div class="flex items-center gap-2">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
        <h4 class="font-extrabold text-xs text-emerald-950 uppercase tracking-wide">IKLAN BARIS JAWA TIMUR</h4>
      </div>
      <span class="text-[10px] font-bold bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded">Lokal</span>
    </div>

    <div class="space-y-3 text-xs">
      <?php
      $iklan_query = new WP_Query( array(
          'post_type'      => 'iklan_baris',
          'posts_per_page' => 2,
      ) );

      if ( $iklan_query->have_posts() ) :
          while ( $iklan_query->have_posts() ) : $iklan_query->the_post();
              $harga    = (string) get_post_meta( get_the_ID(), '_iklan_harga', true );
              $wa       = (string) get_post_meta( get_the_ID(), '_iklan_wa', true );
              $clean_wa = (string) preg_replace( '/[^0-9]/', '', $wa );
              if ( str_starts_with( $clean_wa, '0' ) ) {
                  $clean_wa = '62' . substr( $clean_wa, 1 );
              }
      ?>
          <div class="bg-white p-3 rounded-lg border border-emerald-100 shadow-2xs">
            <div class="flex items-center justify-between mb-1">
              <span class="text-[9px] font-extrabold bg-blue-100 text-[#0B4D9C] px-1.5 py-0.2 rounded">IKLAN</span>
              <?php if ( ! empty( $harga ) ) : ?><span class="text-[11px] font-bold text-slate-900"><?php echo esc_html( $harga ); ?></span><?php endif; ?>
            </div>
            <p class="text-slate-800 font-semibold leading-snug"><?php the_title(); ?></p>
            <?php if ( ! empty( $clean_wa ) ) : ?>
            <div class="mt-2 pt-2 border-t border-slate-100 flex justify-between items-center text-[11px]">
              <span class="text-slate-400">Respon Cepat</span>
              <a href="https://wa.me/<?php echo esc_attr( $clean_wa ); ?>" target="_blank" rel="noopener" class="text-emerald-700 font-bold hover:underline">💬 Chat WhatsApp →</a>
            </div>
            <?php endif; ?>
          </div>
      <?php
          endwhile;
          wp_reset_postdata();
      else :
      ?>
          <div class="bg-white p-3 rounded-lg border border-emerald-100 shadow-2xs">
            <div class="flex items-center justify-between mb-1">
              <span class="text-[9px] font-extrabold bg-blue-100 text-[#0B4D9C] px-1.5 py-0.2 rounded">PROPERTI</span>
              <span class="text-[11px] font-bold text-slate-900">Rp 1,8 M (Nego)</span>
            </div>
            <p class="text-slate-800 font-semibold leading-snug">Dijual Ruko 2 Lantai Siap Usaha di Raya Darmo Surabaya SHM Strategis</p>
            <div class="mt-2 pt-2 border-t border-slate-100 flex justify-between items-center text-[11px]">
              <span class="text-slate-400">Hub: Redaksi</span>
              <a href="https://wa.me/<?php echo esc_attr( $ap_wa ); ?>" target="_blank" rel="noopener" class="text-emerald-700 font-bold hover:underline">💬 Chat WhatsApp →</a>
            </div>
          </div>
      <?php endif; ?>
    </div>

    <div class="mt-3.5 pt-3 border-t border-emerald-200 text-center">
      <a href="https://wa.me/<?php echo esc_attr( $ap_wa ); ?>?text=Halo%20Redaksi%20AnalisaPost,%20saya%20ingin%20pasang%20iklan%20baris" target="_blank" rel="noopener" class="inline-block w-full py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-xs font-bold transition shadow-xs">
        + Pasang Iklan Baris (Mulai Rp 25.000)
      </a>
    </div>
  </div>

</aside>
