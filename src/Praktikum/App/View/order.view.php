<?php
/** @var array $pizzas */
/** @var float|int $exampleTotal */
/** @var string $pageTitle */
/** @var string $message */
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
            <h2>Speisekarte</h2>

            <?php foreach ($pizzas as $pizza): ?>

                <article>
                   <img src="<?= htmlspecialchars(Router::generateUrl("assets/images/" . $pizza["picture"])) ?>"
                        alt="Pizza <?= htmlspecialchars($pizza["name"]) ?>"
                        width="200"
                        height="200">

                    <h3>Pizza <?= htmlspecialchars($pizza["name"]) ?></h3>

                    <p><?= number_format((float)$pizza["price"], 2, ",", ".") ?> €</p>
                </article>

            <?php endforeach; ?>

        </section>

        <section>
            <h2>Warenkorb</h2>

            <?php if ($message !== ""): ?>

                <p><?= htmlspecialchars($message) ?></p>

            <?php endif; ?>

            <form action="<?= htmlspecialchars(Router::generateUrl("order")) ?>"
                  method="post">

                <p>
                    <label for="adresse">Lieferadresse:</label>

                    <input
                        type="text"
                        id="adresse"
                        name="adresse"
                        placeholder="Adresse eingeben"
                        maxlength="200"
                        required
                    >
                </p>

                <p>
                    <label for="warenkorb">Ausgewählte Pizzen:</label>

                    <select id="warenkorb"
                            name="warenkorb[]"
                            multiple
                            size="4"
                            required>

                        <?php foreach ($pizzas as $pizza): ?>

                            <option value="<?= (int)$pizza["id"] ?>">
                                <?= htmlspecialchars($pizza["name"]) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </p>

                <p>
                    Beispiel-Gesamtpreis:
                    <?= number_format((float)$exampleTotal, 2, ",", ".") ?> €
                </p>

                <button type="button">Auswahl löschen</button>
                <button type="button">Alles löschen</button>
                <button type="submit">Bestellen</button>

            </form>

        </section>

    </main>

    <?php require __DIR__ . "/partials/footer.php"; ?>

</body>
</html>
