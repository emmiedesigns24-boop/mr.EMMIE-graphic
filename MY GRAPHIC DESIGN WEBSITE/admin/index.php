<?php
require_once dirname(__DIR__).'/php/config.php';
requireLogin();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'service_add' || $action === 'service_edit') {
        $name = trim($_POST['name'] ?? '');
        $cat = trim($_POST['category'] ?? 'Design');
        $desc = trim($_POST['description'] ?? '');
        $price = (int)($_POST['price'] ?? 0);
        $icon = trim($_POST['icon'] ?? '◆');
        if ($name) {
            if ($action === 'service_add') {
                $q = $db->prepare("INSERT INTO services(category,name,description,price,icon) VALUES(?,?,?,?,?)");
                $q->execute([$cat,$name,$desc,$price,$icon]);
            } else {
                $q = $db->prepare("UPDATE services SET category=?,name=?,description=?,price=?,icon=? WHERE id=?");
                $q->execute([$cat,$name,$desc,$price,$icon,(int)$_POST['id']]);
            }
            $message = 'Service saved successfully.';
        }
    }
    if ($action === 'service_delete') {
        $q = $db->prepare("DELETE FROM services WHERE id=?");
        $q->execute([(int)$_POST['id']]);
        $message = 'Service deleted successfully.';
    }
    if ($action === 'portfolio_add' || $action === 'portfolio_edit') {
        $title = trim($_POST['title'] ?? '');
        $cat = trim($_POST['category'] ?? 'Other Prints');
        $image = trim($_POST['image'] ?? '');
        if (!empty($_FILES['image_file']['name'])) {
            $f = $_FILES['image_file'];
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp','gif'];
            if (in_array($ext,$allowed) && $f['error'] === UPLOAD_ERR_OK && $f['size'] <= 5*1024*1024) {
                $name = 'project-'.time().'-'.bin2hex(random_bytes(4)).'.'.$ext;
                move_uploaded_file($f['tmp_name'], UPLOAD_DIR.'/'.$name);
                $image = 'uploads/'.$name;
            }
        }
        if ($title && $image) {
            if ($action === 'portfolio_add') {
                $q = $db->prepare("INSERT INTO portfolio(title,category,image) VALUES(?,?,?)");
                $q->execute([$title,$cat,$image]);
            } else {
                $q = $db->prepare("UPDATE portfolio SET title=?,category=?,image=? WHERE id=?");
                $q->execute([$title,$cat,$image,(int)$_POST['id']]);
            }
            $message = 'Portfolio project saved successfully.';
        }
    }
    if ($action === 'portfolio_delete') {
        $q = $db->prepare("SELECT image FROM portfolio WHERE id=?");
        $q->execute([(int)$_POST['id']]);
        $old = $q->fetchColumn();
        if ($old && strpos($old,'uploads/') === 0) {
            @unlink(dirname(__DIR__).'/'.$old);
        }
        $q = $db->prepare("DELETE FROM portfolio WHERE id=?");
        $q->execute([(int)$_POST['id']]);
        $message = 'Portfolio project deleted successfully.';
    }
    if ($action === 'password') {
        $new = $_POST['new_password'] ?? '';
        if (strlen($new) >= 8) {
            $q = $db->prepare("UPDATE users SET password=? WHERE id=?");
            $q->execute([password_hash($new,PASSWORD_DEFAULT),$_SESSION['admin_id']]);
            $message = 'Password changed successfully.';
        } else {
            $message = 'Password must be at least 8 characters.';
        }
    }
    if ($action === 'order_add') {
        $customer = trim($_POST['customer_name'] ?? '');
        $phone = preg_replace('/\D+/', '', $_POST['customer_phone'] ?? '');
        $service = trim($_POST['service'] ?? '');
        $status = $_POST['status'] ?? 'Received';
        $allowedStatuses = ['Received','Designing','Awaiting approval','Printing','Ready for pickup','Completed'];
        if ($customer && strlen($phone) >= 8 && strlen($phone) <= 16 && $service && in_array($status,$allowedStatuses,true)) {
            do {
                $reference = 'ME-'.strtoupper(bin2hex(random_bytes(8)));
                $check = $db->prepare('SELECT id FROM orders WHERE order_ref=?');
                $check->execute([$reference]);
            } while ($check->fetchColumn());
            $q = $db->prepare('INSERT INTO orders(order_ref,customer_name,customer_phone,service,status,note) VALUES(?,?,?,?,?,?)');
            $q->execute([$reference,$customer,$phone,$service,$status,trim($_POST['note'] ?? '')]);
            $message = 'Order created. Share reference '.$reference.' with the customer.';
        } else {
            $message = 'Enter a customer, valid phone number, service and status.';
        }
    }
    if ($action === 'order_update') {
        $status = $_POST['status'] ?? '';
        $allowedStatuses = ['Received','Designing','Awaiting approval','Printing','Ready for pickup','Completed'];
        if (in_array($status,$allowedStatuses,true)) {
            $q = $db->prepare('UPDATE orders SET status=?,note=?,updated_at=CURRENT_TIMESTAMP WHERE id=?');
            $q->execute([$status,trim($_POST['note'] ?? ''),(int)($_POST['id'] ?? 0)]);
            $message = 'Order status updated.';
        } else {
            $message = 'Choose a valid order status.';
        }
    }
    if ($action === 'testimonial_add') {
        $name = trim($_POST['customer_name'] ?? '');
        $service = trim($_POST['service'] ?? '');
        $quote = trim($_POST['quote'] ?? '');
        $rating = (int)($_POST['rating'] ?? 5);
        if ($name && $service && $quote && $rating >= 1 && $rating <= 5) {
            $q = $db->prepare('INSERT INTO testimonials(customer_name,service,quote,rating) VALUES(?,?,?,?)');
            $q->execute([$name,$service,$quote,$rating]);
            $message = 'Customer review published.';
        } else {
            $message = 'Complete all review fields and choose a rating from 1 to 5.';
        }
    }
    if ($action === 'testimonial_delete') {
        $q = $db->prepare('DELETE FROM testimonials WHERE id=?');
        $q->execute([(int)($_POST['id'] ?? 0)]);
        $message = 'Customer review deleted.';
    }
}

$services = $db->query("SELECT * FROM services ORDER BY category,id")->fetchAll(PDO::FETCH_ASSOC);
$projects = $db->query("SELECT * FROM portfolio ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$orders = $db->query("SELECT * FROM orders ORDER BY updated_at DESC,id DESC")->fetchAll(PDO::FETCH_ASSOC);
$testimonials = $db->query("SELECT * FROM testimonials ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$orderStatuses = ['Received','Designing','Awaiting approval','Printing','Ready for pickup','Completed'];
$csrf = csrfToken();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Owner Dashboard - MR. EMMIE</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <script>
        if (localStorage.getItem('mremmie-admin-theme') === 'dark') {
            document.documentElement.classList.add('admin-theme-loading');
            document.addEventListener('DOMContentLoaded', () => document.body.classList.add('admin-dark'));
        }
    </script>
</head>
<body class="admin-shell">
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <img src="../images/logo.png" alt="MR. EMMIE">
        <div><strong>MR. EMMIE</strong><span>Admin Console</span></div>
    </div>
    <nav class="sidebar-nav" aria-label="Dashboard navigation">
        <button class="nav-item active" type="button" data-tab="overview"><span>⌂</span>Overview</button>
        <button class="nav-item" type="button" data-tab="services"><span>◇</span>Services</button>
        <button class="nav-item" type="button" data-tab="portfolio"><span>▦</span>Portfolio</button>
        <button class="nav-item" type="button" data-tab="orders"><span>↻</span>Order status</button>
        <button class="nav-item" type="button" data-tab="reviews"><span>☆</span>Reviews</button>
        <button class="nav-item" type="button" data-tab="security"><span>♙</span>Security</button>
    </nav>
    <a class="sidebar-signout" href="logout.php"><span>↪</span>Sign out</a>
</aside>

<main class="admin-main">
    <header class="admin-topbar">
        <button class="sidebar-toggle" type="button" id="sidebarToggle" aria-label="Toggle navigation">☰</button>
        <div>
            <p>Management portal</p>
            <h1>Owner Dashboard</h1>
        </div>
        <div class="theme-toggle-wrap">
            <button class="theme-toggle" type="button" id="themeToggle" aria-label="Switch to dark mode" aria-pressed="false">
                <span class="theme-icon">☾</span><span class="theme-label">Dark</span>
            </button>
        </div>
        <div class="profile-chip"><span><?=h(strtoupper(substr($_SESSION['admin_name'] ?? 'A',0,1)))?></span><div><strong><?=h($_SESSION['admin_name'] ?? 'Admin')?></strong><small>Administrator</small></div></div>
    </header>

    <?php if ($message): ?>
        <div class="admin-alert"><?=h($message)?></div>
    <?php endif; ?>

    <section class="admin-tab" id="tab-overview">
        <div class="page-heading"><div><p class="eyebrow">Workspace</p><h2>Dashboard overview</h2></div><span class="status-pill"><i></i>Website online</span></div>
        <div class="stat-grid">
            <article class="stat-card"><div class="stat-icon">◇</div><div><p>Active services</p><strong><?=count($services)?></strong></div></article>
            <article class="stat-card"><div class="stat-icon">▦</div><div><p>Portfolio projects</p><strong><?=count($projects)?></strong></div></article>
            <article class="stat-card"><div class="stat-icon">⚙</div><div><p>Account status</p><strong>Active</strong></div></article>
        </div>
        <div class="overview-grid">
            <article class="admin-card"><div class="card-heading"><div><p class="eyebrow">Latest content</p><h3>Recent portfolio</h3></div><button type="button" class="text-button" data-go="portfolio">View all</button></div>
                <?php if (!$projects): ?><div class="empty-state">No portfolio projects yet.</div>
                <?php else: ?><div class="recent-list"><?php foreach(array_slice($projects,0,5) as $p): ?><div class="recent-row"><img src="../<?=h($p['image'])?>" alt=""><div><strong><?=h($p['title'])?></strong><small><?=h($p['category'])?></small></div></div><?php endforeach; ?></div><?php endif; ?>
            </article>
            <article class="admin-card quick-actions"><div class="card-heading"><div><p class="eyebrow">Shortcuts</p><h3>Quick actions</h3></div></div><button type="button" class="action-button" data-go="services"><span>＋</span><div><strong>Add a service</strong><small>Update your business offerings</small></div></button><button type="button" class="action-button" data-go="portfolio"><span>＋</span><div><strong>Upload a project</strong><small>Add work to your portfolio</small></div></button><button type="button" class="action-button" data-go="security"><span>◇</span><div><strong>Security settings</strong><small>Manage your account password</small></div></button></article>
        </div>
    </section>

    <section class="admin-tab" id="tab-services" hidden>
        <div class="page-heading"><div><p class="eyebrow">Catalogue</p><h2>Services &amp; pricing</h2></div></div>
        <div class="content-grid">
            <article class="admin-card form-card"><div class="card-heading"><div><p class="eyebrow">New entry</p><h3>Add a service</h3></div></div><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="service_add"><label>Category<select name="category"><option>Design</option><option>Printing</option><option>Office Services</option></select></label><label>Name<input name="name" required placeholder="e.g. Logo Design"></label><label>Description<textarea name="description" rows="4" placeholder="Describe this service"></textarea></label><div class="form-row"><label>Price (FCFA)<input type="number" name="price" min="0" value="0"></label><label>Icon<input name="icon" value="◆"></label></div><button class="primary-button">Save service</button></form></article>
            <article class="admin-card table-card"><div class="card-heading"><div><p class="eyebrow">Current catalogue</p><h3>All services</h3></div><span class="count-badge"><?=count($services)?> items</span></div><div class="table-wrap"><table><thead><tr><th>Service</th><th>Category</th><th>Price</th><th>Actions</th></tr></thead><tbody><?php foreach($services as $s):?><tr><td><strong><?=h($s['name'])?></strong><small><?=h($s['description'])?></small></td><td><span class="category-pill"><?=h($s['category'])?></span></td><td><strong><?=number_format((int)$s['price'])?> FCFA</strong></td><td><div class="row-actions"><details><summary>Edit</summary><form method="post" class="inline-editor"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="service_edit"><input type="hidden" name="id" value="<?=$s['id']?>"><label>Category<input name="category" value="<?=h($s['category'])?>"></label><label>Name<input name="name" value="<?=h($s['name'])?>" required></label><label>Description<textarea name="description" rows="3"><?=h($s['description'])?></textarea></label><div class="form-row"><label>Price<input type="number" name="price" min="0" value="<?=h($s['price'])?>"></label><label>Icon<input name="icon" value="<?=h($s['icon'])?>"></label></div><button class="primary-button">Save changes</button></form></details><form method="post"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="service_delete"><input type="hidden" name="id" value="<?=$s['id']?>"><button class="delete-button" onclick="return confirm('Delete this service?')">Delete</button></form></div></td></tr><?php endforeach;?></tbody></table></div></article>
        </div>
    </section>

    <section class="admin-tab" id="tab-portfolio" hidden>
        <div class="page-heading"><div><p class="eyebrow">Creative work</p><h2>Portfolio management</h2></div></div>
        <div class="content-grid">
            <article class="admin-card form-card"><div class="card-heading"><div><p class="eyebrow">New project</p><h3>Upload artwork</h3></div></div><form method="post" enctype="multipart/form-data" class="admin-form"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="portfolio_add"><label>Project title<input name="title" required placeholder="Project name"></label><label>Category<select name="category"><option>Logos &amp; Branding</option><option>Flyers &amp; Posters</option><option>Banners &amp; Roll-Ups</option><option>Business Cards</option><option>T-Shirts &amp; Mugs</option><option>Other Prints</option></select></label><label>Image<input type="file" name="image_file" accept="image/*" required></label><small class="field-help">JPG, PNG, WEBP or GIF. Maximum 5 MB.</small><button class="primary-button">Upload project</button></form></article>
            <article class="admin-card table-card"><div class="card-heading"><div><p class="eyebrow">Published work</p><h3>Portfolio projects</h3></div><span class="count-badge"><?=count($projects)?> items</span></div><div class="project-grid"><?php foreach($projects as $p):?><article class="project-card"><img src="../<?=h($p['image'])?>" alt="<?=h($p['title'])?>"><div class="project-content"><span class="category-pill"><?=h($p['category'])?></span><h4><?=h($p['title'])?></h4><div class="row-actions"><details><summary>Edit</summary><form method="post" class="inline-editor"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="portfolio_edit"><input type="hidden" name="id" value="<?=$p['id']?>"><input type="hidden" name="image" value="<?=h($p['image'])?>"><label>Title<input name="title" value="<?=h($p['title'])?>" required></label><label>Category<input name="category" value="<?=h($p['category'])?>"></label><button class="primary-button">Save changes</button></form></details><form method="post"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="portfolio_delete"><input type="hidden" name="id" value="<?=$p['id']?>"><button class="delete-button" onclick="return confirm('Delete this project and image?')">Delete</button></form></div></div></article><?php endforeach;?></div></article>
        </div>
    </section>

    <section class="admin-tab" id="tab-orders" hidden>
        <div class="page-heading"><div><p class="eyebrow">Customer care</p><h2>Order status tracking</h2></div></div>
        <div class="content-grid">
            <article class="admin-card form-card"><div class="card-heading"><div><p class="eyebrow">New order</p><h3>Create tracking record</h3></div></div><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="order_add"><label>Customer name<input name="customer_name" required></label><label>Customer phone<input name="customer_phone" type="tel" required placeholder="+237 ..."></label><label>Service / order<input name="service" required></label><label>Current status<select name="status"><?php foreach($orderStatuses as $status):?><option value="<?=h($status)?>"><?=h($status)?></option><?php endforeach;?></select></label><label>Customer update (optional)<textarea name="note" rows="3" maxlength="500"></textarea></label><button class="primary-button">Create order</button><small class="field-help">A private tracking reference will be generated. Share it with the customer.</small></form></article>
            <article class="admin-card table-card"><div class="card-heading"><div><p class="eyebrow">Active and recent</p><h3>Orders</h3></div><span class="count-badge"><?=count($orders)?> orders</span></div>
                <?php if (!$orders): ?><div class="empty-state">No tracked orders yet.</div><?php else: ?><div class="order-list"><?php foreach($orders as $order):?><form method="post" class="order-row"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="order_update"><input type="hidden" name="id" value="<?=$order['id']?>"><div class="order-heading"><strong><?=h($order['order_ref'])?></strong><span><?=h($order['customer_name'])?> · <?=h($order['customer_phone'])?></span></div><small><?=h($order['service'])?></small><div class="form-row"><label>Status<select name="status"><?php foreach($orderStatuses as $status):?><option value="<?=h($status)?>" <?=$order['status']===$status?'selected':''?>><?=h($status)?></option><?php endforeach;?></select></label><label>Customer update<input name="note" maxlength="500" value="<?=h($order['note'])?>" placeholder="Optional update"></label></div><button class="primary-button">Save status</button></form><?php endforeach;?></div><?php endif;?>
            </article>
        </div>
    </section>

    <section class="admin-tab" id="tab-reviews" hidden>
        <div class="page-heading"><div><p class="eyebrow">Social proof</p><h2>Customer reviews</h2></div></div>
        <div class="content-grid">
            <article class="admin-card form-card"><div class="card-heading"><div><p class="eyebrow">Verified feedback</p><h3>Publish a review</h3></div></div><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="testimonial_add"><label>Customer name<input name="customer_name" required maxlength="80"></label><label>Service received<input name="service" required maxlength="100"></label><label>Review<textarea name="quote" rows="5" required maxlength="600"></textarea></label><label>Rating<select name="rating"><option value="5">5 stars</option><option value="4">4 stars</option><option value="3">3 stars</option><option value="2">2 stars</option><option value="1">1 star</option></select></label><button class="primary-button">Publish review</button><small class="field-help">Only publish genuine customer feedback with their permission.</small></form></article>
            <article class="admin-card table-card"><div class="card-heading"><div><p class="eyebrow">Visible on the website</p><h3>Published reviews</h3></div><span class="count-badge"><?=count($testimonials)?> reviews</span></div>
                <?php if (!$testimonials): ?><div class="empty-state">No customer reviews added yet. Add genuine feedback to display it on the homepage.</div><?php else: ?><div class="review-admin-list"><?php foreach($testimonials as $review):?><div class="review-admin-row"><div><strong><?=h($review['customer_name'])?></strong><small><?=h($review['service'])?> · <?=str_repeat('★',(int)$review['rating'])?></small><p><?=h($review['quote'])?></p></div><form method="post"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="testimonial_delete"><input type="hidden" name="id" value="<?=$review['id']?>"><button class="delete-button" onclick="return confirm('Remove this review?')">Remove</button></form></div><?php endforeach;?></div><?php endif;?>
            </article>
        </div>
    </section>

    <section class="admin-tab" id="tab-security" hidden>
        <div class="page-heading"><div><p class="eyebrow">Account</p><h2>Security settings</h2></div></div>
        <article class="admin-card security-card"><div class="card-heading"><div><p class="eyebrow">Password</p><h3>Change admin password</h3></div></div><form method="post" class="admin-form"><input type="hidden" name="csrf" value="<?=$csrf?>"><input type="hidden" name="action" value="password"><label>New password<input type="password" name="new_password" minlength="8" required autocomplete="new-password"></label><small class="field-help">Use at least 8 characters. A strong password includes letters, numbers and symbols.</small><button class="primary-button">Update password</button></form></article>
    </section>
</main>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<script>
function showTab(name) {
    document.querySelectorAll('.admin-tab').forEach(tab => { tab.hidden = tab.id !== 'tab-' + name; });
    document.querySelectorAll('.nav-item').forEach(item => item.classList.toggle('active', item.dataset.tab === name));
    document.getElementById('adminSidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
}
document.querySelectorAll('.nav-item').forEach(item => item.addEventListener('click', () => showTab(item.dataset.tab)));
document.querySelectorAll('[data-go]').forEach(item => item.addEventListener('click', () => showTab(item.dataset.go)));
document.getElementById('sidebarToggle').addEventListener('click', () => {
    document.getElementById('adminSidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('open');
});
document.getElementById('sidebarOverlay').addEventListener('click', () => {
    document.getElementById('adminSidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
});
const themeToggle = document.getElementById('themeToggle');
function applyTheme(theme) {
    const dark = theme === 'dark';
    document.body.classList.toggle('admin-dark', dark);
    themeToggle.setAttribute('aria-pressed', dark ? 'true' : 'false');
    themeToggle.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
    themeToggle.querySelector('.theme-icon').textContent = dark ? '☀' : '☾';
    themeToggle.querySelector('.theme-label').textContent = dark ? 'Light' : 'Dark';
}
const savedTheme = localStorage.getItem('mremmie-admin-theme');
applyTheme(savedTheme === 'dark' ? 'dark' : 'light');
themeToggle.addEventListener('click', () => {
    const nextTheme = document.body.classList.contains('admin-dark') ? 'light' : 'dark';
    localStorage.setItem('mremmie-admin-theme', nextTheme);
    applyTheme(nextTheme);
});
showTab('overview');
</script>
</body>
</html>