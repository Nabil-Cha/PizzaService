<?php
/** @var array $orderedPizzas */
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
            <h2>Bestellte Pizzen</h2>

            <?php if ($message !== ""): ?>

                <p><?= htmlspecialchars($message) ?></p>

            <?php endif; ?>

            <?php if (empty($orderedPizzas)): ?>

                <p>Momentan sind keine bestellten Pizzen vorhanden.</p>

            <?php endif; ?>

            <form action="<?= htmlspecialchars(Router::generateUrl("baker")) ?>"
                  method="post">

                <?php foreach ($orderedPizzas as $pizza): ?>

                    <fieldset>
                        <legend>
                            Pizza <?= htmlspecialchars($pizza["name"]) ?>
                            (Nr. <?= $pizza["id"] ?>)
                        </legend>

                        <?php foreach ($statuses as $statusValue => $statusLabel): ?>

                            <?php
                            $inputId = "status-" . $pizza["id"] . "-" . $statusValue;
                            ?>

                            <input
                                type="radio"
                                id="<?= htmlspecialchars($inputId) ?>"
                                name="status[<?= $pizza["id"] ?>]"
                                value="<?= $statusValue ?>"
                                <?php if ($pizza["status"] === $statusValue): ?>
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
