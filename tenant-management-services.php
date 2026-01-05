<?php include "header.php"; ?>

<h1 class="d-none">Tenant Management Services</h1>
<h2 class="d-none">BMRDA Approved Sites Mysore Road</h2>
<div class="about-us-section-area about-bg bg-light-gray  ">
    <div class="container  pt-3">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-10 col-12">
                <div class="about-inner text-center">
                    <h2 class="fs-1 title text-dark"> SERVICES </h2>
                </div>
            </div>
        </div>
        <div class="breadcrumbs">
            <p class="text-center text-dark">
                <i class="fa-solid fa-house "></i>
                <a href="<?php echo $site; ?>" class="text-dark text-decoration-none px-1"> Home</a>
                <i class="fa-solid fa-caret-right px-2"></i>
                Loan
            </p>
        </div>
    </div>
</div>

<section class="mission-goal-area py-3">
    <div class="container custom-container-03">
        <div class="row mb-4">
            <div class="col-lg-6">
                <div class="mission-images">
                    <div class="thumb my-5 my-md-3 mt-lg-0">
                    <img src="img/Loans.jpg" alt=""  class="w-100 my-3 mb-2 d-block mx-auto">
                    </div>
                </div>
            </div>
            <div class="col-lg-6 align-self-center">
                <div class="theme-section-title black mb-0">
                    <h4 class="title my-3 my-md-2"> Loan</h4>
                    <p class="text-dark">Our commitment to trust, transparency, and quality service is telling of our dedication to the buildings we manage or the tenants who occupy them. If you are a building owner looking to lease, or need property management support, or are searching for available office space, Aashrithaa Properties will provide comprehensive management and leasing services for business clients and their real estate. Our specialized knowledge of commercial real estate will come handy to you. We will help you find, manage, and retain tenants, oversee leases and financing options, and coordinate property upkeep and marketability. Allow us to put our decades of experience to work for you! </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="site-plan-section py-3 bg-white e" id="bank-logn">
    <div class="container custom-container-03">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="theme-section-title desktop-center mb-4">
                    <h4 class="title ">Approved Banks</h4>
                </div>
            </div>
        </div>
        <div class="owlslider owl-carousel owl-theme mb-4" id="bank-owl">
            <div class="item">
                <a data-fancybox="gallery-1" href="img/state_bank_of_india.png" data-expand="-1" class="lazy">
                    <img src="img/state_bank_of_india.png" alt="JNew Town" class="img-fluid d-block mx-auto p-3 bg-white">
                </a>
            </div>
            <div class="item">
                <a data-fancybox="gallery-1" href="img/axis_bank.png" data-expand="-1" class="lazy">
                    <img src="img/axis_bank.png" alt="JNew Town" class="img-fluid d-block mx-auto p-3 bg-white">
                </a>
            </div>
            <div class="item">
                <a data-fancybox="gallery-1" href="img/lic.jpg" data-expand="-1" class="lazy">
                    <img src="img/lic.jpg" alt="JNew Town" class="img-fluid d-block mx-auto p-3 bg-white">
                </a>
            </div>
            <div class="item">
                <a data-fancybox="gallery-1" href="img/kotak_mahindra.png" data-expand="-1" class="lazy">
                    <img src="img/kotak_mahindra.png" alt="JNew Town" class="img-fluid d-block mx-auto p-3 bg-white">
                </a>
            </div>
            <div class="item">
                <a data-fancybox="gallery-1" href="img/yes_bank1.png" data-expand="-1" class="lazy">
                    <img src="img/yes_bank1.png" alt="JNew Town" class="img-fluid d-block mx-auto p-3 bg-white">
                </a>
            </div>
        </div>
    </div>
</section>

<?php include "footer.php"; ?>
<script>
      var swiper = new Swiper('#bank-owl', {
            slidesPerView: 5,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                speeds: 2000,
                delay: 4000,
            },
            navigation: {
                nextEl: '.prev-icon',
                prevEl: '.next-icon',
            },
            speed: 1000,
         
        });
</script>