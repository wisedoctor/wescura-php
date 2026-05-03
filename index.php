<?php
$page_title = 'Wescura Health | Care Delivered. Healing Simplified.';
$page_description = 'Wescura Health brings pharmacy, digital health, insurance support and care services under one connected healthcare umbrella.';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Wescura Health</span>
      <h1>Care delivered. <span>Healing simplified.</span></h1>
      <p class="lead">A simple healthcare access platform connecting patients, providers, pharmacy support and health packages through a trusted digital-first care ecosystem.</p>
      <div class="hero-actions">
        <a class="btn primary" href="/pharma">Explore Pharma Services</a>
        <a class="btn secondary" href="#contact">Partner With Us</a>
      </div>
      <div class="trust-row">
        <strong>Built for India-first care access</strong>
        <span>Patients • Doctors • Pharmacies • Labs • Insurers</span>
      </div>
    </div>
    <div class="hero-card">
      <img src="/assets/img/wescura_logo.png" alt="Wescura Health logo" class="hero-logo">
      <h2>One umbrella. Multiple care services.</h2>
      <p>Start with pharma access, then extend into care navigation, medicine/consumables packages and insurance-backed wellness offerings.</p>
      <ul>
        <li>Medicine discovery and fulfilment support</li>
        <li>Condition-led patient engagement</li>
        <li>Doctor and clinic ecosystem integration</li>
        <li>Partner-led diagnostics and insurance packages</li>
      </ul>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-heading">
      <span class="eyebrow">Services</span>
      <h2>Designed as a modular healthcare ecosystem</h2>
      <p>Use this website as a lightweight public presence while campaigns, GTM pages and partner funnels evolve.</p>
    </div>
    
<div class="cards three service-cards">

  <article class="card service-card pharma-card">
    <div class="service-card-media"></div>
    <div class="service-card-content">
      <h3>Pharma</h3>
      <p>Medicine access, prescription-led campaigns, specialty targeting and patient support journeys.</p>
    </div>
  </article>

  <article class="card service-card care-card">
    <div class="service-card-media"></div>
    <div class="service-card-content">
      <h3>Continued Care & Packages</h3>
      <p>Special plans for medicines, consumables and chronic-care expenses beyond standard insurance coverage.</p>
    </div>
  </article>

  <article class="card service-card diagnostics-card">
    <div class="service-card-media"></div>
    <div class="service-card-content">
      <h3>Digital Care & Proactive Diagnostics</h3>
      <p>Doctor engagement, appointments, preventive health management, and care coordination through the wider Wescura ecosystem.</p>
    </div>
  </article>

</div>

</div>
  
</section>

<section class="section tint" id="contact">
  <div class="container split">
    <div>
      <span class="eyebrow">Partnerships</span>
      <h2>Build the next care access channel with Wescura</h2>
      <p>Use this contact block for pharma partners, doctors, pharmacies, labs, employers or insurance stakeholders.</p>
    </div>
    <?php include __DIR__ . '/includes/contact-form.php'; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
