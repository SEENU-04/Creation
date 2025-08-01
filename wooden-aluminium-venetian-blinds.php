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
/***************CTA********************/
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
    height: 250px; /* Set to any consistent value */
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
    border-radius: 4px;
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
    color: #bf8521ff;
}

.product-details {
    padding: 15px;
}

.product-title {
    font-weight: bold;
    margin-bottom: 5px;
    color: #333;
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
    background-color: #bf8521ff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.view-details-btn:hover {
    background-color: #bf8521ff;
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
    height: 350px;
    object-fit: contain;
    background-color: #f8f8f8; /* Optional: fills the empty space with a soft background */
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
    background-color: #bf8521ff;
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
    border-bottom: 1px solid #bf8521ff;
}

.review-author {
    font-weight: bold;
    margin-bottom: 5px;
}

.review-rating {
    color: #ffc107;
    margin-bottom: 5px;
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
}

    </style>

<!--Start breadcrumb area-->     
<section class="breadcrumb-area" style="background-image: url(images/breadcrumb/breadcrumb-bg.jpg);">
	<div class="container-fluid text-center">
		<h1> Wooden Aluminium Venetian Blinds</h1>
		<div class="breadcrumb-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="left pull-left">
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i></li>
                               <li><a href="window-blinds- curtains.php"> Window Blinds & Curtains</a> </li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i></li>
                                 <li><a href="wooden-aluminium-venetian-blinds.php"> Wooden Aluminium Venetian Blinds</a></li>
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

    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="window-blinds- curtains.php" >Window Blinds & Curtains </a>
             <span>/</span>
            <a href="wooden-aluminium-venetian-blinds.php" >Wooden Aluminium Venetian Blinds</a>
        </div>
        
        <!-- Page Header -->
        <div class="page-header">
    <h1>Wooden Aluminium Venetian Blinds</h1>
    <p>Explore our premium range of Wooden Aluminium Venetian Blinds, combining the natural warmth of wood with durable aluminium slats. Designed for precise light control, enhanced privacy, and timeless style, these blinds elevate any residential or commercial space with both function and elegance.</p>
</div>
   <!-- Product Grid -->
<!-- Single Popup -->
<div class="product-popup" style="display: none;">
  <div class="popup-overlay"></div>
  <div class="popup-content">
    <div class="popup-close"><i class="fas fa-times"></i></div>

    <div class="product-popup-image">
      <img id="popup-image" src="" alt="">
    </div>

    <div class="product-popup-details">
      <h3 id="popup-title"></h3>
      <div class="product-price" id="popup-price"></div>

      <!-- Tabs -->
      <div class="popup-tabs">
        <button class="tab-btn active" data-tab="description">Description</button>
        <button class="tab-btn" data-tab="reviews">Reviews</button>
        <button class="tab-btn" data-tab="measurement">Measurement</button>
      </div>

      <!-- Tab Content -->
      <div class="tab-content active" id="description">
        <p id="popup-description"></p>
      </div>

      <div class="tab-content" id="reviews">
        <div id="popup-reviews"></div>
      </div>

      <div class="tab-content" id="measurement">
        <table class="measurement-table" id="popup-measurement">
          <!-- Filled by JS -->
        </table>
      </div>

      <!-- CTA -->
      <div class="popup-cta">
        <a href="mailto:shringarcreations2@gmail.com" class="cta-btn email-btn">
          <i class="fas fa-envelope"></i> Email
        </a>
        <a href="https://wa.me/919819863899" class="cta-btn whatsapp-btn" target="_blank">
          <i class="fab fa-whatsapp"></i> WhatsApp
        </a>
        <a href="tel:+919819863899" class="cta-btn call-btn">
          <i class="fas fa-phone"></i> Call Now
        </a>
      </div>
    </div>
  </div>
</div>

            
            <!-- Product Grid -->
            <div class="product-grid">
              <!-- Product 1 -->
<div class="product-card">
  <div class="product-image">
    <img src="images/customised films/wd1.jpg" alt="SX-1017-UG Fine">
    <div class="product-actions">
      <div class="action-btn"><i class="far fa-heart"></i></div>
      <div class="action-btn"><i class="fas fa-eye"></i></div>
    </div>
  </div>
  <div class="product-details">
    <div class="product-title">Black Wood Venetian Blind 50mm</div>
    <div class="product-price">Price<span class="product-unit"> Per Meter</span></div>
    <button class="view-details-btn"
      data-title="Black Wood Venetian Blind 50mm"
      data-image="images/customised films/wd1.jpg"
      data-price="Price"
      data-description="Black Wood Venetian Blind 50mm features sleek, wide slats with a rich black finish offering superior light control, privacy, and a bold, modern aesthetic for any space."
      data-reviews='[
        {"author":"John Doe","rating":"★★★★★","text":"Excellent product, very happy with the quality!"},
        {"author":"Jane Smith","rating":"★★★★☆","text":"Good product, met my expectations."}
      ]'
      data-measurement='[
        {"size":"Standard","length":"100 cm","width":"50 cm","height":"2 cm"},
        {"size":"Large","length":"150 cm","width":"75 cm","height":"2 cm"}
      ]'>
      View Details
    </button>
  </div>
</div>

              <!-- Product 2 -->
<div class="product-card">
  <div class="product-image">
    <img src="images/customised films/wd2.jpg" alt="SXWF-TWM-UG Transparent White Matte">
    <div class="product-actions">
      <div class="action-btn"><i class="far fa-heart"></i></div>
      <div class="action-btn"><i class="fas fa-eye"></i></div>
    </div>
  </div>
  <div class="product-details">
    <div class="product-title">Brown Wood Venetian Blind 50mm</div>
    <div class="product-price">Price<span class="product-unit"> Per Meter</span></div>
    <button class="view-details-btn"
      data-title="Brown Wood Venetian Blind 50mm"
      data-image="images/customised films/wd2.jpg"
      data-price="Price"
      data-description="Brown Wood Venetian Blind 50mm offers warm, natural wood tones with wide slats providing excellent light control, privacy, and a classic, inviting look for any room."
      data-reviews='[
        {"author":"riya","rating":"★★★★★","text":"Excellent product, very happy with the quality!"},
        {"author":"sejal","rating":"★★★★☆","text":"Good product, met my expectations."}
      ]'
      data-measurement='[
        {"size":"Standard","length":"100 cm","width":"50 cm","height":"2 cm"},
        {"size":"Large","length":"150 cm","width":"75 cm","height":"2 cm"}
      ]'>
      View Details
    </button>
  </div>
</div>

      <!-- Product 3 -->
<div class="product-card">
  <div class="product-image">
    <img src="images/customised films/wd3.jpg" alt="SX-3131-UG Eco Dusted Crystal">
    <div class="product-actions">
      <div class="action-btn"><i class="far fa-heart"></i></div>
      <div class="action-btn"><i class="fas fa-eye"></i></div>
    </div>
  </div>
  <div class="product-details">
    <div class="product-title">Chestnut Wood Venetian Blinds 50mm</div>
    <div class="product-price">Price<span class="product-unit"> Per Meter</span></div>
    <button class="view-details-btn"
      data-title="Chestnut Wood Venetian Blinds 50mm"
      data-image="images/customised films/wd3.jpg"
      data-price="Price"
      data-description="Chestnut Wood Venetian Blinds 50mm showcase rich, warm chestnut tones with wide slats perfect for enhancing light control, privacy, and adding a cozy, elegant touch to interiors."
      data-reviews='[
        {"author":"John Doe","rating":"★★★★★","text":"Excellent product, very happy with the quality!"},
        {"author":"Jane Smith","rating":"★★★★☆","text":"Good product, met my expectations."}
      ]'
      data-measurement='[
        {"size":"Standard","length":"100 cm","width":"50 cm","height":"2 cm"},
        {"size":"Large","length":"150 cm","width":"75 cm","height":"2 cm"}
      ]'>
      View Details
    </button>
  </div>
</div>

                
              <!-- Product 4 -->
<div class="product-card">
  <div class="product-image">
    <img src="images/customised films/wd4.jpg" alt="SX-3131-UG Eco Dusted Crystal">
    <div class="product-actions">
      <div class="action-btn"><i class="far fa-heart"></i></div>
      <div class="action-btn"><i class="fas fa-eye"></i></div>
    </div>
  </div>
  <div class="product-details">
    <div class="product-title">Colonical Collection Clay Brown Wood Venetian Blind 50 mm</div>
    <div class="product-price">Price<span class="product-unit">Per Meter</span></div>
    <button class="view-details-btn"
      data-title="Colonical Collection Clay Brown Wood Venetian Blind 50 mm"
      data-image="images/customised films/wd4.jpg"
      data-price="Price"
      data-description="Colonial Collection Clay Brown Wood Venetian Blind 50mm features earthy clay brown tones with wide slats offering classic style, precise light control, and warm, timeless elegance for any space."
      data-reviews='[
        {"author":"John Doe","rating":"★★★★★","text":"Excellent product, very happy with the quality!"},
        {"author":"Jane Smith","rating":"★★★★☆","text":"Good product, met my expectations."}
      ]'
      data-measurement='[
        {"size":"Standard","length":"100 cm","width":"50 cm","height":"2 cm"},
        {"size":"Large","length":"150 cm","width":"75 cm","height":"2 cm"}
      ]'>
      View Details
    </button>
  </div>
</div>

                
              <!-- Product 5 -->
<div class="product-card">
  <div class="product-image">
    <img src="images/customised films/wd5.jpg" alt="SGV-020 Golden Yellow Stained Glass">
    <div class="product-actions">
      <div class="action-btn"><i class="far fa-heart"></i></div>
      <div class="action-btn"><i class="fas fa-eye"></i></div>
    </div>
  </div>
  <div class="product-details">
    <div class="product-title">Metalic Silver Aluminium Venetian Blind</div>
    <div class="product-price">Price<span class="product-unit">Per Meter</span></div>
    <button class="view-details-btn"
      data-title="Metalic Silver Aluminium Venetian Blind"
      data-image="images/customised films/wd5.jpg"
      data-price="Price"
      data-description="Metallic Silver Aluminium Venetian Blind offers a sleek, modern metallic finish with durable slats providing precise light control, privacy, and a contemporary look for any interior."
      data-reviews='[
        {"author":"John Doe","rating":"★★★★★","text":"Excellent product, very happy with the quality!"},
        {"author":"Jane Smith","rating":"★★★★☆","text":"Good product, met my expectations."}
      ]'
      data-measurement='[
        {"size":"Standard","length":"100 cm","width":"50 cm","height":"2 cm"},
        {"size":"Large","length":"150 cm","width":"75 cm","height":"2 cm"}
      ]'>
      View Details
    </button>
  </div>
</div>
  
               <!-- Product 6 -->
<div class="product-card">
  <div class="product-image">
    <img src="images/customised films/wd6.jpg" alt="SGV-031 Red Stained Glass">
    <div class="product-actions">
      <div class="action-btn"><i class="far fa-heart"></i></div>
      <div class="action-btn"><i class="fas fa-eye"></i></div>
    </div>
  </div>
  <div class="product-details">
    <div class="product-title">Colonical Collection Espresso Wood Venetian Blind 50 mm</div>
    <div class="product-price">Price<span class="product-unit">Per Meter</span></div>
    <button class="view-details-btn"
      data-title="Colonical Collection Espresso Wood Venetian Blind 50 mm"
      data-image="images/customised films/wd6.jpg"
      data-price="Price"
      data-description="Colonial Collection Espresso Wood Venetian Blind 50mm features deep, rich espresso tones with wide slats delivering sophisticated style, excellent light control, and a warm, classic ambiance for your space."
      data-reviews='[
        {"author":"John Doe","rating":"★★★★★","text":"Excellent product, very happy with the quality!"},
        {"author":"Jane Smith","rating":"★★★★☆","text":"Good product, met my expectations."}
      ]'
      data-measurement='[
        {"size":"Standard","length":"100 cm","width":"50 cm","height":"2 cm"},
        {"size":"Large","length":"150 cm","width":"75 cm","height":"2 cm"}
      ]'>
      View Details
    </button>
  </div>
</div>

               <!-- Product 7 -->
<div class="product-card">
  <div class="product-image">
    <img src="images/customised films/wd7.jpg" alt="SGV-041 Pink Stained Glass">
    <div class="product-actions">
      <div class="action-btn"><i class="far fa-heart"></i></div>
      <div class="action-btn"><i class="fas fa-eye"></i></div>
    </div>
  </div>
  <div class="product-details">
    <div class="product-title">Colonical Collection Ferra Wood Venetian Blind 50 mm</div>
    <div class="product-price">Price<span class="product-unit"> Per Meter</span></div>
    <button class="view-details-btn"
      data-title="Colonical Collection Ferra Wood Venetian Blind 50 mm"
      data-image="images/customised films/wd7.jpg"
      data-price="Price"
      data-description="Colonial Collection Ferra Wood Venetian Blind 50mm showcases rich, earthy Ferra tones with wide slats offering timeless elegance, effective light control, and enhanced privacy for stylish interiors."
      data-reviews='[
        {"author":"John Doe","rating":"★★★★★","text":"Excellent product, very happy with the quality!"},
        {"author":"Jane Smith","rating":"★★★★☆","text":"Good product, met my expectations."}
      ]'
      data-measurement='[
        {"size":"Standard","length":"100 cm","width":"50 cm","height":"2 cm"},
        {"size":"Large","length":"150 cm","width":"75 cm","height":"2 cm"}
      ]'>
      View Details
    </button>
  </div>
</div>

               <!-- Product 8 -->
<div class="product-card">
  <div class="product-image">
    <img src="images/customised films/wd8.jpg" alt="SGV-063 Lime Tree Green Stained Glass">
    <div class="product-actions">
      <div class="action-btn"><i class="far fa-heart"></i></div>
      <div class="action-btn"><i class="fas fa-eye"></i></div>
    </div>
  </div>
  <div class="product-details">
    <div class="product-title">Colonical Collection Pickled Bean Wood Venetian Blind 50mm</div>
    <div class="product-price">Price <span class="product-unit"> Per Meter</span></div>
    <button class="view-details-btn"
      data-title="Colonical Collection Pickled Bean Wood Venetian Blind 50mm"
      data-image="images/customised films/wd8.jpg"
      data-price="Price"
      data-description="Colonial Collection Pickled Bean Wood Venetian Blind 50mm features a soft, muted pickled bean finish with wide slats providing gentle light control, privacy, and a warm, rustic charm."
      data-reviews='[
        {"author":"John Doe","rating":"★★★★★","text":"Bright and fresh – just what I wanted!"},
        {"author":"Anita Kapoor","rating":"★★★★☆","text":"Beautiful shade, slightly lighter than shown."}
      ]'
      data-measurement='[
        {"size":"Standard","length":"100 cm","width":"50 cm","height":"2 cm"},
        {"size":"Large","length":"150 cm","width":"75 cm","height":"2 cm"}
      ]'>
      View Details
    </button>
  </div>
</div>

             <!-- Product 9 -->
<div class="product-card">
  <div class="product-image">
    <img src="images/customised films/wd9.jpg" alt="SGV-052 Azure Blue Stained Glass">
    <div class="product-actions">
      <div class="action-btn"><i class="far fa-heart"></i></div>
      <div class="action-btn"><i class="fas fa-eye"></i></div>
    </div>
  </div>
  <div class="product-details">
    <div class="product-title">Dark Cocoa Wood Venetian Blind 50mm</div>
    <div class="product-price">Price<span class="product-unit"> Per Meter</span></div>
    <button class="view-details-btn"
      data-title="SGV-052 Azure Blue Stained Glass"
      data-image="images/customised films/wd9.jpg"
      data-price="Price"
      data-description="Dark Cocoa Wood Venetian Blind 50mm features deep, luxurious cocoa tones with wide slats offering rich elegance, excellent light control, and timeless warmth for any space."
      data-reviews='[
        {"author":"Ravi Mehta","rating":"★★★★★","text":"Striking blue – adds vibrancy to my window panels!"},
        {"author":"Shalini R.","rating":"★★★★☆","text":"Great color, packaging could improve."}
      ]'
      data-measurement='[
        {"size":"Standard","length":"100 cm","width":"50 cm","height":"2 cm"},
        {"size":"Large","length":"150 cm","width":"75 cm","height":"2 cm"}
      ]'>
      View Details
    </button>
  </div>
</div>

<!-- Additional products would go here -->
            </div>
        </div>
    </div>
<?php include 'includes/footer.php'; ?>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const popup = document.querySelector(".product-popup");
  const popupImage = document.getElementById("popup-image");
  const popupTitle = document.getElementById("popup-title");
  const popupPrice = document.getElementById("popup-price");
  const popupDescription = document.getElementById("popup-description");
  const popupReviews = document.getElementById("popup-reviews");
  const popupMeasurement = document.getElementById("popup-measurement");

  document.querySelectorAll(".view-details-btn").forEach(button => {
    button.addEventListener("click", () => {
      const title = button.dataset.title;
      const image = button.dataset.image;
      const price = button.dataset.price;
      const description = button.dataset.description;
      const reviews = JSON.parse(button.dataset.reviews || "[]");
      const measurements = JSON.parse(button.dataset.measurement || "[]");

      popupTitle.textContent = title;
      popupImage.src = image;
      popupImage.alt = title;
      popupPrice.innerHTML = `${price} <span class="product-unit">per meter</span>`;
      popupDescription.textContent = description;

      // Fill reviews
      popupReviews.innerHTML = reviews.length
        ? reviews.map(r => `
          <div class="review">
            <div class="review-author">${r.author}</div>
            <div class="review-rating">${r.rating}</div>
            <div class="review-text">${r.text}</div>
          </div>`).join('')
        : '<p>No reviews yet.</p>';

      // Fill measurement table
      popupMeasurement.innerHTML = `
        <tr><th>Size</th><th>Length</th><th>Width</th><th>Height</th></tr>
      `;
      if (measurements.length) {
        measurements.forEach(m => {
          popupMeasurement.innerHTML += `
            <tr>
              <td>${m.size}</td>
              <td>${m.length}</td>
              <td>${m.width}</td>
              <td>${m.height}</td>
            </tr>
          `;
        });
      } else {
        popupMeasurement.innerHTML += `<tr><td colspan="4">No measurement info available.</td></tr>`;
      }

      popup.style.display = "flex";
      document.body.style.overflow = "hidden";
    });
  });

  // Close popup
  document.querySelector(".popup-close").addEventListener("click", () => {
    popup.style.display = "none";
    document.body.style.overflow = "auto";
  });
  document.querySelector(".popup-overlay").addEventListener("click", () => {
    popup.style.display = "none";
    document.body.style.overflow = "auto";
  });

  // Tabs
  document.querySelectorAll(".tab-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
      document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));
      btn.classList.add("active");
      document.getElementById(btn.getAttribute("data-tab")).classList.add("active");
    });
  });
});

</script>