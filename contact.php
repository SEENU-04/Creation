<?php include 'includes/header.php'; ?>

<!--Start breadcrumb area-->     
<section class="breadcrumb-area" style="background-image: url(images/breadcrumb/breadcrumb-bg.jpg);">
	<div class="container-fluid text-center">
		<h1>Contact Us </h1>
		<div class="breadcrumb-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="left pull-left">
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i></li>
                                <li><a href="contact.php">Contat Us</a> </li>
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

<!--Start contact v1 area-->
<section class="contact-v1-area">
    <div class="container">
        <div class="sec-title text-center">
            <h2>Get Touch with Us</h2>
            <p>At Shringar Creation, your dream space starts with a conversation.
Get in touch  whether you’re ready to start or just exploring ideas, we’re here to help.</p>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="img-holder">
                    <img src="images/project/p4.jpg" alt="Awesome Image">
                </div>
                <div class="contact-info">
                    <div class="row">
                        <!--Start single item-->
                        <div class="col-md-6">
                            <div class="single-item">
                                <div class="icon-holder">
                                    <span class="flaticon-building"></span>
                                </div>
                               <div class="text-holder">
                                    <h5>Address:</h5>
                                    <p>Shringar Creations,
                                      Shop.no.6, Mishra Estate,
                                       Swami Vivekananda Rd, Opp Reliance Energy,
                                    Jawahar Nagar, Goregaon West,
                                     Mumbai, Maharashtra 400104.</p>
                                </div>
                            </div>
                        </div>
                        <!--End single item-->
                        <!--Start single item-->
                        <div class="col-md-6">
                            <div class="single-item">
                                <div class="icon-holder">
                                    <span class="flaticon-technology"></span>
                                </div>
                                <div class="text-holder">
                                    <h5>Phone:</h5>
                                    <p>+91 98198 63899</p>
                                </div>
                            </div>
                        </div>
                        <!--End single item-->
                        <!--Start single item-->
                        <div class="col-md-6">
                            <div class="single-item">
                                <div class="icon-holder">
                                    <span class="flaticon-new-email-outline"></span>
                                </div>
                                <div class="text-holder">
                                    <h5>Email Address:</h5>
                                    <p>shringarcreations2@gmail.Com</p>
                                </div>
                            </div>
                        </div>
                        <!--End single item-->
                        <!--Start single item-->
                        <div class="col-md-6">
                            <div class="single-item">
                                
                            </div>
                        </div>
                        <!--End single item-->
                    </div>
                </div>    
            </div>


            
            <div class="col-md-6">
                <div class="contact-form-v1">
                    <form id="contact-form" name="contact_form" action="sendmail.php" method="post">
    <input type="text" name="form_name" placeholder="Your Name*" required>
    <input type="email" name="form_email" placeholder="Your Mail*" required>
    <input type="text" name="form_phone" placeholder="Phone">
    <textarea name="form_message" placeholder="Your Message.." required></textarea>
    <input id="form_botcheck" name="form_botcheck" type="hidden" value="">
    <button class="thm-btn bg-cl-1" type="submit" data-loading-text="Please wait...">send message</button>
</form>

                </div>
            </div>
             
        </div>
    </div>
</section>                                                                     
<!--End contact v1 area-->
 
<!--Start Google map area-->

<div>
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3768.9176243457246!2d72.84103709678958!3d19.155082800000006!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b784b20e6f07%3A0xefd720bd7a0173a5!2sShringar%20Creation!5e0!3m2!1sen!2sin!4v1751543292783!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
<!--End Google map area-->                                                                                                                                            
<?php include 'includes/footer.php'; ?>