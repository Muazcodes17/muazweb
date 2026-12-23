MUAZ OYEBISI — PERSONAL WEBSITE

RUN WITH XAMPP
1. Extract the folder named muaz-personal-site.
2. Copy the entire folder into your XAMPP htdocs directory.
   Example: C:\xampp\htdocs\muaz-personal-site\
3. Start Apache from the XAMPP Control Panel.
4. Open this address in your browser:
   http://localhost/muaz-personal-site/

CUSTOMISE YOUR DETAILS
Open index.php and edit the $site array near the top:
- email
- cv_url
- linkedin
- instagram
- behance
- x

Also update the recipient address at the top of contact.php.

CONTACT FORM NOTE
The contact form uses PHP's mail() function. XAMPP does not normally send email out of the box. The website itself will load and work locally, but to receive form submissions you must configure SMTP/sendmail in your PHP/XAMPP setup or deploy it on a server with mail configured. Until then, visitors can use the visible email link.

EDITING THE DESIGN
- assets/css/style.css: all visual styling and responsive layouts.
- assets/js/main.js: mobile menu and scroll reveal interactions.
- index.php: all page content and editable personal information.

This is an original, responsive implementation inspired by the reference site's editorial layout and typography. It intentionally excludes project galleries and portfolio case studies.
