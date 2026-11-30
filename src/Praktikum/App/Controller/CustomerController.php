<?php
declare(strict_types=1);

require_once __DIR__ . "/../Core/BaseController.php";
require_once __DIR__ . "/../Model/OrderingModel.php";

class CustomerController extends BaseController
{
    private function getData(): array
    {
        $orderId = $_SESSION["ordering_id"] ?? null;

        if ($orderId === null) {
            return [];
        }

        $model = new OrderingModel();

        return $model->getForCustomer((int)$orderId);
    }

    public function generateResponse(): void
    {
        $orderedPizzas = $this->getData();

        $statuses = [
            0 => "Bestellt",
            1 => "Im Ofen",
            2 => "Fertig",
            3 => "Unterwegs",
            4 => "Geliefert"
        ];

        $message = $_SESSION["customer_message"] ?? "";

        unset($_SESSION["customer_message"]);

        $this->renderHtml(
            __DIR__ . "/../View/customer.view.php",
            [
                "pageTitle" => "Kunde",
                "pageDescription" => "Verfolgen Sie den aktuellen Status Ihrer Pizzabestellung.",
                "pageUrl" => "http://localhost" . Router::generateUrl("customer"),
                "orderedPizzas" => $orderedPizzas,
                "statuses" => $statuses,
                "message" => $message
            ]
        );
    }

    public function handleRequest(): void
    {
        $this->generateResponse();
    }
}
