<?php include 'includes/header.php'; ?>
<style>
  /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', Arial, sans-serif;
        }
        
        body {
            background-color: #f9f9f7;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* Header */
        .breadcrumb {
            padding: 15px 0;
            font-size: 13px;
            color: #666;
        }
        
        .breadcrumb a {
            color: #333;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .breadcrumb a:hover {
            color: #d5ac63;
        }
        
        .breadcrumb span {
            margin: 0 5px;
            color: #999;
        }
        
        .page-header {
            margin: 20px 0 30px;
        }
        
        .page-header h1 {
            font-size: 28px;
            font-weight: 600;
            color: #222;
            margin-bottom: 10px;
        }
        
        .page-header p {
            color: #666;
            max-width: 800px;
        }
        
        /* Main Layout */
        .main-content {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
        }
        
        /* Filter Section */
        .filter-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        
        .filter-group {
            margin-bottom: 25px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
        }
        
        .filter-group:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .filter-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #222;
            display: flex;
            justify-content: space-between;
            cursor: pointer;
        }
        
        .filter-options {
            list-style: none;
        }
        
        .filter-option {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }
        
        .filter-option input {
            margin-right: 12px;
            width: 16px;
            height: 16px;
            accent-color: #d5ac63;
        }
        
        .filter-option label {
            cursor: pointer;
            font-size: 14px;
          
        }
        .filter-options a {
  color: #000; /* Black by default */
  text-decoration: none;
  transition: color 0.3s ease;
}

.filter-options a:hover {
  color: #b66e2e; /* Brown on hover */
}

        
        .color-swatch {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 10px;
            display: inline-block;
            border: 1px solid #eee;
        }
        
        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .product-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #d5ac63;
            color: white;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            z-index: 1;
        }
        
        .product-image {
            height: 280px;
            background: #f5f5f5;
            position: relative;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .product-actions {
            position: absolute;
            bottom: 15px;
            right: 15px;
            display: flex;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .product-card:hover .product-actions {
            opacity: 1;
        }
        
        .action-btn {
            width: 36px;
            height: 36px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .action-btn:hover {
            background: #d5ac63;
            color: white;
        }
        
        .product-details {
            padding: 20px;
        }
        
        .product-title {
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #222;
        }
        
        .product-collection {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        
        .product-price {
            font-size: 18px;
            font-weight: 600;
            color: #222;
        }
        
        .product-unit {
            font-size: 14px;
            color: #999;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .filter-section {
                position: static;
                margin-bottom: 30px;
            }
        }
        
        @media (max-width: 576px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
        }
/****************wallpaper section styles****************/
        .wallpaper-section {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 40px;
  max-width: 1200px;
  margin: 0 auto;
}

.wallpaper-text {
  flex: 1 1 500px;
}

.wallpaper-text h1 {
  font-size: 36px;
  line-height: 1.3;
  margin-bottom: 20px;
}

.wallpaper-text p {
  font-size: 16px;
  line-height: 1.7;
  margin-bottom: 20px;
  color: #444;
}

.wallpaper-text .highlights {
  font-size: 15px;
  color: #5a5a5a;
}

.wallpaper-image {
  flex: 1 1 500px;
}

.wallpaper-image img {
  width: 100%;
  border-radius: 20px;
  display: block;
}

@media (max-width: 768px) {
  .wallpaper-section {
    flex-direction: column;
  }

  .wallpaper-text h1 {
    font-size: 28px;
  }

  .wallpaper-text p,
  .wallpaper-text .highlights {
    font-size: 15px;
  }
}
/*************************************************/
.wallpaper-section {
  display: none; /* Hidden by default */
  background: #f9f9f9;
  padding: 40px 20px;
  margin-top: 30px;
  border-top: 2px solid #ccc;
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: center;
}

.wallpaper-text {
  flex: 1 1 50%;
  padding-right: 20px;
}

.wallpaper-text h1 {
  font-size: 28px;
  color: #333;
  margin-bottom: 20px;
}

.wallpaper-text p {
  font-size: 16px;
  color: #555;
  line-height: 1.6;
}

.wallpaper-text .highlights {
  margin-top: 15px;
  font-weight: bold;
  color: #444;
}

.wallpaper-image {
  flex: 1 1 45%;
  text-align: center;
}

.wallpaper-image img {
  max-width: 100%;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}
/*************************************************/

.shop-container {
  display: flex;
  gap: 40px;
  flex-wrap: wrap;
  padding-left: 40px;
}

/* Sidebar Filter */
.filter-sidebar {
  flex: 0 0 200px;
}

.filter-sidebar h3 {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 20px;
  
}

.filter-group {
  margin-bottom: 30px;
}

.filter-group summary {
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  margin-bottom: 10px;
  padding: 5px 0;
  position: relative;
}

/* Remove default arrow */
summary::-webkit-details-marker {
  display: none;
}

/* Custom arrow */
summary::after {
  content: "▼";
  float: right;
  font-size: 12px;
  margin-left: 10px;
}

/* When open, show ▲ */
details[open] > summary::after {
  content: "▲";
}

.filter-group details {
  border-bottom: 1px solid #ddd;
  padding-bottom: 10px;
}

/* Product Grid */
.product-grid {
  flex: 1;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 30px;
}

.product-card {
  text-align: center;
}

.product-card img {
  width: 100%;
  border-radius: 15px;
  object-fit: cover;
}

.product-card h4 {
  font-size: 17px;
  font-weight: normal;
  margin-top: 10px;
}

.product-card p {
  font-size: 15px;
  margin: 4px 0;
  color: #555;
}

@media (max-width: 768px) {
  .shop-container {
    flex-direction: column;
  }

  .filter-sidebar {
    flex: 1 1 100%;
  }

  .product-grid {
    grid-template-columns: 1fr;
  }
}


/* Reset default checkbox */
input[type="checkbox"] {
  appearance: none;
  -webkit-appearance: none;
  background-color: #fff;
  margin-right: 10px;
  font: inherit;
  color: #333;
  width: 18px;
  height: 18px;
  border: 1.8px solid #888;
  border-radius: 4px;
  display: inline-block;
  vertical-align: middle;
  position: relative;
  cursor: pointer;
  transition: all 0.2s ease;
}

/* Checked style */
input[type="checkbox"]:checked {
  background-color: #222;
  border-color: #222;
}

/* Checkmark (custom tick) */
input[type="checkbox"]::after {
  content: '';
  position: absolute;
  top: 3px;
  left: 6px;
  width: 4px;
  height: 9px;
  border: solid #fff;
  border-width: 0 2px 2px 0;
  opacity: 0;
  transform: rotate(45deg);
  transition: opacity 0.2s ease;
}

input[type="checkbox"]:checked::after {
  opacity: 1;
}

/* Label styling */
label {
  font-size: 15px;
  color: #333;
  display: flex;
  align-items: center;
  cursor: pointer;
  padding: 4px 0;
}

/************************CTA *****************************/

/* Product Grid Styles */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px;
}

/* Product Card Styles */
.product-card {
    border: 1px solid #eee;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.3s ease;
    margin-bottom: 20px;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.product-image {
    position: relative;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.3s ease;
}

.product-image:hover img {
    transform: scale(1.05);
}

.product-actions {
    position: absolute;
    top: 10px;
    right: 10px;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.action-btn {
    width: 30px;
    height: 30px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    color: #333;
}

.action-btn:hover {
    background: #f8f9fa;
    color: #007bff;
}

.product-details {
    padding: 15px;
}

.product-title {
    font-weight: bold;
    margin-bottom: 5px;
    color: #333;
    font-size: 16px;
    min-height: 40px;
}

.product-price {
    font-size: 18px;
    color: #e63946;
    margin-bottom: 10px;
}

.product-unit {
    font-size: 14px;
    color: #666;
}

.view-details-btn {
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.view-details-btn:hover {
    background-color: #0069d9;
}

/* Popup Styles */
.product-popup {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.popup-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
}

.popup-content {
    position: relative;
    background: white;
    width: 90%;
    max-width: 900px;
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 8px;
    display: flex;
    flex-wrap: wrap;
    z-index: 1;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}

.popup-close {
    position: absolute;
    top: 15px;
    right: 15px;
    font-size: 24px;
    cursor: pointer;
    color: #666;
    z-index: 2;
}

.product-popup-image {
    flex: 1;
    min-width: 300px;
    padding: 15px;
}

.product-popup-image img {
    width: 100%;
    height: auto;
    border-radius: 4px;
}

.product-popup-details {
    flex: 1;
    min-width: 300px;
    padding: 15px;
}

.product-popup-details h3 {
    margin-top: 0;
    color: #333;
    font-size: 24px;
    margin-bottom: 10px;
}

/* Tab Styles */
.popup-tabs {
    display: flex;
    border-bottom: 1px solid #ddd;
    margin: 20px 0;
}

.tab-btn {
    padding: 10px 15px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 16px;
    color: #666;
    position: relative;
    margin-right: 5px;
}

.tab-btn.active {
    color: #000;
    font-weight: bold;
}

.tab-btn.active::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 2px;
    background-color: #007bff;
}

.tab-content {
    display: none;
    padding: 10px 0;
    min-height: 100px;
}

.tab-content.active {
    display: block;
}

/* Review Styles */
.review {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.review-author {
    font-weight: bold;
    margin-bottom: 5px;
}

.review-rating {
    color: #ffc107;
    margin-bottom: 5px;
}

.review-text {
    color: #555;
}

/* Measurement Table */
.measurement-table {
    width: 100%;
    border-collapse: collapse;
}

.measurement-table th, .measurement-table td {
    padding: 8px 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.measurement-table th {
    background-color: #f8f9fa;
}

/* CTA Buttons */
.popup-cta {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.cta-btn {
    flex: 1;
    min-width: 120px;
    padding: 12px;
    text-align: center;
    border-radius: 4px;
    color: white;
    text-decoration: none;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: opacity 0.3s ease;
}

.cta-btn:hover {
    opacity: 0.9;
}

.email-btn {
    background-color: #dc3545;
}

.whatsapp-btn {
    background-color: #25D366;
}

.call-btn {
    background-color: #007bff;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .popup-content {
        flex-direction: column;
    }
    
    .product-popup-image, .product-popup-details {
        min-width: 100%;
    }
    
    .cta-btn {
        min-width: 100%;
        margin-bottom: 10px;
    }
    
    .product-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    }
}

/* Font Awesome Icons (if not already loaded) */
.fas, .far, .fab {
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
}

/* Product Grid with 4 cards per row */
.product-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* 4 columns */
    gap: 20px;
    padding: 20px;
    max-width: 1400px; /* Adjust as needed */
    margin: 0 auto;
}

/* Product Card Styles (same as before) */
.product-card {
    border: 1px solid #eee;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.3s ease;
    background: white;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.product-image {
    position: relative;
    overflow: hidden;
    height: 200px; /* Adjust height as needed */
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

/* Other styles remain the same as previous CSS */

/* Responsive adjustments */
@media (max-width: 1200px) {
    .product-grid {
        grid-template-columns: repeat(3, 1fr); /* 3 columns on smaller screens */
    }
}

@media (max-width: 768px) {
    .product-grid {
        grid-template-columns: repeat(2, 1fr); /* 2 columns on tablets */
    }
}

@media (max-width: 480px) {
    .product-grid {
        grid-template-columns: 1fr; /* 1 column on mobile */
    }
    
    .product-image {
        height: 180px;
    }
}
    </style>

<!--Start breadcrumb area-->     
<section class="breadcrumb-area" style="background-image: url(images/breadcrumb/breadcrumb-bg.jpg);">
	<div class="container-fluid text-center">
		<h1> modular kitchens</h1>
		<div class="breadcrumb-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="left pull-left">
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i></li>
                               <li><a href="modular-furniture.php"> Modular Furniture</a> </li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i></li>
                                 <li><a href="modular-kitchens.php">modular Kitchens</a></li>
                            </ul>      
                        </div>
                        <div class="right pull-right">
                            <a href="#"><i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>Get a Quote</a>
                        </div>    
                    </div>
                </div>
            </div>
		</div>
	</div>
</section>
<!--End breadcrumb area--> 
<!--Start modular kitchen area-->
<section class="sleek-section">
    <h1>Sleek Kitchens</h1>
    <h2>A Legacy of Craftsmanship & Commitment</h2>
    <p>
      Crafting homes and dreams for over three decades. Sleek has transformed more than 3 lakh spaces and lifestyle for more than lakhs of Indians. 
      With 300+ Exclusive Kitchen Studios offering over 2000+ finishes, 1000+ Accessories & Hardware, Sleek offer the best design-to-execution 
      service, all curated and committed with Asian Paints values. Beyond kitchens, we now offer wardrobes and fitted furniture as well.
    </p>

    <div class="features">
      <div class="feature-box">
        <img src="images\kitchen\image-2.png" alt="Best material quality">
        <p>Best material<br>quality</p>
      </div>
      <div class="feature-box">
        <img src="images/kitchen/image-3.png" alt="Tough and long-lasting">
        <p>Tough and<br>long-lasting</p>
      </div>
     
      <div class="feature-box">
        <img src="images/kitchen/image-5.png" alt="Trusted by 300k+ customers">
        <p>Trusted by 300k+<br>customers</p>
      </div>
      <div class="feature-box">
        <img src="images/kitchen/Image-7.png" alt="Best designs by expert designers">
        <p>Best designs by<br>expert designers</p>
      </div>
      <div class="feature-box">
        <img src="images/kitchen/image-8.png" alt="Professional installation & service">
        <p>Professional<br>installation & service</p>
      </div>
      
    </div>
  </section>
<!--End modular kitchen area-->

<!--Start  kitchen design idea-->
 <section class="section">
    <h2>Design ideas for your dream kitchen</h2>
    <p>Explore our latest Design Collections & Trends. Book your free consultation now, personalised designs for every Indian needs.</p>

    <div class="scroll-wrapper">
      <div class="card-container" id="scrollCards">
        <div class="card">
          <img src="images/kitchen/image (1).jpg" alt="Kitchen Design 1" />
          <div class="card-content">
            <p>White and brown I-shaped modular kitchen with acrylic cabinets and terrazzo backsplash</p>
            <a href="#" class="btn">Book Free Site Visit</a>
          </div>
        </div>

        <div class="card">
          <img src="images/kitchen/image (2).jpg" alt="Kitchen Design 2" />
          <div class="card-content">
            <p>White and pink U-shaped kitchen with acrylic modular cabinets</p>
            <a href="#" class="btn">Book Free Site Visit</a>
          </div>
        </div>

        <div class="card">
          <img src="images/kitchen/image (3).jpg" alt="Kitchen Design 3" />
          <div class="card-content">
            <p>Minimalistic crest collection by sleek kitchen with concealed chimney</p>
            <a href="#" class="btn">Book Free Site Visit</a>
          </div>
        </div>

        <div class="card">
          <img src="images/kitchen/image (4).jpg" alt="Kitchen Design 4" />
          <div class="card-content">
            <p>Yellow and white high-gloss modular kitchen with glass cabinets</p>
            <a href="#" class="btn">Book Free Site Visit</a>
          </div>
        </div>

         <div class="card">
          <img src="images/kitchen/image.jpg" alt="Kitchen Design 3" />
          <div class="card-content">
            <p>Minimalistic crest collection by sleek kitchen with concealed chimney</p>
            <a href="#" class="btn">Book Free Site Visit</a>
          </div>
        </div>

         <div class="card">
          <img src="images/kitchen/image (3).jpg" alt="Kitchen Design 3" />
          <div class="card-content">
            <p>Minimalistic crest collection by sleek kitchen with concealed chimney</p>
            <a href="#" class="btn">Book Free Site Visit</a>
          </div>
        </div>
      </div>

      <div class="scroll-buttons">
        <button onclick="scrollCards(-1)">&#8592; </button>
        <button onclick="scrollCards(1)"> &#8594;</button>
      </div>
    </div>
  </section>
<!--End kitchen design idea-->
<!-------Start process section------>
<section class="process-section">
  <h4>Process</h4>
  <h2>Visualise with us. Here’s how</h2>

  <div class="process-steps">
    <div class="process-step">
      <div class="">
        <img src="images/kitchen/k1.png" alt="Book Consultation">
      </div>
      <div class="step-title">Book Your Free Consultation.</div>
      <div class="step-desc">
        Discuss with our experts on your requirements, layouts and best personalised design options.
      </div>
    </div>

    <div class="process-step">
      <div class="">
        <img src="images/kitchen/k2.png" alt="Display Studio">
      </div>
      <div class="step-title">Visit our Display studio.</div>
      <div class="step-desc">
        Explore the world of modular designs, materials and customize as per your need.
      </div>
    </div>

    <div class="process-step">
      <div class="">
        <img src="images/kitchen/k3.png" alt="Schedule Site Visit">
      </div>
      <div class="step-title">Schedule the Site Visit</div>
      <div class="step-desc">
        Get an exclusive site visit by our design experts to measure & manifest your designs.
      </div>
    </div>

    <div class="process-step">
      <div class="">
        <img src="images/kitchen/k4.png" alt="Choose Design">
      </div>
      <div class="step-title">Choose the best.</div>
      <div class="step-desc">
        Select your desired materials and finishes from our extensive library.
      </div>
    </div>

    <div class="process-step">
      <div class="">
        <img src="images/kitchen/k5.png" alt="Book your dream">
      </div>
      <div class="step-title">Book your dream!</div>
      <div class="step-desc">
        Book your designs, get it manufactured and installed by professionals with no hassle!
      </div>
    </div>
  </div>
</section>
<!--End process section-->
<!--================Kitchen Calculator Section==================-->
 <div class="calculator-section">
    <img src="images/kitchen/kitchen-cal.png" alt="Modern Kitchen Image">
    <div class="calculator-content">
      <h2>Shringar Kitchen Cost Estimator</h2>
      <h3>How much will my dream kitchen cost?</h3>
      <p>Plan your dream kitchen and get a quick cost estimate in just a few simple steps.</p>
      <a href="#" class="button">Get My Estimate</a>
    </div>
  </div>
</div>
<!--====================== Modular Expertise===========================-->
 <!-- Sleek Modular Expertise Section -->
<section class="sleek-modular-section">
  <div class="section-header">
    <h2>Sleek Modular Expertise</h2>
    <p>Architects to Customers, why everyone wants sleek?</p>
    <div class="tab-buttons">
      <span class="tab-btn active" onclick="showTab('units')">Units</span>
      <span class="tab-btn" onclick="showTab('materials')">Materials</span>
    </div>
  </div>

<div class="scroll-container" id="scrollContainer">
 <!-- Units Content -->
<div class="tab-content" id="unitsTab">
  <div class="scroll-row" id="unitsScroll">
    <div class="card">
      <img src="images/kitchen/u5.png" alt="Tall Unit" />
      <div class="card-info">
        <h3>Tall Unit</h3>
        <p>Tall units in modular kitchens are floor-to-ceiling cabinets, providing ample storage for appliances like ovens or refrigerators. They’re ideal for those who need more storage space or have high ceilings.</p>
      </div>
    </div>
    <div class="card">
      <img src="images/kitchen/u1.png" alt="Base Unit" />
      <div class="card-info">
        <h3>Base Unit</h3>
        <p>Base units are lower kitchen cabinets under the countertop, customizable with drawers, shelves, or baskets. They provide organized storage for larger items like pots, pans, and small appliances in modular kitchens.</p>
      </div>
    </div>
    <div class="card">
      <img src="images/kitchen/u2.png" alt="Wall Unit" />
      <div class="card-info">
        <h3>Wall Unit</h3>
        <p>Wall units are installed above countertops and used to store spices, dishes, cups, and decorative items. They help save floor space, enhance organization, and provide easy accessibility in modular kitchen layouts.</p>
      </div>
    </div>
    <div class="card">
      <img src="images/kitchen/u3.png" alt="Crockery Unit" />
      <div class="card-info">
        <h3>Crockery Unit</h3>
        <p>Crockery units are designed to store and display dishes and glassware, often with glass doors. They keep crockery organized while enhancing kitchen aesthetics, making them both functional and visually appealing.</p>
      </div>
    </div>
    <div class="card">
      <img src="images/kitchen/u4.png" alt="Magic Corner" />
      <div class="card-info">
        <h3>Magic Corner</h3>
        <p>Magic corners make efficient use of dead space in L-shaped cabinets. Featuring rotating trays and pull-out systems, they maximize storage and provide convenient access to hard-to-reach corner areas.</p>
      </div>
    </div>
  </div>
</div>


 
 <!-- Materials Content -->
<div class="tab-content" id="materialsTab" style="display: none;">
  <div class="scroll-row" id="materialsScroll">
    <div class="card">
      <img src="images/kitchen/m1.png" alt="BWR Grade Plywood" />
      <div class="card-info">
        <h3>BWR Grade Plywood</h3>
        <p>Tested as per IS 303 standards. High water resistance, tested for 3 cycles of 8 hours in 100 degrees. Seamless finish & shutter bending limited to below 4 mm through our meticulous process.</p>
      </div>
    </div>
    <div class="card">
      <img src="images/kitchen/m2.png" alt="HDF-HMR" />
      <div class="card-info">
        <h3>HDF-HMR</h3>
        <p>Provides superior strength and high moisture resistance with high density fiber board with &gt; 800 kg/m³ density. Robust load capacity & evenly finished smooth surfaces for perfect finish.</p>
      </div>
    </div>
    <div class="card">
      <img src="images/kitchen/m3.png" alt="Laminates & Acrylic" />
      <div class="card-info">
        <h3>Laminates & Acrylic</h3>
        <p>Weight uniformity & minimal shutter bending due to 1 mm laminates on both sides. High water resistance & fast curing with German D3 glue and imported edge bands.</p>
      </div>
    </div>
    <div class="card">
      <img src="images/kitchen/m4.png" alt="PU & Glorious Glass" />
      <div class="card-info">
        <h3>PU & Glorious Glass</h3>
        <p>Made with Emporio PU Paint from Italy. Heat & scratch-resistant. Film hardness like automotive paints. 200+ RAL colour options available for a luxurious finish.</p>
      </div>
    </div>
  </div>
</div>
</div>
   <div class="scroll-btn">
  <button onclick="scrollCard(-1)">&#8592;</button>
  <button onclick="scrollCard(1)">&#8594;</button>

</div>
</section>
<?php include 'includes/footer.php'; ?>
 <script src="script.js"></script>

