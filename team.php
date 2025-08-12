<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<!-- Page Banner Start -->
<?php
$pageTitle = "Meet The Team";
$pageTitleSub = "Our Team";
include('includes/page-banner.php');
?>
<!-- Page Banner End -->


<!-- About Area start -->
<section class="team-page-about-area rel z-1">
    <div class="container px-sm-0 bordered-x pt-60 rpt-60">
        <div class="row gap-50 align-items-center">
            <div class="col-lg-6 rmb-55" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                <div class="team-page-about-content me-xl-5">
                    <div class="section-title mb-35">
                        <h2>Most Experience For Digital Product and Web Design</h2>
                    </div>
                    <p>Web design agency, we specialize in creating visually stunning and highly functional websites that help businesses stand out in the digital world team talented designers and developers are passionate about crafting</p>
                    <ul class="list-style-two mt-30">
                        <li>Digital Product Design</li>
                        <li>SEO Optimization</li>
                        <li>Web Development</li>
                        <li>Mobile Apps Design</li>
                    </ul>
                    <a href="#team" class="theme-btn hover-primary mt-35" data-hover="Meet Our Experience Team">
                        <span>Meet Our Experience Team</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="50">
                <div class="image">
                    <img class="br-5" src="assets/images/counter/counter.jpg" alt="Team">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Area end -->


<!-- Team Area start -->
<section id="team" class="team-area-two">
    <div class="container bordered-x px-sm-0 pt-60 rpt-60">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="section-title text-center mb-50" data-aos="zoom-in" data-aos-duration="1500" data-aos-offset="50">
                    <span class="subtitle mt-10 mb-15">Meet Our Team</span>
                    <h2>Meet Our Experience Team Memeber</h2>
                </div>
            </div>
        </div>

        <?php include 'includes/team.php'; ?>

    </div>
</section>
<!-- Team Area end -->


<!-- CTA Area start -->
<section class="cta-area-two rel z-1">
    <div class="container px-sm-0 bordered-x py-60 rpy-60 ">
        <div class="py-60 rpy-70 bgc-lighter" style="background-image: url(assets/images/background/cta-bg-dots.png);">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-9 col-md-11 text-center" data-aos="zoom-in" data-aos-duration="1500" data-aos-offset="50">
                    <div class="section-title mx-xl-3 mb-30">
                        <h2>Get In Touch and start growing your startup today</h2>
                        <p>Have any questions? Don’t hesitate to contact us!</p>
                    </div>
                    <a href="contact.html" class="theme-btn hover-primary" data-hover="Get Started">
                        <span>Get Started</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- CTA Area end -->

<?php include 'includes/footer.php'; ?>
<?php include 'includes/foot.php'; ?>