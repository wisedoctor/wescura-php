Wescura PHP website upload package

Upload all contents of this folder into your hosting public_html directory.

Files:
- index.php: Wescura Health home page
- pharma.php: Wescura Pharma microsite page
- includes/header.php and footer.php: shared layout
- includes/contact-form.php: contact form handler
- assets/css/styles.css: site styling
- assets/js/main.js: mobile menu
- assets/img/: SVG logo and illustration assets
- .htaccess: default index and HTTPS redirect

Before going live:
1. Edit includes/contact-form.php and change hello@wescura.com to your real recipient email.
2. Confirm your hosting provider supports PHP mail(). If not, replace mail() with SMTP.
3. Replace SVG placeholder logos with final production logos if you have exact brand files.
4. Upload everything inside public_html, not the parent ZIP folder.
