<!DOCTYPE html>
<html lang="en">

<head>
  @include('Struktur.head')
</head>

<body class="starter-page-page">

  <header id="header" class="header dark-background d-flex flex-column">
    @include('Struktur.header')
    <nav id="navmenu" class="navmenu">
        {{-- PASTIKAN LINK 'LOG AKTIVITAS' ADA DI DALAM 'Struktur.navbar' --}}
        @include('Struktur.navbar') 
    </nav>
  </header>

  <main class="main"> 
    
    <section id="hero" class="hero section dark-background">
      <img src="assets/img/bb.jpg" alt="" data-aos="fade-in" class="">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <h2>Web Project TA</h2>
        <p>Website Untuk <span class="typed" data-typed-items="Melihat, Memonitori, Memantau, Mengatur">Melihat</span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
      </div>
    </section>

    {{-- === SECTION: ANALYTICS (GRAFIK) === --}}
    <section id="analytics" class="section" style="background-color: #f8fafc;">
      <div class="container section-title" data-aos="fade-up">
        <h2>Analytics</h2>
        <p>Grafik ringkasan jumlah log aktivitas. Pilih periode: Hari ini, Minggu, Bulan, Tahun atau pilih tanggal sendiri.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 justify-content-center">
          <div class="col-lg-10">
            <div class="card mb-3">
              <div class="card-body">
                <div class="d-flex gap-3 align-items-center mb-3">
                  <select id="analytics-range" class="form-select" style="width: auto;">
                    <option value="all">Semua</option>
                    <option value="today">Hari Ini</option>
                    <option value="week">Minggu Ini</option>
                    <option value="month" selected>Bulan Ini</option>
                    <option value="year">Tahun Ini</option>
                    <option value="custom">Pilih Tanggal</option>
                  </select>
                  <input type="date" id="analytics-start" class="form-control" style="width: auto; display:none;" />
                  <input type="date" id="analytics-end" class="form-control" style="width: auto; display:none;" />
                  <button id="analytics-refresh" class="btn btn-outline-primary">Refresh</button>
                  <button id="analytics-print" class="btn btn-outline-secondary">Cetak</button>
                  <div class="ms-auto">Auto-refresh: <input id="analytics-autorefresh" type="checkbox" checked></div>
                </div>
                <canvas id="analyticsChart" height="120"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- === SECTION BARU: LOG AKTIVITAS SIDIK JARI === --}}
    {{-- ========================================================================= --}}
    <section id="log-aktivitas" class="section" style="background-color: #ecf6e7cf;">

        <div class="container section-title" data-aos="fade-up">
            <h2>LOG AKTIVITAS</h2>
            <p>Data aktivitas akses pintu sidik jari secara real-time dari ESP32.</p>
        </div><div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4 justify-content-center">
                {{-- 
                    Memanggil file view 'resources/views/log/index.blade.php'.
                    File ini bertanggung jawab untuk menampilkan tabel log
                    menggunakan data yang dikirimkan oleh Controller.
                --}}
                @isset($logs)
                    @include('log.index')
                @else
                    <div class="col-12 text-center">
                        <p>Loading log data...</p>
                        <p>Pastikan Controller Anda mengirimkan variabel `$logs` ke view ini.</p>
                    </div>
                @endisset
                
            </div>
        </div>

    </section>
  <section id="about" class="about section">
      <div class="container section-title" data-aos="fade-up">
        <h2>About</h2>
        <p>Saya membuat website ini untuk memenuhi Tugas Akhir(TA) Saya. Dimana saya membuat website untuk memantau segala aktivitas terkait pintu sidik jari saya, dimana disini saya akan membuat log aktivitas dari pintu tersebut dimana bisa mengetahui kapan pintu saya terbuka dan kapan ada kesalahan sidik jari yang mencurigakan. Adapun profil saya dimana saya disini sebagai pembuat dari Project dan website ini.</p>
      </div><div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 justify-content-center">
          <div class="col-lg-4">
            <img src="assets/img/profil3.jpg" class="img-fluid" alt="" style="width: 100%; height: auto; max-width: 600px;">
          </div>
          <div class="col-lg-8 content">
            <h2>Sahat Arlen (UI/UX Designer &amp; Web Developer).</h2>
            <p class="fst-italic py-3">
              Berikut adalah beberapa informasi pribadi saya:
            </p>
            <div class="row">
              <div class="col-lg-6">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>Birthday:</strong> <span>28 Juli 2004</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Facebook:</strong> <a href="https://www.facebook.com/sahat.arlen.harianja.2025/" target="_blank"><span>Sahat Arlen</span></a></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>WhatsApp:</strong> <a href="https://wa.me/6289513590761" target="_blank"><span>+6289513590761</span></a></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>City:</strong> <span>Dumai, Indonesia</span></li>
                </ul>
              </div>
              <div class="col-lg-6">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>Age:</strong> <span>21</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Degree:</strong> <span>Master</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <a href="mailto:arlensahat@gmail.com"><span>arlensahat@gmail.com</span></a></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Freelance:</strong> <span>Available</span></li>
                </ul>
              </div>
            </div>
            <p class="py-3">
              Officiis eligendi itaque labore et dolorum mollitia officiis optio vero. Quisquam sunt adipisci omnis et ut. Nulla accusantium dolor incidunt officia tempore. Et eius omnis.
              Cupiditate ut dicta maxime officiis quidem quia. Sed et consectetur qui quia repellendus itaque neque.
            </p>
          </div>
        </div>
      </div>
    </section>{{-- ========================================================================= --}}
  </main>

  <footer id="footer" class="footer position-relative light-background">
    @include('Struktur.footer')
  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/vendor/typed.js/typed.umd.js') }}"></script>
  <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
  <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

  <script src="{{ asset('assets/js/main.js') }}"></script>

  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

  <script>
    (function(){
      const canvas = document.getElementById('analyticsChart');
      if(!canvas) return; // no analytics canvas on this page
      let chart = null;

      function formatParams(params){
        return Object.keys(params).map(k=>encodeURIComponent(k)+'='+encodeURIComponent(params[k])).join('&');
      }

      async function fetchAnalytics(range, start, end){
        const params = { range };
        if(start) params.start = start;
        if(end) params.end = end;
        const res = await fetch('/analytics/data?'+formatParams(params));
        return res.json();
      }

      function renderChart(data){
        const labels = data.labels || [];
        const granted = data.granted || [];
        const denied = data.denied || [];
        if(chart) chart.destroy();
        chart = new Chart(canvas, {
          type: 'bar',
          data: {
            labels,
            datasets: [
              {
                label: 'Benar (GRANTED)',
                data: granted,
                backgroundColor: 'rgba(54, 162, 235, 0.6)'
              },
              {
                label: 'Salah (DENIED)',
                data: denied,
                backgroundColor: 'rgba(255, 99, 132, 0.6)'
              }
            ]
          },
          options: {
            responsive: true,
            plugins: {
              legend: {
                position: 'bottom'
              },
              tooltip: {
                callbacks: {
                  label: function(context) {
                    return context.dataset.label + ': ' + context.formattedValue;
                  }
                }
              },
              title: {
                display: true,
                text: 'Jumlah Benar dan Salah per Hari'
              }
            },
            scales: {
              x: {
                title: {
                  display: true,
                  text: 'Tanggal'
                }
              },
              y: {
                beginAtZero: true,
                title: {
                  display: true,
                  text: 'Jumlah Aktivitas'
                }
              }
            }
          }
        });
      }

      async function loadAndRender(){
        const range = document.getElementById('analytics-range').value;
        const start = document.getElementById('analytics-start').value || undefined;
        const end = document.getElementById('analytics-end').value || undefined;
        try{
          const data = await fetchAnalytics(range,start,end);
          renderChart(data);
        }catch(e){
          console.error('Gagal memuat analytics', e);
        }
      }

      document.getElementById('analytics-range').addEventListener('change', function(){
        const val = this.value;
        if(val === 'custom'){
          document.getElementById('analytics-start').style.display = 'inline-block';
          document.getElementById('analytics-end').style.display = 'inline-block';
        } else {
          document.getElementById('analytics-start').style.display = 'none';
          document.getElementById('analytics-end').style.display = 'none';
        }
        // load immediately when range changes
        loadAndRender();
      });

      document.getElementById('analytics-start').addEventListener('change', loadAndRender);
      document.getElementById('analytics-end').addEventListener('change', loadAndRender);

      document.getElementById('analytics-refresh').addEventListener('click', loadAndRender);

      document.getElementById('analytics-print').addEventListener('click', function(){
        const range = document.getElementById('analytics-range').value;
        const start = document.getElementById('analytics-start').value;
        const end = document.getElementById('analytics-end').value;
        const url = '/logs/print?'+formatParams({ range, start, end });
        window.open(url, '_blank');
      });

      let autoTimer = null;
      function setAutoRefresh(enabled){
        if(autoTimer) clearInterval(autoTimer);
        if(enabled) autoTimer = setInterval(loadAndRender, 15000);
      }

      document.getElementById('analytics-autorefresh').addEventListener('change', function(){
        setAutoRefresh(this.checked);
      });

      // Initial load
      loadAndRender();
      setAutoRefresh(document.getElementById('analytics-autorefresh').checked);
    })();
  </script>

</body>

</html>