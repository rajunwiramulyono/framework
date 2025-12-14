<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title><?= $ltitle ?? 'Page' ?></title>
</head>
<body>
    <div class="sidebar">
        <div class="title">
            Aplikasi
        </div>
        <div>
            <ul>
                <?php $lnav_list = $lnav_list ?? [] ?>
                <?php foreach ($lnav_list as $value): ?>
                <li><?= $value ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <div class="mainbar">
        <header>
            
            <div class="profile">
                A
            </div>
        </header>
    
        <main>
            <?= $lmain ?>
        </main>
    
        <footer>
            Copyright
        </footer>

    </div>
</body>
</html>