<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Contact DermaTales — Premium dermatology and aesthetic clinic in Gurgaon & Delhi. Reach out for appointments, consultations, and skin care enquiries.">
  <meta name="keywords" content="contact DermaTales, dermatologist Gurgaon contact, skin specialist Delhi contact, book appointment DermaTales, clinic locations">
  <meta name="author" content="DermaTales Clinic">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://www.dermatales.com/book-appointment">

  <!-- Open Graph -->
  <meta property="og:title" content="Contact Us — DermaTales | Gurgaon & Delhi">
  <meta property="og:description"
    content="Have a skin concern? Reach out to our board-certified dermatologists at our Gurgaon or Delhi clinics. Book your consultation today.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://www.dermatales.com/book-appointment.php">
  <meta property="og:image" content="https://www.dermatales.com/images/clinic-gurgaon.jpg">
  <meta property="og:site_name" content="DermaTales">

  <title>Contact Us — DermaTales | Premium Dermatology & Aesthetic Clinic</title>

  <?php include 'nav-link.php'; ?>
</head>

<body>

  <!-- ===================== MAIN HEADER / NAVIGATION ===================== -->
  <?php include 'header.php'; ?>
  <?php include 'mobile-menu.php'; ?>

  <!-- ===================== CONTACT HERO (LUXURY) ===================== -->
  <section class="contact-hero-lux text-center">
    <div class="lux-glow lux-glow-1"></div>
    <div class="lux-glow lux-glow-2"></div>

    <div class="container-xl position-relative z-index-2">
      <div class="fade-up">
        <span class="lux-eyebrow">Connect With Us</span>
        <h1 class="hero-title-lux mb-4" style="color: #1B2A4A;">Let's Craft Your <br><span
            class="text-charcoal-deep italic" style="color: #9E5563">Skin Story</span></h1>
        <p class="section-lead mx-auto mb-5" style="max-width: 600px;">
          Whether you're seeking clinical expertise or luxury aesthetic transformations, our team is dedicated to your
          skin's unique journey.
        </p>
      </div>
    </div>
  </section>

  <!-- ===================== ENQUIRY FORM (OVERLAP) ===================== -->
  <section class="form-overlap-section section-padding pt-0">
    <div class="container-xl">
      <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
          <div class="contact-form-wrapper fade-up">
            <div class="text-center mb-5">
              <h2 class="h3 fw-bold mb-2">Speak with our Experts</h2>
              <p class="text-muted">Fill out the form below and we will contact you shortly.</p>
            </div>

            <form action="mail1.php" method="POST">
              <div class="row g-5">
                <div class="col-md-6">
                  <div class="mb-4">
                    <label class="form-label-lux">FULL NAME</label>
                    <input type="text" name="name" class="form-control form-control-lux" id="formName"
                      placeholder="Enter your name" required
                      pattern="[A-Za-z\s.'-]{2,50}" minlength="2" maxlength="50"
                      title="Name should only contain letters and spaces (min 2 characters)"
                      autocomplete="name">
                  </div>
                </div>
                <?php
                $actual_link = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                ?>
                <input type="text" name="url" value="<?php echo $actual_link; ?>" hidden>
                <div class="col-md-6">
                  <div class="mb-4">
                    <label class="form-label-lux">PHONE NUMBER</label>
                    <input type="tel" name="phone" class="form-control form-control-lux" id="formPhone"
                      placeholder="10-digit mobile number" required
                      pattern="[0-9]{10}" minlength="10" maxlength="10" inputmode="numeric"
                      title="Please enter a valid 10-digit phone number"
                      autocomplete="tel">
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="mb-4">
                    <label class="form-label-lux">EMAIL ADDRESS</label>
                    <input type="email" name="email" class="form-control form-control-lux" id="formEmail"
                      placeholder="yourname@email.com">
                  </div>
                </div>

                <div class="col-12">
                  <div class="mb-5">
                    <label class="form-label-lux">YOUR MESSAGE</label>
                    <textarea name="message" class="form-control form-control-lux" id="formMessage" rows="2"
                      placeholder="Tell us more about your skin concern..."></textarea>
                    <div class="url-warning-msg" style="display: none;"></div>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-check mb-4 text-start">
                    <input class="form-check-input" type="checkbox" id="dpdpConsentBook" name="dpdp_consent" required checked>
                    <label class="form-check-label small text-muted" for="dpdpConsentBook">
                      I consent to DermaTales collecting and processing my details to schedule my consultation in accordance with the <a href="privacy-policy" target="_blank" class="text-gold text-decoration-underline">Privacy Policy</a> and the Digital Personal Data Protection (DPDP) Act, 2023.
                    </label>
                  </div>
                </div>
                <div class="col-12 text-center">
                  <button type="submit" class="btn btn-gold btn-lg rounded-pill px-5 py-3">
                    Send Enquiry <i class="bi bi-arrow-right ms-2"></i>
                  </button>
                  <p class="small text-muted mt-3 mb-0">
                    <i class="bi bi-shield-lock-fill text-gold me-1"></i> Your details are confidential, secure, and used solely for medical consultation coordination.
                  </p>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== CLINIC STUDIOS ===================== -->
  <section class="section-padding bg-warm-white">
    <div class="container-xl">
      <div class="text-center mb-5 fade-up">
        <span class="lux-eyebrow">Our Clinical Studios</span>
        <h2 class="lux-section-title">Visit DermaTales</h2>
        <p class="section-lead mx-auto" style="max-width: 600px;">
          Experience world-class dermatology care in our state-of-the-art facilities across Delhi-NCR.
        </p>
      </div>

      <div class="row g-5">
        <!-- Gurgaon Studio -->
        <div class="col-lg-6">
          <div class="clinic-studio-card fade-up">

            <div class="studio-content">
              <span class="studio-city-tag">Gurugram</span>
              <h3 class="studio-title">DermaTales — Gurgaon</h3>

              <div class="studio-info-row">
                <i class="bi bi-pin-map"></i>
                <div class="studio-info-text">
                  <strong>Flagship Clinic</strong><br>
                  694, Sector 31, Gurugram, Haryana 122001
                </div>
              </div>
              <div class="studio-info-row">
                <i class="bi bi-telephone"></i>
                <div class="studio-info-text">
                  <a href="tel:+919560015155" class="text-charcoal">+91 95600 15155</a>
                </div>
              </div>
              <div class="studio-info-row">
                <i class="bi bi-clock"></i>
                <div class="studio-info-text">
                  Mon – Sat: 11:00 AM – 8:00 PM
                </div>
              </div>

              <div class="studio-actions">
                <a href="#appointmentForm" class="btn btn-gold rounded-pill px-4">Book in Gurgaon</a>
                <a href="https://maps.app.goo.gl/tRokPZw7BgqB7Yg2A" target="_blank" rel="noopener"
                  class="btn btn-outline-gold rounded-pill px-4">
                  <i class="bi bi-geo-alt me-1"></i> Directions
                </a>
              </div>
            </div>
            <div class="studio-map-frame">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d50789.964567407296!2d76.9869243!3d28.4555619!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d190024156463%3A0x1670294cf74f3bc6!2sDermatales%20Clinic%20%7C%20Best%20Skin%20Clinic%20in%20Gurugram%2C%20Skin%20Doctor%20and%20Specialist!5e1!3m2!1sen!2sin!4v1776436405264!5m2!1sen!2sin"
                width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
        </div>

        <!-- Delhi Studio -->
        <div class="col-lg-6">
          <div class="clinic-studio-card fade-up">

            <div class="studio-content">
              <span class="studio-city-tag">New Delhi</span>
              <h3 class="studio-title">DermaTales — Delhi</h3>

              <div class="studio-info-row">
                <i class="bi bi-pin-map"></i>
                <div class="studio-info-text">
                  <strong>West Delhi Clinic</strong><br>
                  Back Side, 25/4, Block 25, East Patel Nagar, New Delhi, 110008
                </div>
              </div>
              <div class="studio-info-row">
                <i class="bi bi-telephone"></i>
                <div class="studio-info-text">
                  <a href="tel:+918700530623" class="text-charcoal">+91 87005 30623</a>
                </div>
              </div>
              <div class="studio-info-row">
                <i class="bi bi-clock"></i>
                <div class="studio-info-text">
                  Mon – Sat: 11:00 AM – 8:00 PM
                </div>
              </div>

              <div class="studio-actions">
                <a href="#appointmentForm" class="btn btn-gold rounded-pill px-4">Book in Delhi</a>
                <a href="https://maps.app.goo.gl/avkYsvHWP9sRC6zo6" target="_blank" rel="noopener"
                  class="btn btn-outline-gold rounded-pill px-4">
                  <i class="bi bi-geo-alt me-1"></i> Directions
                </a>
              </div>
            </div>
            <div class="studio-map-frame">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d25349.446757510133!2d77.1364474!3d28.6445548!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d03e60999ad65%3A0xcc2a21711a4912ff!2sDr.AWISH%20CLINIC!5e1!3m2!1sen!2sin!4v1776436496243!5m2!1sen!2sin"
                width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== ACCENT STRIP = : DIRECT CONTACT ===================== -->
  <section class="contact-accent-strip">
    <div class="container-xl">
      <div class="row g-4 align-items-center">
        <div class="col-md-4">
          <div class="accent-item fade-up">
            <div class="accent-icon"><i class="bi bi-whatsapp"></i></div>
            <div>
              <div class="accent-label">Quick Chat</div>
              <a href="https://wa.me/919560015155" class="accent-value text-decoration-none">+91 95600 15155
                (Gurgaon)</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="accent-item fade-up">
            <div class="accent-icon"><i class="bi bi-envelope"></i></div>
            <div>
              <div class="accent-label">Email Enquiry</div>
              <a href="mailto:dermatales@gmail.com" class="accent-value text-decoration-none">dermatales@gmail.com</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="accent-item fade-up">
            <div class="accent-icon"><i class="bi bi-star"></i></div>
            <div>
              <div class="accent-label">Member Registry</div>
              <div class="accent-value">Priority Consultations</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== FOOTER ===================== -->
  <?php include 'footer.php'; ?>

</body>

</html>