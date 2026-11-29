<?php
$pageTitle = "Kunde";
$pageDescription = "Verfolgen Sie den aktuellen Status Ihrer Pizzabestellung.";
$pageUrl = "http://localhost/Praktikum/customer.php";

$orderedPizzas = [
    [
        "id" => 101,
        "name" => "Salami",
        "status" => 0
    ],
    [
        "id" => 102,
        "name" => "Margherita",
        "status" => 1
    ],
    [
        "id" => 103,
        "name" => "Hawaii",
        "status" => 2
    ],
    [
        "id" => 104,
        "name" => "Salami",
        "status" => 1
    ]
];

$statuses = [
    0 => "Bestellt",
    1 => "Im Ofen",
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
            <h2>Lieferstatus</h2>

            <ul>
                <?php foreach ($orderedPizzas as $pizza): ?>

                    <li>
                        Pizza <?= htmlspecialchars($pizza["name"]) ?>:
                        <?= htmlspecialchars($statuses[$pizza["status"]]) ?>
                    </li>

                <?php endforeach; ?>
            </ul>

            <p>
                <a href="order.php">Neue Bestellung</a>
            </p>

        </section>

    </main>

    <?php require __DIR__ . "/partials/footer.php"; ?>

</body>
</html>
