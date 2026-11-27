# MR. EMMIE Website

## Run locally with WAMP
1. Copy this project folder to `C:\wamp64\www\my graphiic design website`.
2. Start WAMP Apache and enable the PHP SQLite3 extension (`php.ini` / PHP modules: `sqlite3` and `pdo_sqlite`).
3. Open `http://localhost/my%20graphiic%20design%20website/`.
4. Open `http://localhost/my%20graphiic%20design%20website/admin/login.php`.
5. Initial login: username `admin`, password `mremmie2026`. Change this password immediately in Dashboard → Security.

## Owner dashboard
The owner dashboard lets you add, edit/delete and upload portfolio projects and services/prices. It stores data in `php/mremmie.sqlite` and uploaded images in `uploads/`.

The dashboard also lets the owner publish genuine customer reviews and create/update order tracking records. When creating an order, share the generated `ME-...` reference with the customer; they can check its status on the Contact page using that reference and their phone number. Only publish customer reviews with permission.

The Contact page quote form sends project details to WhatsApp. Reference files are not uploaded automatically; customers must attach them in the WhatsApp chat after it opens. The Services page includes pricing guidance and FAQs. Location, opening hours, and a directions link are on the Contact page.

Before deployment, change `INITIAL_ADMIN_USER` and `INITIAL_ADMIN_PASSWORD` in `php/config.php`. Do not share database credentials or the dashboard URL publicly.

## Replace images and content
- Replace `images/logo.png` with the real logo. Keep a square PNG for best results.
- Replace `images/about-team.svg` or set the image tag in `about.html` to a real owner/team photo.
- Portfolio images can be uploaded from the dashboard. Uploaded files are limited to 5 MB.
- Replace service prices using the dashboard or edit the 0 FCFA cards in `services.html`.
- Change phone, WhatsApp, email and social links in `js/main.js` and in the HTML footer/contact files.
- Opening hours are marked in `contact.html`.

## Test on your phone
1. Connect the phone and computer to the same Wi-Fi.
2. Find the computer IPv4 address with `ipconfig` in Windows Command Prompt.
3. Visit `http://YOUR-IP/my%20graphiic%20design%20website/` on the phone.
4. Test 360 px, 768 px and 1280 px layouts, the menu, WhatsApp links, portfolio filters and lightbox swipe controls.

## Publish with Netlify or Vercel
Static hosting cannot run the PHP database dashboard. Host the public static pages on Netlify/GitHub Pages/Vercel and keep the PHP dashboard on a PHP host, or use a PHP-capable host for the complete site.

- Netlify: drag this folder into Netlify Drop, or connect a Git repository. It is free for small sites.
- GitHub Pages: push the folder to a repository, enable Pages in Settings → Pages.
- Vercel: import the Git repository and deploy.
- PHP hosting: Hostinger, InfinityFree or another PHP/SQLite host. Upload all files, preserve folder permissions for `php/` and `uploads/`, enable SQLite/PDO SQLite, and run over HTTPS.

## Connect a custom domain
1. Buy `mremmie.com` or `mremmie.cm` from a registrar.
2. In Netlify/Vercel/GitHub Pages, open Domain Settings and add the domain.
3. Add the DNS records shown by the host (usually a CNAME for `www` and A/ALIAS or A records for the root domain).
4. Wait for DNS to propagate, then enable HTTPS/SSL in the host dashboard.

For a PHP host, add the domain in the hosting control panel and update nameservers or DNS records to point to the PHP server.
