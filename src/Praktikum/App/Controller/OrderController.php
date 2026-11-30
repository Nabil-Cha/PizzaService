<?php
declare(strict_types=1);

require_once __DIR__ . "/../Core/BaseController.php";
require_once __DIR__ . "/../Model/ArticleModel.php";
require_once __DIR__ . "/../Model/OrderingModel.php";

class OrderController extends BaseController
{
    private string $message = "";

    public function processData(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            return;
        }

        $address = $_POST["adresse"] ?? "";
        $cart = $_POST["warenkorb"] ?? [];

        if (!is_string($address)) {
            http_response_code(400);
            $this->message = "Ungültige Lieferadresse.";
            return;
        }

        $address = trim($address);

        if (preg_match('/\A.{1,200}\z/us', $address) !== 1) {
            http_response_code(400);
            $this->message = "Bitte geben Sie eine gültige Lieferadresse ein (maximal 200 Zeichen).";
            return;
        }

        if (!is_array($cart) || empty($cart)) {
            http_response_code(400);
            $this->message = "Bitte wählen Sie mindestens eine Pizza aus.";
            return;
        }

        $availableIds = array_map(
            "intval",
            array_column($this->getData(), "id")
        );

        $articleIds = [];

        foreach ($cart as $value) {

            $articleId = filter_var(
                $value,
                FILTER_VALIDATE_INT
            );

            if ($articleId === false ||
                !in_array($articleId, $availableIds, true)) {

                http_response_code(400);
                $this->message = "Ein ausgewählter Artikel ist ungültig.";
                return;
            }

            $articleIds[] = $articleId;
        }

        $model = new OrderingModel();

        $orderId = $model->create($address, $articleIds);

        $_SESSION["ordering_id"] = $orderId;

        $_SESSION["customer_message"] = "Ihre Bestellung wurde erfolgreich gespeichert.";

        header("Location: " . Router::generateUrl("customer"), true, 303);
        exit;
    }

    private function getData(): array
    {
        $model = new ArticleModel();

        return $model->getAll();
    }

    public function generateResponse(): void
    {
        $pizzas = $this->getData();

        $exampleTotal = array_sum(
            array_column($pizzas, "price")
        );

        $this->renderHtml(
            __DIR__ . "/../View/order.view.php",
            [
                "pageTitle" => "Bestellung",
                "pageDescription" => "Wählen und bestellen Sie Ihre Lieblingspizza bei unserem Pizzaservice.",
                "pageUrl" => "http://localhost" . Router::generateUrl("order"),
                "pizzas" => $pizzas,
                "exampleTotal" => $exampleTotal,
                "message" => $this->message
            ]
        );
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}
