<!-- Footer -->
<footer class="custom-app-footer">
    <div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between">
            <div class="copyright-text text-center text-sm-left my-1">
                <span>Copyright &copy; {{ date('Y') }} <strong>E4U</strong>. All Rights Reserved.</span>
            </div>
        </div>
    </div>
</footer>
<!-- End of Footer -->

<!-- Go to Top Circle Button (Footer ke bahar, Only Icon) -->
<a href="#page-top" id="goToTopBtn" class="go-top-circle" aria-label="Go to Top">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="18 15 12 9 6 15"></polyline>
    </svg>
</a>



<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@latest/dist/driver.css"/>
<script src="https://cdn.jsdelivr.net/npm/driver.js@latest/dist/driver.js.iife.js"></script> -->
<script>
    // document.addEventListener("DOMContentLoaded", function () {
                    
    //     if (localStorage.getItem('dashboard_tour_done') === 'true') {
    //     return;
    //     }

    //     const driver = window.driver.js.driver;

    //     const driverObj = driver({
    //     showProgress: true,
    //     allowClose: true, 

    //     onDestroyed: () => {
    //         localStorage.setItem('dashboard_tour_done', 'true');
    //     },

        
    //     onPopoverRender: (popover, { state }) => {
    //         if (state.activeIndex === 0) {
    //         const skipBtn = document.createElement("button");
    //         skipBtn.innerText = "No, Skip";
    //         skipBtn.className = "driver-popover-prev-btn";
    //         skipBtn.style.marginRight = "6px";
    //         skipBtn.onclick = () => {
    //             driverObj.destroy(); 
    //         };
    //         popover.footerButtons.prepend(skipBtn);
    //         }
    //     },

    //     steps: [
    //         // STEP 1: Center Popup
    //         {
    //         popover: {
    //             title: 'Welcome to Dashboard!',
    //             description: 'Would you like a quick tour to see how everything works?',
    //             nextBtnText: 'Start Tour',
    //             showButtons: ['next', 'close']
    //         }
    //         },
            
    //         // STEP 2: Navigation Menu
    //         { 
    //         element: '#sidebarToggleTop', 
    //         popover: { 
    //             title: 'Navigation Menu', 
    //             description: 'Click here to show or hide the sidebar navigation menu.' 
    //         } 
    //         },           

    //         // STEP 3: Messages
    //         { 
    //         element: '.messages_btn', 
    //         popover: { 
    //             title: 'Messages', 
    //             description: 'Click here to view and manage all your incoming messages.' 
    //         } 
    //         },
    //         // STEP 4: Profile Image
    //         { 
    //         element: '.img-profile', 
    //         popover: { 
    //             title: 'Profile & Settings', 
    //             description: 'Click on your profile image to access account settings or log out.' 
    //         } 
    //         },
    //         // STEP 5: Help
    //         { 
    //         element: '.helpNoteLink', 
    //         popover: { 
    //             title: 'Page Guides & Help', 
    //             description: 'Click here to explore detailed guides explaining each page, its settings, and how every feature works.' 
    //         } 
    //         },
    //     ]
    //     });

    //     driverObj.drive();
    // });

    document.addEventListener('DOMContentLoaded', function () {
        const goToTopBtn = document.getElementById('goToTopBtn');
        if (!goToTopBtn) return;

        let activeScroller = window;

        // Scroll par button show/hide karna (window aur wrapper dono ke liye)
        document.addEventListener('scroll', function (e) {
            const target = e.target;
            let scrollTop = 0;

            if (target === document || target === document.documentElement || target === document.body) {
                scrollTop = window.scrollY || document.documentElement.scrollTop || document.body.scrollTop || 0;
                activeScroller = window;
            } else if (target instanceof Element && target.clientHeight >= window.innerHeight * 0.5) {
                scrollTop = target.scrollTop;
                activeScroller = target;
            } else {
                return;
            }

            if (scrollTop > 100) {
                goToTopBtn.classList.add('show');
            } else {
                goToTopBtn.classList.remove('show');
            }
        }, true);

        // Click par smooth scroll to top
        goToTopBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (activeScroller === window) {
                window.scrollTo({ top: 0, behavior: 'smooth' });
                document.documentElement.scrollTo({ top: 0, behavior: 'smooth' });
                document.body.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                activeScroller.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    });
</script>