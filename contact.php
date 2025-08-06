<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<!-- Page Banner Start -->
<?php
$pageTitle = "Contact Us";
$pageTitleSub = "Contact Us";
include('includes/page-banner.php');
?>
<!-- Page Banner End -->


<!-- Contact Form Area start -->
<section class="contact-form-area">
    <div class="container bordered-x px-sm-0 pt-60 pb-60 rpb-60">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="contact-info-part style-two rmb-55" data-aos="fade-right" data-aos-duration="1500"
                    data-aos-offset="50">
                    <div class="section-title mb-50">
                        <h2>Ready to get started? Fill out the form below, and we'll be in touch shortly</h2>
                    </div>
                    <img src="assets/images/contact/contact.jpg" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="contact-form style-three bgc-lighter z-1 rel">
                    <form id="contactForm" class="contactForm" name="contactForm" action="assets/php/form-process.php"
                        method="post" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                        <h3>Get In Touch</h3>
                        <p>Contact us today to schedule consultation to expert team</p>
                        <form action="">
                            <div class="row gap-20 mt-20">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="name">Full Name</label>
                                        <input type="text" id="name" name="name" class="form-control" placeholder="Fernando H. Cruz"
                                            value="" required data-error="Please enter your Name">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="email">Email Address</label>
                                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter email"
                                            value="" required data-error="Please enter your Email">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-sm-12 mb-25">
                                    <div class="form-group">
                                        <label for="subject">Subject</label>
                                        <select name="" id="">
                                            <option value="">Technical SEO Audits</option>
                                            <option value="">Keyword Research</option>
                                            <option value="">On-Page Optimization</option>
                                            <option value="">Link Building & Outreach</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="message">Message Us</label>
                                        <textarea name="message" id="message" class="form-control" rows="4" placeholder="write here"
                                            required data-error="Please enter your Message"></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group mb-0">
                                        <button type="submit" class="theme-btn" data-hover="Send Message">
                                            <span>Send Message</span>
                                        </button>
                                        <div id="msgSubmit" class="hidden"></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact Form Area end -->


<!-- Contact deatil Area atart -->
<section class="">
    <div class="container bordered-x  px-sm-0 pb-60 rpb-60">
        <div class=" contact-info-wrap  overflow-hidden pb-60">
            <h2 class="pb-40">US Office</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="row no-gap">
                        <div class="col-sm-6">
                            <div class="contact-info-item" data-aos="zoom-in" data-aos-duration="1500" data-aos-offset="50"
                                data-aos-delay="50">
                                <div class="icon"><i class="far fa-map-marker-alt"></i></div>
                                <div class="text">57 Main Street, d-block Melbourne, Australia</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="contact-info-item" data-aos="zoom-in" data-aos-duration="1500" data-aos-offset="50"
                                data-aos-delay="50">
                                <div class="icon"><i class="far fa-envelope"></i></div>
                                <div class="text">
                                    <a href="mailto:support@gmail.com">support@gmail.com</a><br>
                                    <a href="www.sayan.net" target="_blank">www.sayan.net</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="contact-info-item" data-aos="zoom-in" data-aos-duration="1500" data-aos-offset="50"
                                data-aos-delay="50">
                                <div class="icon"><i class="far fa-phone-volume"></i></div>
                                <div class="text">
                                    <a href="callto:+880(123)45688">+880 (123) 456 88</a><br>
                                    <a href="callto:+001(234)56897">+001 (234) 56897</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="contact-info-item" data-aos="zoom-in" data-aos-duration="1500" data-aos-offset="50"
                                data-aos-delay="50">
                                <div class="icon"><i class="far fa-clock"></i></div>
                                <div class="text">Monday - Friday <br>08:00am - 05:00pm</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="our-location" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d96777.16150026117!2d-74.00840582560909!3d40.71171357405996!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v1706508986625!5m2!1sen!2sbd"
                            style="border:0; width: 100%;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <div class=" contact-info-wrap  overflow-hidden">
            <h2 class="pb-40">Nepal Office</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="row no-gap">
                        <div class="col-sm-6">
                            <div class="contact-info-item" data-aos="zoom-in" data-aos-duration="1500" data-aos-offset="50"
                                data-aos-delay="50">
                                <div class="icon"><i class="far fa-map-marker-alt"></i></div>
                                <div class="text">57 Main Street, d-block Melbourne, Australia</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="contact-info-item" data-aos="zoom-in" data-aos-duration="1500" data-aos-offset="50"
                                data-aos-delay="50">
                                <div class="icon"><i class="far fa-envelope"></i></div>
                                <div class="text">
                                    <a href="mailto:support@gmail.com">support@gmail.com</a><br>
                                    <a href="www.sayan.net" target="_blank">www.sayan.net</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="contact-info-item" data-aos="zoom-in" data-aos-duration="1500" data-aos-offset="50"
                                data-aos-delay="50">
                                <div class="icon"><i class="far fa-phone-volume"></i></div>
                                <div class="text">
                                    <a href="callto:+880(123)45688">+880 (123) 456 88</a><br>
                                    <a href="callto:+001(234)56897">+001 (234) 56897</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="contact-info-item" data-aos="zoom-in" data-aos-duration="1500" data-aos-offset="50"
                                data-aos-delay="50">
                                <div class="icon"><i class="far fa-clock"></i></div>
                                <div class="text">Monday - Friday <br>08:00am - 05:00pm</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="our-location" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d96777.16150026117!2d-74.00840582560909!3d40.71171357405996!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v1706508986625!5m2!1sen!2sbd"
                            style="border:0; width: 100%;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact deatil Area end -->

<?php include 'includes/footer.php'; ?>
<?php include 'includes/foot.php'; ?>