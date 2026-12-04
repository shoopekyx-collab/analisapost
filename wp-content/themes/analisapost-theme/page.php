<?php
/**
 * Page Template - AnalisaPost
 * Digunakan untuk halaman Informasi & Layanan (Tentang Kami, Redaksi, Pedoman Media Siber,
 * Kode Etik Jurnalistik, Kebijakan Privasi, Pasang Iklan, Kerjasama, Liputan/Event, Rilis, Kontributor).
 */

get_header();
?>

<div class="p-4 md:p-8">
  <?php while ( have_posts() ) : the_post(); ?>

    <div class="flex items-center text-xs text-slate-400 space-x-2 mb-4 font-medium">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#0B4D9C] transition">Beranda</a>
      <span>›</span>
      <span class="text-slate-700 font-bold"><?php the_title(); ?></span>
    </div>

    <div class="flex flex-wrap lg:flex-nowrap gap-8 items-start">
      <article class="w-full lg:w-[68%] bg-white rounded-xl border border-slate-200 p-6 md:p-8 shadow-xs">
        <div class="flex items-center gap-2.5 pb-4 mb-6 border-b border-slate-200">
          <span class="w-2.5 h-7 bg-[#0B4D9C] rounded-xs inline-block"></span>
          <h1 class="text-2xl md:text-3xl font-extrabold text-slate-950 tracking-tight"><?php the_title(); ?></h1>
        </div>

        <div class="prose prose-slate max-w-none text-slate-800 text-sm md:text-base leading-relaxed space-y-4">
          <?php the_content(); ?>
        </div>

        <!-- Kotak Kontak Cepat Redaksi -->
        <div class="mt-8 pt-6 border-t border-slate-200 bg-slate-50 rounded-xl p-5 flex flex-wrap items-center justify-between gap-4">
          <div>
            <p class="text-xs font-extrabold text-[#0B4D9C] uppercase tracking-wider">Hubungi Redaksi &amp; Layanan</p>
            <p class="text-xs text-slate-600 mt-1">
              Email: <a href="mailto:<?php echo esc_attr( analisapost_get_option( 'email' ) ); ?>" class="font-bold text-[#0B4D9C] hover:underline"><?php echo esc_html( analisapost_get_option( 'email' ) ); ?></a>
              &nbsp;•&nbsp;
              WhatsApp: <a href="https://wa.me/<?php echo esc_attr( analisapost_get_option( 'whatsapp' ) ); ?>" target="_blank" rel="noopener" class="font-bold text-emerald-700 hover:underline"><?php echo esc_html( analisapost_get_option( 'whatsapp_display' ) ); ?></a>
            </p>
          </div>
          <a href="https://wa.me/<?php echo esc_attr( analisapost_get_option( 'whatsapp' ) ); ?>?text=Halo%20Redaksi%20AnalisaPost,%20saya%20menghubungi%20dari%20halaman%20<?php echo rawurlencode( get_the_title() ); ?>" target="_blank" rel="noopener" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-lg transition">
            💬 Chat WhatsApp Redaksi
          </a>
        </div>
      </article>

      <?php get_sidebar(); ?>
    </div>

  <?php endwhile; ?>
</div>

<?php get_footer(); ?>
