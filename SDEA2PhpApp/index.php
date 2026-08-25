<?php
$name = trim($_POST['name'] ?? '');
$safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$applicationInsightsConnection = getenv('APPLICATIONINSIGHTS_CONNECTION_STRING') ?: '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Greeting App</title>
    <style>
        * { box-sizing: border-box; }
        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            place-items: center;
            color: #222;
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }
        main {
            width: min(400px, calc(100% - 32px));
            padding: 32px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
        }
        h1 { margin: 0 0 8px; font-size: 28px; }
        p { margin: 0 0 24px; color: #666; }
        label { display: block; margin-bottom: 6px; font-size: 14px; }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #bbb;
            border-radius: 4px;
            font-size: 16px;
        }
        button {
            width: 100%;
            margin-top: 12px;
            padding: 12px;
            border: 0;
            border-radius: 4px;
            color: white;
            background: #6f42c1;
            font-size: 16px;
        }
        .greeting {
            margin-top: 16px;
            padding: 16px;
            border-radius: 4px;
            color: #3d2372;
            background: #f1eafe;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }
        .runtime {
            margin: 18px 0 0;
            color: #888;
            font-size: 12px;
            text-align: center;
        }
    </style>
</head>
<body>
    <main>
        <h1>PHP Greeting App</h1>
        <p>Enter your name.</p>

        <form method="post">
            <label for="name">Name</label>
            <input id="name" name="name" value="<?= $safeName ?>" required>
            <button type="submit">Say hello</button>
        </form>

        <?php if ($safeName !== ''): ?>
            <div class="greeting">Hello, <?= $safeName ?>!</div>
        <?php endif; ?>

        <div class="runtime">Running on PHP <?= PHP_MAJOR_VERSION ?>.<?= PHP_MINOR_VERSION ?></div>
    </main>

    <?php if ($applicationInsightsConnection !== ''): ?>
        <script src="https://js.monitor.azure.com/scripts/b/ai.3.gbl.min.js"></script>
        <script>
            const appInsights = new Microsoft.ApplicationInsights.ApplicationInsights({
                config: {
                    connectionString: <?= json_encode($applicationInsightsConnection) ?>
                }
            });
            appInsights.loadAppInsights();
            appInsights.trackPageView({ name: "PHP Greeting App" });
            <?php if ($safeName !== ''): ?>
                appInsights.trackEvent({ name: "GreetingGenerated" });
            <?php endif; ?>
        </script>
    <?php endif; ?>
</body>
</html>
