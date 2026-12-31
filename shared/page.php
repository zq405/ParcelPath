<!doctype html>
<html lang="en" data-mode="server" data-page="<?= htmlspecialchars($page, ENT_QOUTES)?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width-device-width, initial-scale=1">
        <meta nem="theme-color" content="#1555c1">
        <title>ParcelPath</title>
        <link rel="stylesheet" href="../../shared/css/style.css">
    </head>
    
    <body>
        <a class="skip" href="#main">Skip to Content</a>
        <header><div id="bar" class="wrap"></div></header>
        <main class="wrap" id="main" tabindex="-1">
            <p role="status">Opening ParcelPath</p>
        </main>
        <footer class="wrap" id="foot"></footer>
        <div id="toast" role="status" aria-live="polite" hidden></div>
        <dialog id="dialog"></dialog>
        <script src="../../shared/js/core.js"></script>
        <script src="../../shared/js/forms.js"></script>
        <?php foreach ($scripts as $script):
            $asset =str_starts_with($script,'shared/') ? 'shared/js/'.substr($script,7):'Frontend/'.$script;
        ?>
        <script src="../../<?=htmlspecialchars($asset, ENT_QUOTES)?>.js"></script>
        <?php endforeach;?>
        <script src="../../shared/js/navigation.js"></script>
    </body>
</html>