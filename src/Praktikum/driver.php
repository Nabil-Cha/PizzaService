<?php
$pageTitle = "Fahrer";
$pageDescription = "Übersicht der auszuliefernden Bestellungen und ihres Lieferstatus.";
$pageUrl = "http://localhost/Praktikum/driver.php";

$orders = [
    [
        "id" => 201,
        "address" => "Schulz, Kasinostr. 5",
        "pizzas" => ["Salami", "Margherita", "Hawaii"],
        "price" => "33,06 €",
        "status" => 3
    ],
    [
        "id" => 202,
        "address" => "Müller, Rheinstr. 11",
        "pizzas" => ["Salami", "Hawaii"],
        "price" => "20,56 €",
        "status" => 2
    ]
];

$statuses = [
    2 => "Fertig",
    3 => "Unterwegs",
    4 => "Geliefert"
];
?>

<!DOCTYPE html>
<html lang="de" prefix="og: https://ogp.me/ns#">

<?php require __DIR__ . "/partials/head.php"; ?>

<body>

    <?php require __DIR__ . "/partials/header.php"; ?>

    <main>

        <section>
            <h2>Auslieferbare Bestellungen</h2>

            <form action="https://echo.hofmann-thomas.de" method="post">

                <?php foreach ($orders as $order): ?>

                    <fieldset>

                        <legend>
                            <?= htmlspecialchars($order["address"]) ?>
                            (Nr. <?= $order["id"] ?>)
                        </legend>

                        <p>
                            Gesamtpreis:
                            <?= htmlspecialchars($order["price"]) ?>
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
