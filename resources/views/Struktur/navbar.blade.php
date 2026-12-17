<ul>
    <li><a class="nav-link" data-scroll="hero"><i class="bi bi-house navicon"></i>Home</a></li> 
    <li><a class="nav-link" data-scroll="analytics"><i class="bi bi-graph-up navicon"></i> Analytics</a></li>
    {{-- === LINK BARU: LOG AKTIVITAS SIDIK JARI === --}}
    <li>
        <a class="nav-link" data-scroll="log-aktivitas">
            <i class="bi bi-bar-chart-line navicon"></i> Log Aktivitas
        </a>
    </li>
    {{-- ========================================== --}}
    <li><a class="nav-link" data-scroll="about"><i class="bi bi-person navicon"></i> About</a></li>

    @auth
        <li>
            <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display:none">@csrf</form>
            <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right navicon"></i> Logout</a>
        </li>
    @endauth

    @guest
        <li><a class="nav-link" href="{{ url('/login') }}"><i class="bi bi-box-arrow-in-right navicon"></i> Login</a></li>
    @endguest

</ul>
<script>
    // Smooth scroll on click for elements that declare data-scroll
    document.querySelectorAll('[data-scroll]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.getElementById(this.dataset.scroll);
            if(target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Highlight active nav link on scroll
    function highlightActiveLink() {
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.nav-link');
        
        let currentSection = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            // Penyesuaian: Gunakan offset yang sama (misalnya 100)
            if(window.scrollY >= sectionTop - 100) { 
                currentSection = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if(link.getAttribute('data-scroll') === currentSection) {
                link.classList.add('active');
            }
        });
    }

    window.addEventListener('scroll', highlightActiveLink);
    highlightActiveLink(); // Call on page load
</script>