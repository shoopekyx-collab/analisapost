<?php
/**
 * Taxonomy Template: Kabar Regional (/regional/surabaya, /regional/bali, /regional/malang, dll)
 */

get_header();

$current_region = get_queried_object();
$region_name    = ( $current_region instanceof \WP_Term ) ? $current_region->name : 'Regional';
$region_slug    = ( $current_region instanceof \WP_Term ) ? $current_region->slug : '';
$region_desc    = ( $current_region instanceof \WP_Term && ! empty( $current_region->description ) )
    ? $current_region->description
    : 'Berita daerah terkini, liputan kontributor, dan informasi regional terpercaya dari ' . $region_name . '.';

$all_regions = get_terms( array(
    'taxonomy'   => 'regional',
    'hide_empty' => false,
) );
?>

<div class="p-4 md:p-8">

  <!-- HEADER KANAL REGIONAL -->
  <div class="mb-7 pb-5 border-b border-slate-200">
    <div class="flex items-center text-xs text-slate-400 space-x-2 mb-3 font-medium">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#0B4D9C] transition">Beranda</a>
      <span>›</span>
      <span>Kabar Regional</span>
      <span>›</span>
      <span class="text-[#DC2626] font-bold"><?php echo esc_html( $region_name ); ?></span>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4">
      <div>
        <div class="inline-flex items-center mb-2">
          <span class="w-2.5 h-7 bg-[#DC2626] -skew-x-12 inline-block mr-1 rounded-xs"></span>
          <span class="bg-[#0B4D9C] text-white font-extrabold text-xs uppercase tracking-wider px-4 py-1 -skew-x-12 rounded-xs">
            <span class="skew-x-12 inline-block">KABAR REGIONAL</span>
          </span>
        </div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight uppercase">
          <?php echo esc_html( $region_name ); ?>
        </h1>
        <p class="text-xs text-slate-500 mt-1 max-w-2xl leading-relaxed"><?php echo esc_html( $region_desc ); ?></p>
      </div>

      <!-- Filter Wilayah Regional Lainnya -->
      <div class="flex flex-wrap gap-2 text-xs font-bold">
        <?php if ( ! empty( $all_regions ) && ! is_wp_error( $all_regions ) ) : foreach ( $all_regions as $reg ) :
            $is_curr = ( $reg->slug === $region_slug );
        ?>
          <a href="<?php echo esc_url( get_term_link( $reg ) ); ?>" class="px-3.5 py-1.5 rounded-full transition <?php echo $is_curr ? 'bg-[#DC2626] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-[#0B4D9C] hover:text-white'; ?>">
            📍 <?php echo esc_html( $reg->name ); ?>
          </a>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>

  <!-- KONTEN + SIDEBAR -->
  <div class="flex flex-wrap lg:flex-nowrap gap-8 items-start">
    <main class="w-full lg:w-[68%] space-y-6">
      <?php if ( have_posts() ) : ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <?php while ( have_posts() ) : the_post();
              $cats = get_the_category();
              $cat_name = ! empty( $cats ) ? $cats[0]->name : $region_name;
          ?>
            <article class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs hover:shadow-md transition group flex flex-col justify-between">
              <div>
                <div class="relative h-44 overflow-hidden bg-slate-100">
                  <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'editorial-grid', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition duration-300' ) ); ?>
                  <?php else : ?>
                    <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=600&q=80" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                  <?php endif; ?>
                  <span class="absolute bottom-2 left-2 bg-[#DC2626] text-white text-[10px] font-extrabold px-2 py-0.5 rounded uppercase">
                    <?php echo esc_html( $region_name ); ?>
                  </span>
                </div>
                <div class="p-4">
                  <span class="text-[10px] font-extrabold text-[#0B4D9C] uppercase tracking-wider"><?php echo esc_html( $cat_name ); ?></span>
                  <a href="<?php the_permalink(); ?>">
                    <h2 class="news-title font-bold text-sm md:text-base text-slate-900 group-hover:text-[#0B4D9C] transition leading-snug mt-1">
                      <?php the_title(); ?>
                    </h2>
                  </a>
                  <p class="text-xs text-slate-500 mt-2 line-clamp-2"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?></p>
                </div>
              </div>
              <div class="px-4 pb-3 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <a href="<?php echo esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ); ?>" class="hover:text-[#0B4D9C]">✍️ <?php the_author(); ?></a>
                <span>📅 <?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
              </div>
            </article>
          <?php endwhile; ?>
        </div>

        <div class="pt-6 border-t border-slate-200 flex items-center justify-center gap-2 text-xs font-bold">
          <?php echo paginate_links(); ?>
        </div>
      <?php else : ?>
        <div class="bg-slate-50 border border-dashed border-slate-300 rounded-2xl p-8 text-center">
          <p class="text-2xl mb-2">📍</p>
          <h3 class="font-extrabold text-slate-900 text-base">Belum Ada Berita di Kanal Regional <?php echo esc_html( $region_name ); ?></h3>
          <p class="text-xs text-slate-500 mt-1.5 max-w-md mx-auto">
            Kontributor atau redaksi dapat menandai wilayah <strong><?php echo esc_html( $region_name ); ?></strong> pada panel <em>Kabar Regional</em> saat menerbitkan berita di WP-Admin.
          </p>
          <a href="<?php echo esc_url( home_url( '/kontributor/' ) ); ?>" class="inline-block mt-4 bg-[#0B4D9C] hover:bg-[#DC2626] text-white text-xs font-bold px-4 py-2 rounded-lg transition">
            Gabung Jadi Kontributor Daerah →
          </a>
        </div>
      <?php endif; ?>
    </main>

    <?php get_sidebar(); ?>
  </div>

</div>

<?php get_footer(); ?>
