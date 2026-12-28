<style>
.vc-contact-sec{background:#0B1320;padding:80px 0;border-bottom:1px solid #1F2E47;color:#94A3B8}
.vc-office-card{background:#131E30;border:1px solid #1F2E47;border-radius:14px;padding:22px;height:100%;transition:.2s}
.vc-office-card:hover{border-color:#D4A853;transform:translateY(-2px)}
.vc-soc-card{background:#131E30;border:1px solid #1F2E47;border-radius:14px;padding:18px 20px;height:100%;display:flex;flex-direction:column;justify-content:space-between;text-decoration:none!important;transition:.2s}
.vc-soc-card:hover{border-color:#D4A853;background:#18263D;transform:translateY(-2px)}
</style>
<section id="contact" class="vc-contact-sec"><div class="container">
<div class="row g-5 align-items-center mb-5">
<div class="col-lg-6">
<span class="vc-section-eyebrow">CONTACT US &amp; FOLLOW US &middot; GLOBAL CONNECTIONS</span>
<h2 class="vc-section-title">Contact Us</h2>
<p style="color:#94A3B8!important;font-size:1rem;line-height:1.7;margin-bottom:14px;">At Veltrion Capital, we value every relationship. Whether you are an existing client, prospective customer, or business partner, our team welcomes your enquiries.</p>
<p style="color:#94A3B8!important;font-size:1rem;line-height:1.7;margin:0;">We are committed to professional communication, reliable assistance, and building lasting relationships worldwide.</p>
</div>
<div class="col-lg-6"><div class="vc-about-img-wrap"><img src="{{ asset('public/assets/imgs/veltrion-global.jpg') }}" onerror="this.onerror=null;this.src='{{ asset('public/assets/themes/prius/assets/images/banner/veltrion-hero.jpg') }}';" alt="Veltrion Capital Global Connections"></div></div>
</div>
<div class="mb-5">
<span class="vc-section-eyebrow">INTERNATIONAL PRESENCE</span>
<h3 style="color:#FFF!important;font-size:1.45rem;font-weight:700;margin-bottom:18px;">Our Global Office Locations</h3>
<div class="row g-3">
<div class="col-md-4"><div class="vc-office-card"><div style="color:#D4A853!important;font-weight:700;margin-bottom:6px;">London, United Kingdom</div><p style="color:#E2E8F0!important;font-size:.9rem;margin:0;">55 Aylmer Road, East Finchley, London, N2 0AT</p></div></div>
<div class="col-md-4"><div class="vc-office-card"><div style="color:#D4A853!important;font-weight:700;margin-bottom:6px;">Berlin, Germany</div><p style="color:#E2E8F0!important;font-size:.9rem;margin:0;">Kurf&uuml;rstendamm 21, 10719 Berlin, Germany</p></div></div>
<div class="col-md-4"><div class="vc-office-card"><div style="color:#D4A853!important;font-weight:700;margin-bottom:6px;">New York, United States</div><p style="color:#E2E8F0!important;font-size:.9rem;margin:0;">1200 Avenue of the Americas, New York, NY 10036, USA</p></div></div>
</div>
</div>
<div class="row g-4 mb-5">
<div class="col-lg-5"><div class="vc-about-card"><h4>Contact Information</h4>
<table class="vc-corp-table">
<tr><th>Website</th><td><a href="https://veltrioncapital.co.za" style="color:#D4A853!important;text-decoration:none;">veltrioncapital.co.za</a></td></tr>
<tr><th>Official Email</th><td><a href="mailto:support@veltrioncapital.co.za" style="color:#FFF!important;text-decoration:none;">support@veltrioncapital.co.za</a></td></tr>
<tr><th>Customer Support</th><td>24/7 Client Relations &amp; Live Chat</td></tr>
</table></div></div>
<div class="col-lg-7"><div class="vc-calc-box"><h4 style="color:#FFF!important;font-size:1.2rem;font-weight:700;margin-bottom:16px;">Send an Official Enquiry</h4>
<form action="{{ url('/contact') }}" method="POST">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="vc-calc-label">Full Name</label><input type="text" name="name" class="vc-calc-input" required></div>
<div class="col-md-6"><label class="vc-calc-label">Email Address</label><input type="email" name="email" class="vc-calc-input" required></div>
<div class="col-12"><label class="vc-calc-label">Subject</label><input type="text" name="subject" class="vc-calc-input" required></div>
<div class="col-12"><label class="vc-calc-label">Message</label><textarea name="message" rows="3" class="vc-calc-input" required></textarea></div>
<div class="col-12"><button type="submit" class="vc-btn-gold w-100">Submit Enquiry</button></div>
</div></form></div></div>
</div>
<span class="vc-section-eyebrow">OFFICIAL CHANNELS</span>
<h3 style="color:#FFF!important;font-size:1.45rem;font-weight:700;margin-bottom:8px;">Follow Us</h3>
<p style="color:#94A3B8!important;font-size:.94rem;margin-bottom:20px;">Stay connected with Veltrion Capital and follow our official channels for company announcements, educational content, digital asset market insights, and platform updates.</p>
<div class="row g-3">
<div class="col-sm-6 col-lg-4"><a href="https://facebook.com" target="_blank" rel="noopener" class="vc-soc-card"><div><div style="color:#FFF!important;font-weight:700;">Facebook</div><div style="color:#94A3B8!important;font-size:.85rem;margin:4px 0 10px;">Company news and announcements</div></div><span style="color:#D4A853!important;font-size:.82rem;font-weight:600;">Follow on Facebook &rarr;</span></a></div>
<div class="col-sm-6 col-lg-4"><a href="https://instagram.com" target="_blank" rel="noopener" class="vc-soc-card"><div><div style="color:#FFF!important;font-weight:700;">Instagram</div><div style="color:#94A3B8!important;font-size:.85rem;margin:4px 0 10px;">Company updates and highlights</div></div><span style="color:#D4A853!important;font-size:.82rem;font-weight:600;">Follow on Instagram &rarr;</span></a></div>
<div class="col-sm-6 col-lg-4"><a href="https://linkedin.com" target="_blank" rel="noopener" class="vc-soc-card"><div><div style="color:#FFF!important;font-weight:700;">LinkedIn</div><div style="color:#94A3B8!important;font-size:.85rem;margin:4px 0 10px;">Corporate news and professional updates</div></div><span style="color:#D4A853!important;font-size:.82rem;font-weight:600;">Follow on LinkedIn &rarr;</span></a></div>
<div class="col-sm-6 col-lg-4"><a href="https://t.me" target="_blank" rel="noopener" class="vc-soc-card"><div><div style="color:#FFF!important;font-weight:700;">Telegram</div><div style="color:#94A3B8!important;font-size:.85rem;margin:4px 0 10px;">Official community announcements</div></div><span style="color:#D4A853!important;font-size:.82rem;font-weight:600;">Join on Telegram &rarr;</span></a></div>
<div class="col-sm-6 col-lg-4"><a href="https://youtube.com" target="_blank" rel="noopener" class="vc-soc-card"><div><div style="color:#FFF!important;font-weight:700;">YouTube</div><div style="color:#94A3B8!important;font-size:.85rem;margin:4px 0 10px;">Company videos and educational content</div></div><span style="color:#D4A853!important;font-size:.82rem;font-weight:600;">Subscribe on YouTube &rarr;</span></a></div>
<div class="col-sm-6 col-lg-4"><a href="https://wa.me" target="_blank" rel="noopener" class="vc-soc-card"><div><div style="color:#FFF!important;font-weight:700;">WhatsApp</div><div style="color:#94A3B8!important;font-size:.85rem;margin:4px 0 10px;">Customer communication and support</div></div><span style="color:#D4A853!important;font-size:.82rem;font-weight:600;">Chat on WhatsApp &rarr;</span></a></div>
</div>
<div class="vc-team-commitment" style="margin-top:26px;">
<h4 style="color:#D4A853!important;font-size:.95rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;margin-bottom:6px;">Stay Connected With Us</h4>
<p style="color:#E2E8F0!important;font-size:.92rem;line-height:1.6;margin:0;">Follow our official channels to stay informed about company developments, platform updates, and important announcements. Always verify that an account is officially operated by Veltrion Capital before communicating or sharing information.</p>
</div>
</div></section>