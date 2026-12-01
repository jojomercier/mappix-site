
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>

    <style>
        nav {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        nav a.active {
            background: #80cce8;
        }
    </style>
</head>

<body>

<header>
    <h1>Mon site Mappix</h1>

    <nav>
        <?php
        $pages = [
            'contact' => 'Contact',
            'about' => 'About',
            'faq' => 'FAQ',
            'legal' => 'Legal'
        ];

        foreach ($pages as $key => $label):
        ?>
            <a href="index.php?page=<?= $key ?>"
               class="<?= $page === $key ? 'active' : '' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </nav>
</header>

<main>
