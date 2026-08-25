

<!-- Hero Slider -->
<div id="hospitalSlider" class="carousel slide carousel-fade"
     data-bs-ride="carousel">

    <!-- <div class="carousel-indicators">
        <button type="button" data-bs-target="#hospitalSlider"
                data-bs-slide-to="0" class="active"></button>

        <button type="button" data-bs-target="#hospitalSlider"
                data-bs-slide-to="1"></button>

        <button type="button" data-bs-target="#hospitalSlider"
                data-bs-slide-to="2"></button>
    </div> -->

    <div class="carousel-inner">

        <!-- Slide 1 -->
        <div class="carousel-item active">

            <img src="<?= base_url('public/assets/images/image.png') ?>"
                 class="d-block w-100 slider-img">

            <div class="slider-overlay"></div>

            <div class="carousel-caption custom-caption">

                <h5>WELCOME TO AHC HOSPITAL</h5>

                <h1>
                    Exceptional Healthcare <br>
                    For Every Patient
                </h1>

                <p>
                    Trusted doctors, advanced technology and
                    compassionate care under one roof.
                </p>

                <a href="#" class="btn btn-primary btn-lg me-2">
                    Book Appointment
                </a>

                <a href="#" class="btn btn-outline-light btn-lg">
                    Learn More
                </a>

            </div>

        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">

            <img src="<?= base_url('public/assets/images/slide2.jfif') ?>"
                 class="d-block w-100 slider-img">

            <div class="slider-overlay"></div>

            <div class="carousel-caption custom-caption">

                <h5>24×7 EMERGENCY CARE</h5>

                <h1>
                    Fast Response <br>
                    Saving Lives Everyday
                </h1>

                <p>
                    Round-the-clock emergency support with
                    highly experienced specialists.
                </p>

            </div>

        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">

            <img src="<?= base_url('public/assets/images/slide3.jfif') ?>"
                 class="d-block w-100 slider-img">

            <div class="slider-overlay"></div>

            <div class="carousel-caption custom-caption">

                <h5>MODERN MEDICAL FACILITIES</h5>

                <h1>
                    Advanced Treatment <br>
                    Better Outcomes
                </h1>

                <p>
                    Equipped with cutting-edge healthcare
                    infrastructure and expert staff.
                </p>

            </div>

        </div>
        
        <!-- Slide 4 -->
        <div class="carousel-item">

            <img src="<?= base_url('public/assets/images/slide4.jfif') ?>"
                 class="d-block w-100 slider-img">

            <div class="slider-overlay"></div>

            <div class="carousel-caption custom-caption">

                <h5>MODERN MEDICAL FACILITIES</h5>

                <h1>
                    Advanced Treatment <br>
                    Better Outcomes
                </h1>

                <p>
                    Equipped with cutting-edge healthcare
                    infrastructure and expert staff.
                </p>

            </div>

        </div>

        <!-- Slide 5 -->
        <div class="carousel-item">

            <img src="<?= base_url('public/assets/images/slide5.jfif') ?>"
                 class="d-block w-100 slider-img">

            <div class="slider-overlay"></div>

            <div class="carousel-caption custom-caption">

                <h5>MODERN MEDICAL FACILITIES</h5>

                <h1>
                    Advanced Treatment <br>
                    Better Outcomes
                </h1>

                <p>
                    Equipped with cutting-edge healthcare
                    infrastructure and expert staff.
                </p>

            </div>

        </div>

        <!-- Slide 6 -->
        <div class="carousel-item">

            <img src="<?= base_url('public/assets/images/slide6.jfif') ?>"
                 class="d-block w-100 slider-img">

            <div class="slider-overlay"></div>

            <div class="carousel-caption custom-caption">

                <h5>MODERN MEDICAL FACILITIES</h5>

                <h1>
                    Advanced Treatment <br>
                    Better Outcomes
                </h1>

                <p>
                    Equipped with cutting-edge healthcare
                    infrastructure and expert staff.
                </p>

            </div>

        </div>

        <!-- Slide 7 -->
        <div class="carousel-item">

            <img src="<?= base_url('public/assets/images/slide7.jfif') ?>"
                 class="d-block w-100 slider-img">

            <div class="slider-overlay"></div>

            <div class="carousel-caption custom-caption">

                <h5>MODERN MEDICAL FACILITIES</h5>

                <h1>
                    Advanced Treatment <br>
                    Better Outcomes
                </h1>

                <p>
                    Equipped with cutting-edge healthcare
                    infrastructure and expert staff.
                </p>

            </div>

        </div>


    </div>

    <!-- Arrows -->
    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#hospitalSlider"
            data-bs-slide="prev">

        <span class="carousel-control-prev-icon"></span>

    </button>

    <button class="carousel-control-next"
            type="button"
            data-bs-target="#hospitalSlider"
            data-bs-slide="next">

        <span class="carousel-control-next-icon"></span>

    </button>

</div>

<!-- Welcome/Home Section -->
<section id="home" class="welcome-section">

    <div class="container">

        <h2>Welcome to AKM Hospital</h2>

        <p>
            AKM Hospital provides quality healthcare services with
            experienced doctors, advanced technology, and patient-focused care.
            We are committed to delivering excellent treatment and support
            for every patient.
        </p>

    </div>

</section>

<!-- About Section -->
<section id="about" class="about-section">

    <div class="container">

        <h2>About AKM</h2>
        <div class="row align-items-center">

            <div class="col-lg-6">
                <img src="<?= base_url('public/assets/images/slide5.jfif') ?>"
                     class="img-fluid rounded shadow">
            </div>

            <div class="col-lg-6">


                <h3>Providing Quality Healthcare Since 2005</h3>

                <p>
                    AKM Hospital is dedicated to delivering exceptional
                    healthcare services through experienced doctors,
                    modern medical equipment, and patient-centered care.
                </p>

                <p>
                    We offer comprehensive healthcare solutions including
                    diagnostics, surgery, emergency care, and specialized
                    treatments.
                </p>

                
                <div id="moreInfo" style="display:none;">
                    <p>
                        HMS Hospital provides advanced healthcare services,
                        emergency care, specialized surgeries, diagnostic facilities,
                        and experienced medical professionals dedicated to patient care.
                    </p>

                    <p>
                        Our mission is to deliver affordable, accessible,
                        and high-quality healthcare to every patient.
                    </p>
                </div>

                <button id="readMoreBtn1" class="btn btn-primary" onclick="readMoreBtn()">
                    Read More
                </button>

            </div>

        </div>

    </div>

</section>


<br><br>

<!-- Appointment Section -->
<section id="appointment" class="appointment-section">

    <div class="container">

        <div class="text-center mb-5">

            <h2>Book An Appointment</h2>

            <p>
                Schedule your consultation with our specialists.
            </p>

        </div>

        <div class="row justify-content-center">

            <div class="col-md-8">

                <form>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <input type="text"
                                   class="form-control"
                                   placeholder="Patient Name">
                        </div>

                        <div class="col-md-6 mb-3">
                            <input type="email"
                                   class="form-control"
                                   placeholder="Email Address">
                        </div>

                        <div class="col-md-6 mb-3">
                            <input type="tel"
                                   class="form-control"
                                   placeholder="Phone Number">
                        </div>

                        <div class="col-md-6 mb-3">
                            <input type="date"
                                   class="form-control">
                        </div>

                        <div class="col-md-12 mb-3">
                            <textarea class="form-control"
                                      rows="4"
                                      placeholder="Describe your problem"></textarea>
                        </div>

                    </div>

                    <button class="btn btn-primary btn-lg">
                        Book Appointment
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>
<br><br><br><br>
<!-- Contact Section -->
<section id="contact" class="contact-section">

    <div class="container">

        <div class="text-center mb-5">

            <h2>Contact Us</h2>

            <p>We're Here To Help You</p>

        </div>

        <div class="row">

            <div class="col-lg-6">

                <h4>Hospital Information</h4>

                <p>
                    <strong>Address:</strong><br>
                    HMS Hospital, Main Road, Raipur
                </p>

                <p>
                    <strong>Phone:</strong><br>
                    +91 9876543210
                </p>

                <p>
                    <strong>Email:</strong><br>
                    info@hmshospital.com
                </p>

            </div>

            <div class="col-lg-6">

                <form>

                    <input type="text"
                           class="form-control mb-3"
                           placeholder="Your Name">

                    <input type="email"
                           class="form-control mb-3"
                           placeholder="Email">

                    <textarea class="form-control mb-3"
                              rows="5"
                              placeholder="Message"></textarea>

                    <button class="btn btn-primary">
                        Send Message
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>
<br><br><br><br>

<hr>
<div class="container py-5">

    <div class="row text-center">

        <div class="col-md-4">
            <h3>👨‍⚕️ Expert Doctors</h3>
            <p>Highly qualified specialists.</p>
        </div>

        <div class="col-md-4">
            <h3>🏥 Modern Facilities</h3>
            <p>Advanced diagnostic equipment.</p>
        </div>

        <div class="col-md-4">
            <h3>🚑 Emergency Care</h3>
            <p>24×7 emergency services.</p>
        </div>

    </div>

</div>


<script>
var hospitalSlider = document.querySelector('#hospitalSlider');

new bootstrap.Carousel(hospitalSlider,{
    interval:5000,
    ride:'carousel',
    pause:false,
    wrap:true
});
</script>
<script>
$(document).ready(function(){

    $('.menu a').on('click', function(e){

        e.preventDefault();

        var target = $(this).attr('href');

        $('html, body').animate({
            scrollTop: $(target).offset().top - 80
        }, 800);

    });

});
</script>

<script>
    function readMoreBtn() {

         $("#moreInfo").slideToggle(800, function() {

        if($(this).is(":visible")){
            $("#readMoreBtn1").text("Read Less");
        } else {
            $("#readMoreBtn1").text("Read More");
        }

    });
//  $("#moreInfo").slideToggle(800);

//     let btn = $("#readMoreBtn1");

//     if(btn.text().trim() === "Read More"){
//         btn.text("Read Less");
//     } else {
//         btn.text("Read More");
//     }


        // $("#moreInfo").slideToggle(800);

        // if($("#readMoreBtn1").text() == "Read More"){
        //     $("#readMoreBtn1").text("Read Less");
        // }else{
        //     $("#readMoreBtn1").text("Read More");
        // }
    }

</script>