
<style>
    /* Main Button Style */
    .thm-btn {
        padding: 12px 30px;
        background-color: #c49f65;
        color: #fff;
        border: none;
        border-radius: 30px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        margin: 30px auto 0;
        box-shadow: 0 4px 8px rgba(196, 159, 101, 0.3);
    }

    .thm-btn:hover {
        background-color: #a07b4b;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(196, 159, 101, 0.4);
    }

    /* Thank You Section */
    .thank-you-section {
        padding: 120px 20px;
        text-align: center;
        background: linear-gradient(135deg, #f9f9f9 0%, #ffffff 100%);
        min-height: 60vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .thank-you-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 40px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        width: 100%;
    }

    .thank-you-icon {
        font-size: 80px;
        color: #c49f65;
        margin: 0 auto 20px;
        display: flex;
        justify-content: center;
    }

    .thank-you-title {
        color: #c49f65;
        font-size: 42px;
        font-weight: 700;
        margin: 0 auto 15px;
        letter-spacing: 1px;
        text-align: center;
    }

    .thank-you-text {
        font-size: 18px;
        line-height: 1.6;
        color: #555;
        margin: 0 auto 30px;
        text-align: center;
        max-width: 600px;
    }

    /* Animation */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .thank-you-content {
        animation: fadeIn 0.8s ease-out;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Social Media Links */
    .social-links {
        margin-top: 40px;
        display: flex;
        justify-content: center;
        gap: 15px;
    }

    .social-links a {
        color: #c49f65;
        font-size: 20px;
        transition: all 0.3s ease;
    }

    .social-links a:hover {
        transform: translateY(-3px);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .thank-you-section {
            padding: 80px 15px;
        }
        .thank-you-container {
            padding: 30px 20px;
        }
        .thank-you-title {
            font-size: 32px;
        }
        .thank-you-text {
            font-size: 16px;
        }
    }
</style>

<section class="thank-you-section">
    <div class="container">
        <div class="thank-you-container">
            <div class="thank-you-content">
                <div class="thank-you-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#c49f65" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <h1 class="thank-you-title">Thank You!</h1>
                <p class="thank-you-text">
                    Your message has been successfully submitted.<br>
                    We will contact you shortly. Typically we respond within 24 hours.
                </p>
                <a href="index.php" class="thm-btn">Go to Home</a>
                
                <div class="social-links">
                    <p style="color: #888; margin-bottom: 15px;">Follow us on social media</p>
                    <div>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

