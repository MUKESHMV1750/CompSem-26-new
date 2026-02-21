        </main>

        <!-- Footer -->
        <footer class="footer mt-auto py-4">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4 text-center text-lg-start mb-4 mb-lg-0">
                        <div class="d-flex align-items-center justify-content-center justify-content-lg-start">
                            <img class="footer-logo me-2" src="https://compsem.unaux.com/assets/img/logo/cse_logo.png" alt="CSE Logo" style="height: 50px;">
                            <h3 class="h5 mb-0 text-white">CSE</h3>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 text-center mb-4 mb-lg-0">
                        <a class="text-decoration-none text-white" href="https://www.annamalaiuniversity.ac.in/index.php" target="_blank">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <span class="OldEnglish fs-5">Annamalai</span>
                                <img class="px-2" src="https://compsem.unaux.com/assets/img/logo/au_logo.png" alt="AU Logo" style="height: 60px;">
                                <span class="OldEnglish fs-5">University</span>
                            </div>
                        </a>
                        <p class="small text-white-50 mb-1">(A State University - Accredited with 'A+' Grade by NAAC)</p>
                        <p class="small text-white-50 mb-0">Faculty of Engineering and Technology</p>
                        <p class="small text-white-50">Department of Computer Science and Engineering</p>
                    </div>
                    
                    <div class="col-lg-4 text-center text-lg-end">
                        <div class="d-flex align-items-center justify-content-center justify-content-lg-end">
                            <h3 class="h5 mb-0 text-white me-2">TechClub</h3>
                            <img class="footer-logo" src="https://compsem.unaux.com/assets/img/logo/techclub_logo.jpg" alt="TechClub Logo" style="height: 50px; border-radius: 50%;">
                        </div>
                    </div>
                </div>
                
                <hr class="my-4 border-light opacity-25">
                
                <div class="row">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="small text-white-50 mb-0">&copy; <?php echo date('Y'); ?> Department of CSE | All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <p class="small text-white-50 mb-0">Developed & Maintained by <strong class="text-warning">AU CSE '22-26</strong></p>
                    </div>
                </div>
            </div>
        </footer>
    </div> <!-- End Content Wrapper -->

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="assets/js/script.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
        
        // Initialize Particles
        if (document.getElementById('particles-js')) {
            particlesJS("particles-js", {
                particles: {
                    number: { value: 80, density: { enable: true, value_area: 800 } },
                    color: { value: "#ffffff" },
                    shape: { type: "circle" },
                    opacity: { value: 0.5, random: false },
                    size: { value: 3, random: true },
                    line_linked: {
                        enable: true,
                        distance: 150,
                        color: "#ffffff",
                        opacity: 0.4,
                        width: 1
                    },
                    move: {
                        enable: true,
                        speed: 2,
                        direction: "none",
                        random: false,
                        straight: false,
                        out_mode: "out",
                        bounce: false
                    }
                },
                interactivity: {
                    detect_on: "canvas",
                    events: {
                        onhover: { enable: true, mode: "repulse" },
                        onclick: { enable: true, mode: "push" },
                        resize: true
                    }
                },
                retina_detect: true
            });
        }
        
        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar');
            if (nav) {
                if (window.scrollY > 50) {
                    nav.classList.add('scrolled', 'shadow-sm');
                    nav.classList.remove('bg-transparent');
                    nav.style.backgroundColor = 'rgba(255, 255, 255, 0.95)'; // Fallback if glass class fails
                } else {
                    nav.classList.remove('scrolled', 'shadow-sm');
                    nav.classList.add('bg-transparent');
                    nav.style.backgroundColor = 'transparent';
                }
            }
        });
    </script>
</body>
</html>
