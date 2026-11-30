<?php
declare(strict_types=1);

require_once __DIR__ . "/../Core/BaseController.php";
require_once __DIR__ . "/../Model/OrderingModel.php";

class BakerController extends BaseController
{
    private string $message = "";

    public function processData(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            return;
        }

        $statuses = $_POST["status"] ?? [];

        if (!is_array($statuses) || empty($statuses)) {
            http_response_code(400);
            $this->message = "Keine gültigen Statusdaten vorhanden.";
            return;
        }

        $updates = [];

        foreach ($statuses as $id => $value) {

            $pizzaId = filter_var($id, FILTER_VALIDATE_INT);
            $status = filter_var($value, FILTER_VALIDATE_INT);

            if ($pizzaId === false ||
                $pizzaId <= 0 ||
                $status === false ||
                !in_array($status, [0, 1, 2], true)) {

                http_response_code(400);
                $this->message = "Ungültige Statusdaten.";
                return;
            }

            $updates[$pizzaId] = $status;
        }

        $model = new OrderingModel();

        foreach ($updates as $pizzaId => $status) {

            $model->update($pizzaId, $status, "pizza");
        }

        $_SESSION["baker_message"] = "Die Statusdaten wurden verarbeitet.";

        header("Location: " . Router::generateUrl("baker"), true, 303);
        exit;
    }

    private function getData(): array
    {
        $model = new OrderingModel();

        return $model->getForBaker();
    }

    public function generateResponse(): void
    {
        $orderedPizzas = $this->getData();

        $statuses = [
            0 => "Bestellt",
            1 => "Im Ofen",
            2 => "Fertig"
        ];

        $this->renderHtml(
            __DIR__ . "/../View/backer.view.php",
            [
                "pageTitle" => "Pizzabäcker",
                "pageDescription" => "Übersicht der bestellten Pizzen und ihres Bearbeitungsstatus.",
                "pageUrl" => "http://localhost" . Router::generateUrl("baker"),
                "orderedPizzas" => $orderedPizzas,
                "statuses" => $statuses,
                "message" => $this->message
            ]
        );
    }

    public function handleRequest(): void
    {
        $this->processData();

        if ($_SERVER["REQUEST_METHOD"] === "GET") {

            $this->message = $_SESSION["baker_message"] ?? "";

            unset($_SESSION["baker_message"]);
        }

        $this->generateResponse();
    }
}
