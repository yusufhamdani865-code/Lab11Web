
<?php
$user = Auth::user();

if (!$user) {
    header("Location: /lab10_php_oop/?page=auth/login");
    exit;
}
?>

<h2>Dashboard</h2>

<p>
    Selamat datang,
    <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.
</p>

<p>
    Email:
    <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?>
</p>

<p>
    Role:
    <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?>
</p>

<a href="/lab10_php_oop/?page=auth/logout">Logout</a>
