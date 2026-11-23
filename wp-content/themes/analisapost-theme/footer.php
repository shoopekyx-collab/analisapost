  <!-- 5. FOOTER LENGKAP -->
  <footer class="bg-[#0F172A] text-slate-300 pt-10 pb-10 px-4 md:px-8 border-t-4 border-[#DC2626] mt-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 pb-8 border-b border-slate-800 text-xs">
      <div>
        <div class="flex items-center gap-2 mb-2">
          <span class="text-2xl font-extrabold text-white">
            <span class="text-sky-400">Analisa</span><span class="text-[#DC2626]">Post</span>
          </span>
          <span class="bg-[#DC2626] text-white text-[9px] font-extrabold px-1.5 py-0.5 rounded uppercase">News</span>
        </div>
        <p class="text-[11px] text-slate-400 font-semibold tracking-wider uppercase mb-3">Simple and Independent</p>
        <p class="text-slate-400 leading-relaxed">
          Media online independen yang menyajikan informasi aktual, kritis, berimbang, dan berpegang teguh pada kode etik jurnalistik Indonesia.
        </p>
      </div>
      <div>
        <h5 class="text-white font-bold uppercase tracking-wider mb-3">Redaksi & Perusahaan</h5>
        <ul class="space-y-2 text-slate-400">
          <li><a href="<?php echo esc_url( home_url( '/tentang-kami' ) ); ?>" class="hover:text-white transition">Tentang Kami</a></li>
          <li><a href="<?php echo esc_url( home_url( '/susunan-redaksi' ) ); ?>" class="hover:text-white transition">Susunan Redaksi</a></li>
          <li><a href="<?php echo esc_url( home_url( '/pedoman-media-siber' ) ); ?>" class="hover:text-white transition">Pedoman Media Siber</a></li>
          <li><a href="<?php echo esc_url( home_url( '/info-iklan' ) ); ?>" class="hover:text-white transition">Info Iklan & Kerja Sama</a></li>
        </ul>
      </div>
      <div>
        <h5 class="text-white font-bold uppercase tracking-wider mb-3">Rubrik Berita</h5>
        <ul class="space-y-2 text-slate-400">
          <li><a href="<?php echo esc_url( home_url( '/?s=Nasional' ) ); ?>" class="hover:text-white transition">Nasional</a></li>
          <li><a href="<?php echo esc_url( home_url( '/?s=Politik' ) ); ?>" class="hover:text-white transition">Politik</a></li>
          <li><a href="<?php echo esc_url( home_url( '/?s=Hukum' ) ); ?>" class="hover:text-white transition">Hukum & Kriminal</a></li>
          <li><a href="<?php echo esc_url( home_url( '/?s=Pariwisata' ) ); ?>" class="hover:text-white transition">Pariwisata & Budaya</a></li>
          <li><a href="<?php echo esc_url( home_url( '/?s=Ekonomi' ) ); ?>" class="hover:text-white transition">Ekonomi & Bisnis</a></li>
        </ul>
      </div>
      <div>
        <h5 class="text-white font-bold uppercase tracking-wider mb-3">Kontak & Jaringan</h5>
        <p class="text-slate-400 leading-relaxed mb-3">
          Surabaya, Jawa Timur - Indonesia<br>
          Email: redaksi@analisapost.com<br>
          WhatsApp: +62 812-3456-7890
        </p>
        <div class="flex space-x-2">
          <a href="https://facebook.com" target="_blank" rel="noopener" class="w-7 h-7 bg-slate-800 rounded-lg flex items-center justify-center text-xs font-bold text-slate-300 hover:bg-[#0B4D9C] hover:text-white transition">f</a>
          <a href="https://instagram.com" target="_blank" rel="noopener" class="w-7 h-7 bg-slate-800 rounded-lg flex items-center justify-center text-xs font-bold text-slate-300 hover:bg-[#DC2626] hover:text-white transition">ig</a>
          <a href="https://tiktok.com" target="_blank" rel="noopener" class="w-7 h-7 bg-slate-800 rounded-lg flex items-center justify-center text-xs font-bold text-slate-300 hover:bg-slate-700 hover:text-white transition">tk</a>
          <a href="https://youtube.com" target="_blank" rel="noopener" class="w-7 h-7 bg-slate-800 rounded-lg flex items-center justify-center text-xs font-bold text-slate-300 hover:bg-red-600 hover:text-white transition">yt</a>
        </div>
      </div>
    </div>
    <div class="pt-5 flex flex-wrap justify-between items-center text-xs text-slate-500 gap-3">
      <p>© <?php echo date('Y'); ?> PT Mata Analisa Media (AnalisaPost). All rights reserved. Simple and Independent.</p>
      <div class="flex space-x-4">
        <a href="#" class="hover:text-slate-300 transition">Privacy Policy</a>
        <a href="#" class="hover:text-slate-300 transition">Terms of Service</a>
        <a href="#" class="hover:text-slate-300 transition">Pedoman Hak Cipta</a>
      </div>
    </div>
  </footer>

</div><!-- End Wrapper Utama -->

<!-- 6. MOBILE STICKY BOTTOM APP NAVIGATION (SESUAI MOCKUP MOBILE) -->
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-slate-200 shadow-2xl px-2 py-1.5 flex items-center justify-around text-center">
  <!-- 1. Beranda (Active) -->
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col items-center justify-center py-1 px-3 text-[#DC2626] group">
    <svg class="w-5 h-5 mb-0.5" fill="currentColor" viewBox="0 0 20 20">
      <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
    </svg>
    <span class="text-[10px] font-bold">Beranda</span>
  </a>

  <!-- 2. Video -->
  <a href="<?php echo esc_url( home_url( '/?s=Video' ) ); ?>" class="flex flex-col items-center justify-center py-1 px-3 text-slate-500 hover:text-[#0B4D9C] group">
    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <span class="text-[10px] font-medium">Video</span>
  </a>

  <!-- 3. Regional -->
  <a href="<?php echo esc_url( home_url( '/?s=Regional' ) ); ?>" class="flex flex-col items-center justify-center py-1 px-3 text-slate-500 hover:text-[#0B4D9C] group">
    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
    </svg>
    <span class="text-[10px] font-medium">Regional</span>
  </a>

  <!-- 4. Iklan -->
  <a href="<?php echo esc_url( get_post_type_archive_link( 'iklan_baris' ) ); ?>" class="flex flex-col items-center justify-center py-1 px-3 text-slate-500 hover:text-[#0B4D9C] group">
    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
    </svg>
    <span class="text-[10px] font-medium">Iklan</span>
  </a>

  <!-- 5. Redaksi -->
  <a href="<?php echo esc_url( home_url( '/susunan-redaksi' ) ); ?>" class="flex flex-col items-center justify-center py-1 px-3 text-slate-500 hover:text-[#0B4D9C] group">
    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
    </svg>
    <span class="text-[10px] font-medium">Redaksi</span>
  </a>
</nav>

<?php wp_footer(); ?>
</body>
</html>
