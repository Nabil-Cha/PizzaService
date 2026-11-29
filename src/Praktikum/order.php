<?php

$pageTitle = "Bestellung";
$pageDescription = "Wählen und bestellen Sie Ihre Lieblingspizza bei unserem Pizzaservice.";
$pageUrl = "http://localhost/Praktikum/order.php";

$pizzas = [
    [
        "id" => 1,
        "name" => "Salami",
        "price" => "8,57 €",
        "image" => "images/salami.png"
    ],
    [
        "id" => 2,
        "name" => "Margherita",
        "price" => "12,50 €",
        "image" => "images/margherita.png"
    ],
    [
        "id" => 3,
        "name" => "Hawaii",
        "price" => "11,99 €",
        "image" => "images/hawaii.png"
    ]
];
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
                    <img src="<?= htmlspecialchars($pizza["image"]) ?>"
                         alt="Pizza <?= htmlspecialchars($pizza["name"]) ?>"
                         width="200"
                         height="200">

                    <h3>Pizza <?= htmlspecialchars($pizza["name"]) ?></h3>

                    <p><?= htmlspecialchars($pizza["price"]) ?></p>
                </article>

            <?php endforeach; ?>

        </section>

        <section>
            <h2>Warenkorb</h2>

            <form action="https://echo.hofmann-thomas.de" method="post">

                <p>
                    <label for="adresse">Lieferadresse:</label>
                    <input
                        type="text"
                        id="adresse"
                        name="adresse"
                        placeholder="Adresse eingeben"
                        required
                    >
                </p>

                <p>
                    <label for="warenkorb">Ausgewählte Pizzen:</label>

                    <select id="warenkorb"
                            name="warenkorb[]"
                            multiple
                            size="4">

                        <?php foreach ($pizzas as $pizza): ?>

                            <option value="<?= $pizza["id"] ?>">
                                <?= htmlspecialchars($pizza["name"]) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </p>

                <p>Gesamtpreis: 33,06 €</p>

                <button type="button">Auswahl löschen</button>
                <button type="button">Alles löschen</button>
                <button type="submit">Bestellen</button>

            </form>

        </section>

    </main>

<?php require __DIR__ . "/partials/footer.php"; ?>

</body>
</html>
