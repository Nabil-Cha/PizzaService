<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="<?= htmlspecialchars($pageDescription) ?>">

    <title><?= htmlspecialchars($pageTitle) ?> | Pizzaservice</title>

    <!-- Open Graph -->
    <meta property="og:title"
          content="<?= htmlspecialchars($pageTitle) ?> | Pizzaservice">

    <meta property="og:description"
          content="<?= htmlspecialchars($pageDescription) ?>">

    <meta property="og:type" content="website">

    <meta property="og:url"
          content="<?= htmlspecialchars($pageUrl) ?>">

    <meta property="og:image"
          content="<?= htmlspecialchars("http://localhost" . Router::generateUrl("assets/images/salami.png")) ?>">

    <meta property="og:image:alt"
          content="Pizza Salami">

    <meta property="og:site_name" content="Pizzaservice">

    <meta property="og:locale" content="de_DE">

    <link rel="icon"
      href="<?= htmlspecialchars(Router::generateUrl("assets/favicon/favicon.ico")) ?>">

    <!-- für später: CSS include -->
    <!-- <link rel="stylesheet" href="XXX.css"/> -->

    <!-- für später: JavaScript include -->
    <!-- <script src="XXX.js" defer></script> -->
</head>
