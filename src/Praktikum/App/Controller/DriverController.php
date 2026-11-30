<?php
declare(strict_types=1);

require_once __DIR__ . "/../Core/BaseController.php";
require_once __DIR__ . "/../Model/OrderingModel.php";

class DriverController extends BaseController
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

            $orderId = filter_var($id, FILTER_VALIDATE_INT);
            $status = filter_var($value, FILTER_VALIDATE_INT);

            if ($orderId === false ||
                $orderId <= 0 ||
                $status === false ||
                !in_array($status, [2, 3, 4], true)) {

                http_response_code(400);
                $this->message = "Ungültige Lieferstatusdaten.";
                return;
            }

            $updates[$orderId] = $status;
        }

        $model = new OrderingModel();

        $skipped = false;

        foreach ($updates as $orderId => $status) {

            $updated = $model->update(
                $orderId,
                $status,
                "order"
            );

            if (!$updated) {

                $skipped = true;
                continue;
            }

            if ($status === 4) {

                if (!$model->delete($orderId)) {
                    $skipped = true;
                }
            }
        }

        if ($skipped) {

            $_SESSION["driver_message"] =
                "Einige Bestellungen konnten nicht verarbeitet werden.";

        } else {

            $_SESSION["driver_message"] =
                "Die Lieferstatusdaten wurden erfolgreich verarbeitet.";
        }

        header("Location: " . Router::generateUrl("driver"), true, 303);
        exit;
    }

    private function getData(): array
    {
        $model = new OrderingModel();

        return $model->getForDriver();
    }

    public function generateResponse(): void
    {
        $orders = $this->getData();

        $statuses = [
            2 => "Fertig",
            3 => "Unterwegs",
            4 => "Geliefert"
        ];

        $this->renderHtml(
            __DIR__ . "/../View/driver.view.php",
            [
                "pageTitle" => "Fahrer",
                "pageDescription" => "Übersicht der auszuliefernden Bestellungen und ihres Lieferstatus.",
                "pageUrl" => "http://localhost" . Router::generateUrl("driver"),
                "orders" => $orders,
                "statuses" => $statuses,
                "message" => $this->message
            ]
        );
    }

    public function handleRequest(): void
    {
        $this->processData();

        if ($_SERVER["REQUEST_METHOD"] === "GET") {

            $this->message = $_SESSION["driver_message"] ?? "";

            unset($_SESSION["driver_message"]);
        }

        $this->generateResponse();
    }
}
