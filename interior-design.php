<?php include 'includes/header.php'; ?>
<style>
    /* Basic Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

.services-section {
  padding: 60px 20px;
  background: #f8f8f8;
  font-family: 'Poppins', sans-serif;
}

.section-title {
  text-align: center;
  font-size: 32px;
  font-weight: 600;
  margin-bottom: 10px;
}

.tagline {
  text-align: center;
  font-size: 18px;
  font-style: italic;
  color: #666;
  margin-bottom: 20px;
}

.intro {
  max-width: 800px;
  margin: 0 auto 40px;
  text-align: center;
  font-size: 16px;
  color: #444;
}

.card-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
}

.service-card {
  background: #fff;
  border-radius: 10px;
  padding: 25px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
  transition: transform 0.3s ease;
}

.service-card:hover {
  transform: translateY(-5px);
}

.service-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 10px;
  margin-bottom: 15px;
}

.service-card h3 {
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 10px;
}

.service-card p {
  font-size: 15px;
  color: #666;
  margin-bottom: 15px;
}

.read-more {
  display: inline-block;
  background: red;
  color: #fff;
  padding: 10px 20px;
  border-radius: 50px;
  text-decoration: none;
  font-size: 14px;
  transition: background 0.3s;
}

.read-more i {
  margin-left: 8px;
}

.read-more:hover {
  background: #c30000;
}


/***********************civil interior************************ */
.img-holder {
    height: 300px;              /* Set fixed height for consistency */
    overflow: hidden;           /* Hide overflowed parts */
}

.img-holder img {
    width: 100%;                /* Make image fill container width */
    height: 100%;               /* Make image fill container height */
    object-fit: cover;          /* Maintain aspect ratio and crop if needed */
    display: block;
}
@media screen and (max-width: 768px) {
    .img-holder {
        height: 300px;
    }
}

@media screen and (max-width: 480px) {
    .img-holder {
        height: 180px;
    }
}

</style>
<!--Start breadcrumb area-->     
<section class="breadcrumb-area" style="background-image: url(images/breadcrumb/breadcrumb-bg.jpg);">
	<div class="container-fluid text-center">
		<h1> Interior Design</h1>
		<div class="breadcrumb-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="left pull-left">
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i></li>
                                <li><a href="interior-design.php"> Interior Design</li>
                            </ul>    
                        </div>
                        <div class="right pull-right">
                            <a href="tel:+91 98198 63899"><i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>Get in touch</a>
                        </div>    
                    </div>
                </div>
            </div>
		</div>
	</div>
</section>
<!--End breadcrumb area--> 


<!--Start design desc area-->
<section class="design-desc-area">
    <div class="container" >
        <div class="row">
            <div class="col-md-12">
                <div class="tab-manu " >
                    <ul class="tab-manu-items text-center" role="tablist">
                        <li class="single-item" data-tab-name="resid">
                            <a href="#resid" aria-controls="resid" role="tab" data-toggle="tab" class="clearfix">
                               Space Planning & Concept Design
                            </a>
                        </li>
                        <li class="single-item active" data-tab-name="commer">
                            <a href="#commer" aria-controls="commer" role="tab" data-toggle="tab" class="clearfix">
                               Civil Work
                            </a>
                        </li>
                        <li class="single-item" data-tab-name="corp">
                            <a href="#corp" aria-controls="corp" role="tab" data-toggle="tab" class="clearfix">
                                Modular & Custom Furniture
                            </a>
                        </li>
                        <li class="single-item" data-tab-name="hospi">
                            <a href="#hospi" aria-controls="hospi" role="tab" data-toggle="tab" class="clearfix">
                               False Ceiling & POP Work
                            </a>
                        </li>
                        <li class="single-item" data-tab-name="resta">
                            <a href="#resta" aria-controls="resta" role="tab" data-toggle="tab" class="clearfix">
                                 Electrical & Lighting Setup

                            </a>
                        </li>
                        <li class="single-item" data-tab-name="indus">
                            <a href="#indus" aria-controls="indus" role="tab" data-toggle="tab" class="clearfix">
                                Soft Furnishings & Decor

                            </a>
                        </li>                       
                    </ul>    
                </div>
                <div class="tab-content">
                    <!--Start single tab content-->
                    <div class="tab-pane fade in" id="resid">
                        <div class="inner-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <!--Start design single carousel-->
                                    <div id="design-single-carousel" class="carousel slide" data-ride="carousel">
                                        <ol class="carousel-indicators">
                                    <li data-target="#design-single-carousel" data-slide-to="0" class="active"></li>
                                    <li data-target="#design-single-carousel" data-slide-to="1"></li>
                                    <li data-target="#design-single-carousel" data-slide-to="2"></li>
                                        </ol>
                                        <div class="carousel-inner" role="listbox">
                                            <div class="item active">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/services/service-single/design-1.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/services/service-single/design-2.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/services/service-single/design-3.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--End design single carousel-->
                                </div>
                                <div class="col-md-6">
                                    <!--Start text-holder-->
                                   <div class="text-holder">
  <div class="sec-title-two">
    <h3>Space Planning & Concept Design</h3>
  </div>
  <div class="text">
    <p>Our approach to space planning begins with a deep understanding of your needs, lifestyle, and space constraints. We translate these insights into efficient layouts that maximize both function and flow.</p>
    <p>Using advanced 2D layouts and immersive 3D visualization, we help you see your dream space clearly before any construction begins—so you can make confident decisions with zero guesswork.</p>
  </div>
  <div class="caption-box">
    <h3>Visualize every corner before execution and customize your interiors with clarity and confidence.</h3>
  </div>
  <div class="botton-text-box">
    <p>From smart zoning to seamless furniture arrangements, we ensure your home feels spacious, intuitive, and uniquely yours.</p>
  </div>
</div>

                                    <!--End text-holder-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End single tab content-->
                    <!--Start single tab content-->
                    <div class="tab-pane fade in active" id="commer">
                        <div class="inner-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <!--Start design single carousel-->
                                    <div id="design-single-carousel-0" class="carousel slide" data-ride="carousel">
                                        <ol class="carousel-indicators">
                                            <li data-target="#design-single-carousel-0" data-slide-to="0" class="active-1"></li>
                                            <li data-target="#design-single-carousel-0" data-slide-to="1"></li>
                                            <li data-target="#design-single-carousel-0" data-slide-to="2"></li>
                                        </ol>
                                        <div class="carousel-inner" role="listbox">
                                            <div class="item active">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/int1.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/int2.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/int3.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--End design single carousel-->
                                </div>
                                <div class="col-md-6">
                                    <!--Start text-holder-->
                                    <div class="text-holder">
  <div class="sec-title-two">
    <h3>Civil Work</h3>
  </div>
  <div class="text">
    <p>Our expert civil team ensures your interior project has a rock-solid foundation—literally. From wall breaking to structural changes, we handle every technical detail with precision and safety in mind.</p>
    <p>Whether it's plumbing, tiling, masonry, or flooring, we integrate civil works seamlessly into your interior plan to ensure long-lasting results and aesthetic alignment.</p>
  </div>
  <div class="caption-box">
    <h3>Reliable execution of essential groundwork that supports beautiful, functional design from the inside out.</h3>
  </div>
  <div class="botton-text-box">
    <p>From start to finish, we deliver durable craftsmanship and hassle-free site coordination so you can focus on your dream space, not the dust.</p>
  </div>
</div>

                                    <!--End text-holder-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End single tab content-->
                    <!--Start single tab content-->
                    <div class="tab-pane fade in" id="corp">
                        <div class="inner-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <!--Start design single carousel-->
                                    <div id="design-single-carousel-1" class="carousel slide" data-ride="carousel">
                                        <ol class="carousel-indicators">
                                            <li data-target="#design-single-carousel-1" data-slide-to="0" class="active"></li>
                                            <li data-target="#design-single-carousel-1" data-slide-to="1"></li>
                                            <li data-target="#design-single-carousel-1" data-slide-to="2"></li>
                                        </ol>
                                        <div class="carousel-inner" role="listbox">
                                            <div class="item active">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/cin1.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/cin2.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/cin3.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--End design single carousel-->
                                </div>
                                <div class="col-md-6">
                                    <!--Start text-holder-->
                                    <div class="text-holder">
  <div class="sec-title-two">
    <h3>Modular & Custom Furniture</h3>
  </div>
  <div class="text">
    <p>We design and build modular and custom furniture tailored to your space, lifestyle, and functionality needs. Every piece is crafted with precision to fit your interiors perfectly and elevate both comfort and style.</p>
    <p>From sleek modular kitchens to spacious wardrobes and entertainment units, our furniture solutions are practical, ergonomic, and aesthetically aligned with your vision.</p>
  </div>
  <div class="caption-box">
    <h3>Get furniture that feels built-in — because it is. Perfectly planned, seamlessly installed, and made to last.</h3>
  </div>
  <div class="botton-text-box">
    <p>Enjoy high-quality materials, flawless finishes, and on-site fittings — all executed with attention to detail and your satisfaction at the core.</p>
  </div>
</div>

                                    <!--End text-holder-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End single tab content-->
                    <!--Start single tab content-->
                    <div class="tab-pane fade in" id="hospi">
                        <div class="inner-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <!--Start design single carousel-->
                                    <div id="design-single-carousel-2" class="carousel slide" data-ride="carousel">
                                        <ol class="carousel-indicators">
                                            <li data-target="#design-single-carousel-2" data-slide-to="0" class="active"></li>
                                            <li data-target="#design-single-carousel-2" data-slide-to="1"></li>
                                            <li data-target="#design-single-carousel-2" data-slide-to="2"></li>
                                        </ol>
                                        <div class="carousel-inner" role="listbox">
                                            <div class="item active">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/md1.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/md2.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/md3.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--End design single carousel-->
                                </div>
                                <div class="col-md-6">
                                    <!--Start text-holder-->
                                   <div class="text-holder">
  <div class="sec-title-two">
    <h3>False Ceiling & POP Work</h3>
  </div>
  <div class="text">
    <p>We specialize in creating elegant and functional false ceilings that elevate the overall ambiance of your space. Whether it’s contemporary, classic, or minimal, our designs are customized to match your style and vision.</p>
    <p>From mood lighting to cove lighting and integrated acoustic solutions, our POP work enhances both visual appeal and practical comfort — ensuring your ceilings do more than just cover the top.</p>
  </div>
  <div class="caption-box">
    <h3>Transform your ceiling into a design statement that complements lighting, acoustics, and space aesthetics.</h3>
  </div>
  <div class="botton-text-box">
    <p>We use high-quality materials and precision installation techniques to deliver seamless, durable ceiling finishes with flawless results.</p>
  </div>
</div>

                                    <!--End text-holder-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End single tab content-->
                    <!--Start single tab content-->
                    <div class="tab-pane fade in" id="resta">
                        <div class="inner-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <!--Start design single carousel-->
                                    <div id="design-single-carousel-3" class="carousel slide" data-ride="carousel">
                                        <ol class="carousel-indicators">
                                            <li data-target="#design-single-carousel-3" data-slide-to="0" class="active"></li>
                                            <li data-target="#design-single-carousel-3" data-slide-to="1"></li>
                                            <li data-target="#design-single-carousel-3" data-slide-to="2"></li>
                                        </ol>
                                        <div class="carousel-inner" role="listbox">
                                            <div class="item active">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/fc1.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/fc2.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/fc3.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--End design single carousel-->
                                </div>
                                <div class="col-md-6">
                                    <!--Start text-holder-->
                                    <div class="text-holder">
  <div class="sec-title-two">
    <h3>Electrical & Lighting Setup</h3>
  </div>
  <div class="text">
    <p>We design and execute electrical layouts that combine safety, functionality, and elegance. Our expert team ensures efficient wiring solutions that comply with safety standards and blend seamlessly into your interiors.</p>
    <p>From ambient mood lighting to energy-efficient smart lighting systems, every corner is thoughtfully illuminated to enhance usability, atmosphere, and energy savings.</p>
  </div>
  <div class="caption-box">
    <h3>Experience the perfect balance of illumination and innovation — where aesthetics meet safe engineering.</h3>
  </div>
  <div class="botton-text-box">
    <p>Whether for homes or workspaces, our lighting and electrical setups are planned for comfort, control, and long-term peace of mind.</p>
  </div>
</div>

                                    <!--End text-holder-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End single tab content-->
                    <!--Start single tab content-->
                    <div class="tab-pane fade in" id="indus">
                        <div class="inner-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <!--Start design single carousel-->
                                    <div id="design-single-carousel-4" class="carousel slide" data-ride="carousel">
                                        <ol class="carousel-indicators">
                                            <li data-target="#design-single-carousel-4" data-slide-to="0" class="active"></li>
                                            <li data-target="#design-single-carousel-4" data-slide-to="1"></li>
                                            <li data-target="#design-single-carousel-4" data-slide-to="2"></li>
                                        </ol>
                                        <div class="carousel-inner" role="listbox">
                                            <div class="item active">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/ec1.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/ec2.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="single-item">
                                                    <div class="img-holder">
                                                        <img src="images/about/ec3.jpg" alt="Awesome Image">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--End design single carousel-->
                                </div>
                                <div class="col-md-6">
                                    <!--Start text-holder-->
                                   <div class="text-holder">
  <div class="sec-title-two">
    <h3>Soft Furnishings & Décor</h3>
  </div>
  <div class="text">
    <p>Bring warmth, texture, and personality to your interiors with our curated soft furnishings and décor solutions. We help you layer your space with elegant curtains, upholstered headboards, rugs, cushions, and more.</p>
    <p>Whether you're styling a bedroom, living area, or commercial space, we ensure every detail — from wall art to decor accessories — reflects your taste and completes the design story.</p>
  </div>
  <div class="caption-box">
    <h3>Turn a well-designed space into a truly lived-in, inviting environment with our finishing design touches.</h3>
  </div>
  <div class="botton-text-box">
    <p>We handpick materials, colors, and accents to match your interior palette and deliver a cohesive, elegant look that feels truly yours.</p>
  </div>
</div>

                                    <!--End text-holder-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End single tab content-->
                </div>
            </div>
        </div>
    </div>
</section>
<!--End design desc area-->

<!--Start service v2 area-->
<section class="service-v2-area">
    <div class="container">
        <div class="row">
            <!--Start single item-->
            <div class="col-md-4">
                <div class="single-item">
                    <div class="img-holder">
                        <img src="images/services/service-single/service-1.jpg" alt="Awesome Image">
                        <div class="overlay">
                            <div class="box">
                                <div class="content">
                                    <a href="contact.php">Free Quote</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-holder">
                        <div class="top">
                            <div class="icon-holder">
                                <span class="flaticon-drawing"></span>
                            </div>
                            <div class="title-holder">
                                <h3>For New Design</h3>
                            </div>
                        </div>
                        <div class="text">
                            <p>Explore a wide range of curated design concepts or request a custom layout tailored specifically to your needs and space.</p>

<span>*We handle everything from initial planning to final execution with complete accountability.</span>

                        </div>
                    </div>
                </div>
            </div>
            <!--End single item-->
            <!--Start single item-->
            <div class="col-md-4">
                <div class="single-item">
                    <div class="img-holder">
                        <img src="images/services/service-single/service-2.jpg" alt="Awesome Image">
                        <div class="overlay">
                            <div class="box">
                                <div class="content">
                                    <a href="contact.php">Free Quote</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-holder">
                        <div class="top">
                            <div class="icon-holder">
                                <span class="flaticon-internet"></span>
                            </div>
                            <div class="title-holder">
                                <h3>For Build a Project</h3>
                            </div>
                        </div>
                        <div class="text">
                            <p>Once confirmed, our expert design team will deliver a tailored solution that exceeds your expectations in both style and function.</p>
<span>*We manage the entire process — from concept to flawless completion.</span>

                        </div>
                    </div>
                </div>
            </div>
            <!--End single item-->
            <!--Start single item-->
            <div class="col-md-4">
                <div class="single-item">
                    <div class="img-holder">
                        <img src="images/services/service-single/service-3.jpg" alt="Awesome Image">
                        <div class="overlay">
                            <div class="box">
                                <div class="content">
                                    <a href="contact.php">Free Quote</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-holder">
                        <div class="top">
                            <div class="icon-holder">
                                <span class="flaticon-construction"></span>
                            </div>
                            <div class="title-holder">
                                <h3>For Renovation Work</h3>
                            </div>
                        </div>
                        <div class="text">
                           <p>We also undertake renovation projects, delivering quality transformations that align with your vision — efficiently and cost-effectively.</p>
<span>*From demolition to final detailing, we ensure seamless execution with complete responsibility.</span>
       </div>
                    </div>
                </div>
            </div>
            <!--End single item-->
        </div>
    </div>    
</section>
<!--End service v2 area-->



<!--Start Appoinment area--> 
<section class="appoinment-area" style="background-image:url(images/resources/appoiment-bg.jpg);">
    <div class="container">
        <div class="sec-title pull-left">
            <h2>Commercial <span>Appoinment</span></h2>
            <span class="decor"></span>
        </div>
        <div class="row">
            <div class="col-md-9">
                <form action="ap-sendmail.php" method="post">
                    <div class="row">
                        <div class="col-md-4">
                            <!--Start single field item-->
                            <div class="single-field-item">
                                <div class="field-label">
                                    <p>Name*</p>
                                </div>
                                <input type="text" name="name" placeholder="">
                            </div>
                            <!--End single field item-->
                            <!--Start single field item-->
                            <div class="single-field-item">
                                <div class="field-label">
                                    <p>Service*</p>
                                </div>
                                <select class="selectmenu">
                                    <option selected="selected">Glass Films</option>
                                    <option>Window Blinds & Curtains</option>
                                    <option>Flooring & Carpets</option>
                                     <option>wallpapers</option>
                                      <option>Furnishings </option>
                                       <option>Modular Furniture</option>
                                </select>
                            </div>
                            <!--End single field item--> 
                        </div>
                        <div class="col-md-4">
                            <!--Start single field item-->
                            <div class="single-field-item">
                                <div class="field-label">
                                    <p>Phone</p>
                                </div>
                                <input type="text" name="phone" placeholder="">
                            </div>
                            <!--End single field item-->
                            <!--Start single field item-->
                            <div class="single-field-item">
                                <div class="field-label">
                                    <p>Schedule Date</p>
                                </div>
                                <div class="input-box">
                                    <input type="text" name="date" placeholder="" id="datepicker">
                                    <div class="iocn-holder">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                            <!--End single field item--> 
                        </div>
                        <div class="col-md-4">
                            <!--Start single field item-->
                            <div class="single-field-item">
                                <div class="field-label">
                                    <p>Email*</p>
                                </div>
                                <input type="text" name="email" placeholder="">
                            </div>
                            <!--End single field item-->
                            <!--Start single field item-->
                            <div class="single-field-item">
                                <div class="field-label">
                                    <p>Schedule  Time</p>
                                </div>
                                <div class="input-box">
                                    <input type="text" name="time" placeholder="">
                                    <div class="iocn-holder">
                                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                            <!--End single field item--> 
                        </div>       
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <button type="submit">Fix an Appoinment</button>
                        </div>
                        <div class="col-md-8">
                            <p class="customercare"><span>*</span> Our customercare excutive will contact you within <span>24 hours</span> now onwards.</p>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-3">
                <div class="business-hours">
                    <h3><i class="fa fa-clock-o" aria-hidden="true"></i> Business Hours:</h3>
                    <ul>
                        <li class="mon-fri"><span>Monday - Friday</span> 9.00 - 18.00</li>
                        <li class="Satu"><span>Saturday</span> 9.00 - 16pm</li>
                        <li class="sund"><span>Sunday</span> Closed</li>
                    </ul>
                    <p>* Every 3rd Staurday and all govt<br>holidays are closed.</p>
                </div>
            </div>
        </div>
    </div>
</section>              
<!--End Appoinment area--> 
                  


      
  
<!--Start fact counter area-->
<div class="fact-counter-area">
    <div class="container">
        <div class="sec-title">
            <h2>Interesting Facts</h2>
            <span class="decor"></span>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="fact-counter-carousel">
    <div class="single-item">
        <p>Interior design is not just about aesthetics-it’s about optimizing space, function, and comfort to elevate everyday living.</p>
    </div>
    <div class="single-item">
        <p>Successful interior projects are built on collaboration-designers work closely with clients to reflect their personality and needs.</p>
    </div>
    <div class="single-item">
        <p>Every element, from lighting to layout, plays a key role in shaping the atmosphere and usability of a space.</p>
    </div>
</div>
  
            </div>
            <div class="col-md-8">
                <div class="row">
                    <!--Start single fact counter-->
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="single-fact-counter text-center">
                            <div class="box">
                                <h2><span class="timer" data-from="1" data-to="5000" data-speed="5000" data-refresh-interval="50">5000</span><i class="fa fa-plus" aria-hidden="true"></i></h2>
                                <div class="icon-holder">
                                    <span class="flaticon-internet"></span>
                                </div>
                            </div>
                            <div class="title">
                                <h3>Projects Worked</h3>
                            </div>
                        </div>
                    </div>
                    <!--End single fact counter-->
                    <!--Start single fact counter-->
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="single-fact-counter text-center">
                            <div class="box">
                                <h2><span class="timer" data-from="1" data-to="2450" data-speed="5000" data-refresh-interval="50">2450</span></h2>
                                <div class="icon-holder">
                                    <span class="flaticon-people-1"></span>
                                </div>
                            </div>
                            <div class="title">
                                <h3>Happy Clients</h3>
                            </div>
                        </div>
                    </div>
                    <!--End single fact counter-->
                    <!--Start single fact counter-->
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="single-fact-counter text-center">
                            <div class="box">
                                <h2><span class="timer" data-from="1" data-to="356" data-speed="5000" data-refresh-interval="50">356</span></h2>
                                <div class="icon-holder">
                                    <span class="flaticon-people"></span>
                                </div>
                            </div>
                            <div class="title">
                                <h3>Team Members</h3>
                            </div>
                        </div>
                    </div>
                    <!--End single fact counter-->
                    <!--Start single fact counter-->
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="single-fact-counter text-center">
                            <div class="box">
                                <h2><span class="timer" data-from="1" data-to="4874" data-speed="5000" data-refresh-interval="50">4874</span></h2>
                                <div class="icon-holder">
                                    <span class="flaticon-employee"></span>
                                </div>
                            </div>
                            <div class="title">
                                <h3>Hours of Work</h3>
                            </div>
                        </div>
                    </div>
                    <!--End single fact counter-->
                </div>                
            </div>
        </div>
    </div>
</div>
<!--End fact counter area-->

<?php include 'includes/footer.php'; ?>