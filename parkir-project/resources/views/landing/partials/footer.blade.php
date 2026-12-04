<!-- Footer -->
<footer class="border-t border-gray-line">
    <!-- Top part -->
    <div class="container mx-auto px-6 py-10">
      <div class="max-w-5xl mx-auto flex flex-wrap justify-between -mx-4">
        
        <!-- Menu Navigasi -->
        <div class="w-full sm:w-1/3 px-4 mb-8">
          <h3 class="text-lg font-semibold mb-4">Navigasi</h3>
          <ul class="space-y-2">
            <li><a href="{{ route('landing.index') }}" class="hover:text-primary">Beranda</a></li>
            <li><a href="{{ route('landing.areas') }}" class="hover:text-primary">Area Parkir</a></li>
            <li><a href="{{ route('landing.tariffs') }}" class="hover:text-primary">Tarif</a></li>
            <li><a href="{{ route('landing.cek_tiket') }}" class="hover:text-primary">Cek Tiket</a></li>
            <!-- Menggunakan onclick untuk memaksa efek sorot/scroll halus -->
            <li><a href="#contact-us" onclick="scrollToContact(event)" class="hover:text-primary"> Kontak</a></li>
            <li><a href="{{ route('login') }}" class="hover:text-primary">Login Petugas</a></li>
          </ul>
        </div>
       
        <!-- Social Media -->
        <div class="w-full sm:w-1/3 px-4 mb-8">
          <h3 class="text-lg font-semibold mb-4">Follow Us</h3>
          <ul class="space-y-2">
            <li class="flex items-center">
              <img src="{{ asset('temlanding/assets/images/social_icons/facebook.svg') }}" alt="Facebook" class="w-4 h-4 transition-transform transform hover:scale-110 mr-2">
              <a href="#" class="hover:text-primary">Facebook</a>
            </li>
            <li class="flex items-center">
              <img src="{{ asset('temlanding/assets/images/social_icons/twitter.svg') }}" alt="Twitter" class="w-4 h-4 transition-transform transform hover:scale-110 mr-2">
              <a href="#" class="hover:text-primary">Twitter</a>
            </li>
            <li class="flex items-center">
              <img src="{{ asset('temlanding/assets/images/social_icons/instagram.svg') }}" alt="Instagram" class="w-4 h-4 transition-transform transform hover:scale-110 mr-2">
              <a href="#" class="hover:text-primary">Instagram</a>
            </li>
          </ul>
        </div>

        <!-- Contact Information -->
        <div id="contact-us" class="w-full sm:w-1/3 px-4 mb-8 transition-all duration-300">
          <h3 class="text-lg font-semibold mb-4">Contact Us</h3>
          <p><img src="{{ asset('temlanding/assets/images/bab.jpg') }}" alt="Logo" class="h-[60px] mb-4"></p>
          <p class="text-sm mb-2">Jl. Raya Parkir Utama No. 123, Kota Kopo</p>
          <p class="text-lg font-bold my-2">Phone: (123) 456-7890</p>
          <a href="mailto:support@mandiriparkingsystem.com" class="underline text-sm">Email: support@mandiriparkingsystem.com</a>
        </div>

      </div>
    </div>
  
    <!-- Bottom part -->
    <div class="py-6 border-t border-gray-line">
      <div class="container mx-auto px-6">
        <div class="max-w-5xl mx-auto text-center sm:text-left">
          <!-- Copyright and Links -->
          <div class="w-full">
            <p class="mb-2 font-bold text-sm">&copy; 2026 Parking System. All rights reserved by <a href="https://github.com/spacemadev" target="_blank" style="color: green;">Maksim M</a> Distributed by <a href="https://themewagon.com/" target="_blank" style="color: green;font-weight: bold;">ThemeWagon</a></p>
            <p class="text-sm mt-2 text-gray-600">Sistem manajemen dan reservasi area parkir terpadu yang memantau slot kendaraan secara real-time dan aman.</p>
          </div>
        </div>
      </div>
    </div>
</footer>

<!-- Script kecil untuk efek sorot / klik otomatis -->
<script>
  function scrollToContact(event) {
    event.preventDefault();
    const target = document.getElementById('contact-us');
    target.scrollIntoView({ behavior: 'smooth' });
    
    // Memberikan efek highlight/kedip halus pada kotak Contact Us saat diklik
    target.classList.add('bg-gray-100', 'p-4', 'rounded-lg');
    setTimeout(() => {
      target.classList.remove('bg-gray-100', 'p-4', 'rounded-lg');
    }, 1000);
  }
</script>