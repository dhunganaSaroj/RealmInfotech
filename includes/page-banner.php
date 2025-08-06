<section class="page-banner-area bgc-black text-white rel z-1 overflow-hidden">
   <div class="container bordered-x py-100 rpt-100 rpb-120">
      <div class="banner-inner text-center px-xl-4 pt-60">
         <h2 class="page-title mb-20" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
            <?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Default Title'; ?>
         </h2>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center align-items-center" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1500"
               data-aos-offset="50">
               <li class="breadcrumb-item"><a href="index.html">Home</a></li>
               <li class="breadcrumb-item active">
                  <?php echo isset($pageTitleSub) ? htmlspecialchars($pageTitleSub) : 'Default Title'; ?>
               </li>
            </ol>
         </nav>
      </div>
   </div>

   <div class="page-banner-shapes">
      <span class="marquee-wrap">
         <span class="marquee-inner left">
            <span class="marquee-item">Web Design Agency</span>
         </span>
         <span class="marquee-inner left">
            <span class="marquee-item">Web Design Agency</span>
         </span>
         <span class="marquee-inner left">
            <span class="marquee-item">Web Design Agency</span>
         </span>
      </span>
   </div>
</section>