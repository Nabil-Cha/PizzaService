<?php
/** @var array $orders */
/** @var array $statuses */
/** @var string $message */
/** @var string $pageTitle */
/** @var string $pageDescription */
/** @var string $pageUrl */
?>

<!DOCTYPE html>
<html lang="de" prefix="og: https://ogp.me/ns#">

<?php require __DIR__ . "/partials/head.php"; ?>

<body>

    <?php require __DIR__ . "/partials/header.php"; ?>

    <main>

        <section>
            <h2>Auslieferbare Bestellungen</h2>

            <?php if ($message !== ""): ?>

                <p><?= htmlspecialchars($message) ?></p>

            <?php endif; ?>

            <?php if (empty($orders)): ?>

                <p>Momentan sind keine auslieferbaren Bestellungen vorhanden.</p>

            <?php endif; ?>

            <form action="<?= htmlspecialchars(Router::generateUrl("driver")) ?>"
                  method="post">

                <?php foreach ($orders as $order): ?>

                    <fieldset>

                        <legend>
                            <?= htmlspecialchars($order["address"]) ?>
                            (Nr. <?= $order["id"] ?>)
                        </legend>

                        <p>
                            Gesamtpreis:
                            <?= number_format((float)$order["price"], 2, ",", ".") ?> €
                        </p>

                        <p>Bestellte Pizzen:</p>

                        <ul>
                            <?php foreach ($order["pizzas"] as $pizza): ?>

                                <li><?= htmlspecialchars($pizza) ?></li>

                            <?php endforeach; ?>
                        </ul>

                        <p>Lieferstatus:</p>

                        <?php foreach ($statuses as $statusValue => $statusLabel): ?>

                            <?php
                            $inputId = "status-" . $order["id"] . "-" . $statusValue;
                            ?>

                            <input
                                type="radio"
                                id="<?= htmlspecialchars($inputId) ?>"
                                name="status[<?= $order["id"] ?>]"
                                value="<?= $statusValue ?>"
                                <?php if ($order["status"] === $statusValue): ?>
                                    checked
                                <?php endif; ?>
                            >

                            <label for="<?= htmlspecialchars($inputId) ?>">
                                <?= htmlspecialchars($statusLabel) ?>
                            </label>

                        <?php endforeach; ?>

                    </fieldset>

                <?php endforeach; ?>

                <p>
                    <button type="submit">Status aktualisieren</button>
                </p>

            </form>

        </section>

    </main>

    <?php require __DIR__ . "/partials/footer.php"; ?>

</body>
</html>
