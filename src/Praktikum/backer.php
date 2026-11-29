<?php
$pageTitle = "Pizzabäcker";
$pageDescription = "Übersicht der bestellten Pizzen und ihres Bearbeitungsstatus.";
$pageUrl = "http://localhost/Praktikum/baker.php";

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
    2 => "Fertig"
];
?>

<!DOCTYPE html>
<html lang="de" prefix="og: https://ogp.me/ns#">

<?php require __DIR__ . "/partials/head.php"; ?>

<body>

    <?php require __DIR__ . "/partials/header.php"; ?>

    <main>

        <section>
            <h2>Bestellte Pizzen</h2>

            <form action="https://echo.hofmann-thomas.de" method="post">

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
