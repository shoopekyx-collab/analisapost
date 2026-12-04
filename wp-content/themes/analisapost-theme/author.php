<?php
/**
 * Author Profile Template - AnalisaPost
 * Setiap penulis/wartawan/kontributor memiliki halaman profil tersendiri.
 */

get_header();

$author       = get_queried_object();
$author_id    = ( $author instanceof \WP_User ) ? (int) $author->ID : (int) get_the_author_meta( 'ID' );
$display_name = get_the_author_meta( 'display_name', $author_id );
$bio          = get_the_author_meta( 'description', $author_id );
$jabatan      = (string) get_user_meta( $author_id, 'ap_jabatan', true ) ?: 'Wartawan / Penulis AnalisaPost';
$wilayah      = (string) get_user_meta( $author_id, 'ap_wilayah', true ) ?: 'Redaksi AnalisaPost';
$ig           = (string) get_user_meta( $author_id, 'ap_instagram', true );
$tw           = (string) get_user_meta( $author_id, 'ap_twitter', true );
$li           = (string) get_user_meta( $author_id, 'ap_linkedin', true );
$post_count   = count_user_posts( $author_id, 'post', true );
?>

<div class="p-4 md:p-8">

  <!-- KARTU PROFIL PENULIS -->
  <div class="bg-[#0F172A] text-white rounded-2xl p-6 md:p-8 mb-8 flex flex-col sm:flex-row items-center sm:items-start gap-6 shadow-md">
    <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-[#0B4D9C] shrink-0 bg-slate-800">
      <?php echo get_avatar( $author_id, 128, '', $display_name, array( 'class' => 'w-full h-full object-cover' ) ); ?>
    </div>
    <div class="flex-1 text-center sm:text-left">
      <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mb-1.5">
        <span class="bg-[#DC2626] text-white text-[10px] font-extrabold px-2.5 py-0.5 rounded uppercase tracking-wider"><?php echo esc_html( $jabatan ); ?></span>
        <span class="bg-[#0B4D9C] text-white text-[10px] font-bold px-2.5 py-0.5 rounded">📍 <?php echo esc_html( $wilayah ); ?></span>
        <span class="text-xs text-slate-400 font-semibold">• <?php echo esc_html( number_format_i18n( $post_count ) ); ?> Artikel</span>
      </div>
      <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight"><?php echo esc_html( $display_name ); ?></h1>
      <p class="text-xs md:text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
        <?php echo esc_html( ! empty( $bio ) ? $bio : 'Penulis dan jurnalis AnalisaPost (PT Mata Analisa Media) yang menyajikan laporan berita faktual, berimbang, dan independen.' ); ?>
      </p>

      <?php if ( $ig || $tw || $li ) : ?>
        <div class="flex flex-wrap justify-center sm:justify-start gap-2 mt-4 text-xs font-bold">
          <?php if ( $ig ) : ?><a href="<?php echo esc_url( $ig ); ?>" target="_blank" rel="noopener" class="px-3 py-1 rounded bg-slate-800 hover:bg-[#DC2626] transition">Instagram</a><?php endif; ?>
          <?php if ( $tw ) : ?><a href="<?php echo esc_url( $tw ); ?>" target="_blank" rel="noopener" class="px-3 py-1 rounded bg-slate-800 hover:bg-[#0B4D9C] transition">X / Twitter</a><?php endif; ?>
          <?php if ( $li ) : ?><a href="<?php echo esc_url( $li ); ?>" target="_blank" rel="noopener" class="px-3 py-1 rounded bg-slate-800 hover:bg-[#0B4D9C] transition">LinkedIn</a><?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- DAFTAR BERITA KARYA PENULIS + SIDEBAR -->
  <div class="flex flex-wrap lg:flex-nowrap gap-8 items-start">
    <main class="w-full lg:w-[68%] space-y-6">
      <div class="flex items-center gap-2 pb-3 border-b border-slate-200">
        <span class="w-2 h-5 bg-[#DC2626] rounded-xs inline-block"></span>
        <h2 class="font-extrabold text-sm md:text-base text-slate-900 uppercase tracking-wider">
          Karya Liputan oleh <?php echo esc_html( $display_name ); ?>
        </h2>
      </div>

      <?php if ( have_posts() ) : ?>
        <div class="space-y-4">
          <?php while ( have_posts() ) : the_post();
              $cats = get_the_category();
              $cat_name = ! empty( $cats ) ? $cats[0]->name : 'Berita';
          ?>
            <article class="flex flex-col sm:flex-row gap-4 p-4 rounded-xl border border-slate-200 hover:border-[#0B4D9C]/40 hover:bg-slate-50 transition group">
              <a href="<?php the_permalink(); ?>" class="w-full sm:w-44 h-36 sm:h-28 rounded-lg overflow-hidden bg-slate-100 shrink-0">
                <?php if ( has_post_thumbnail() ) : ?>
                  <?php the_post_thumbnail( 'editorial-list', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition duration-300' ) ); ?>
                <?php else : ?>
                  <img src="https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=400&q=80" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover">
                <?php endif; ?>
              </a>
              <div class="flex-1 flex flex-col justify-between">
                <div>
                  <span class="text-[10px] font-extrabold text-[#DC2626] uppercase tracking-wider"><?php echo esc_html( $cat_name ); ?></span>
                  <a href="<?php the_permalink(); ?>">
                    <h3 class="news-title font-bold text-sm md:text-base text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug mt-0.5">
                      <?php the_title(); ?>
                    </h3>
                  </a>
                  <p class="text-xs text-slate-500 mt-1.5 line-clamp-2"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?></p>
                </div>
                <div class="flex items-center gap-3 text-[11px] text-slate-400 mt-2">
                  <span>📅 <?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
                  <span>•</span>
                  <span>👁 <?php echo esc_html( analisapost_get_post_views( (int) get_the_ID() ) ); ?> dibaca</span>
                </div>
              </div>
            </article>
          <?php endwhile; ?>
        </div>

        <div class="pt-6 border-t border-slate-200 flex items-center justify-center gap-2 text-xs font-bold">
          <?php echo paginate_links(); ?>
        </div>
      <?php else : ?>
        <div class="p-6 rounded-xl bg-slate-50 border border-slate-200 text-center text-xs text-slate-500">
          Belum ada artikel yang diterbitkan oleh penulis ini.
        </div>
      <?php endif; ?>
    </main>

    <?php get_sidebar(); ?>
  </div>

</div>

<?php get_footer(); ?>
