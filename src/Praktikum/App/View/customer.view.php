<?php
/** @var array $orderedPizzas */
/** @var array $statuses */
/** @var string $pageTitle */
/** @var string $pageDescription */
/** @var string $pageUrl */
/** @var string $message */
?>

<!DOCTYPE html>
<html lang="de" prefix="og: https://ogp.me/ns#">

<?php require __DIR__ . "/partials/head.php"; ?>

<body>

    <?php require __DIR__ . "/partials/header.php"; ?>

    <main>

        <section>
            <h2>Lieferstatus</h2>

            <?php if ($message !== ""): ?>

                <p><?= htmlspecialchars($message) ?></p>

            <?php endif; ?>

            <?php if (empty($orderedPizzas)): ?>

                <p>Momentan ist keine Bestellung vorhanden.</p>

            <?php else: ?>

                <ul>
                    <?php foreach ($orderedPizzas as $pizza): ?>

                        <li>
                            Pizza <?= htmlspecialchars($pizza["name"]) ?>:
                            <?= htmlspecialchars($statuses[$pizza["status"]]) ?>
                        </li>

                    <?php endforeach; ?>
                </ul>

            <?php endif; ?>

            <p>
                <a href="<?= htmlspecialchars(Router::generateUrl("order")) ?>">
                    Neue Bestellung
                </a>
            </p>

        </section>

    </main>

    <?php require __DIR__ . "/partials/footer.php"; ?>

</body>
</html>
