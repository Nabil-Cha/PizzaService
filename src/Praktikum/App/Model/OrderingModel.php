<?php
declare(strict_types=1);

require_once __DIR__ . "/../Core/BaseModel.php";

class OrderingModel extends BaseModel
{
    public function create(string $address, array $articleIds): int
    {
        $this->db->begin_transaction();

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO ordering (address) VALUES (?)"
            );

            $stmt->bind_param("s", $address);
            $stmt->execute();

            $orderId = (int)$this->db->insert_id;

            $stmt->close();

            $stmt = $this->db->prepare(
                "INSERT INTO ordered_article
                    (ordering_id, article_id, status)
                 VALUES (?, ?, 0)"
            );

            foreach ($articleIds as $articleId) {

                $stmt->bind_param("ii", $orderId, $articleId);
                $stmt->execute();
            }

            $stmt->close();

            $this->db->commit();

            return $orderId;

        } catch (Throwable $e) {

            $this->db->rollback();

            throw $e;
        }
    }

public function update(int $id, int $status, string $scope): bool
{
    if ($scope === "pizza") {

        if (!in_array($status, [0, 1, 2], true)) {
            throw new InvalidArgumentException("Ungültiger Pizzastatus.");
        }

        return $this->updatePizzaStatus($id, $status);
    }

    if ($scope === "order") {

        if (!in_array($status, [2, 3, 4], true)) {
            throw new InvalidArgumentException("Ungültiger Lieferstatus.");
        }

        return $this->updateOrderStatus($id, $status);
    }

    throw new InvalidArgumentException("Ungültiger Aktualisierungstyp.");
}

private function updatePizzaStatus(int $id, int $status): bool
{
    $sql = "
        UPDATE ordered_article
        SET status = ?
        WHERE ordered_article_id = ?
          AND status BETWEEN 0 AND 2
    ";

    $stmt = $this->db->prepare($sql);

    $stmt->bind_param("ii", $status, $id);

    $stmt->execute();

    $stmt->close();

    return true;
}

private function updateOrderStatus(int $orderId, int $status): bool
{
    $this->db->begin_transaction();

    try {
        $stmt = $this->db->prepare(
            "SELECT status
             FROM ordered_article
             WHERE ordering_id = ?
             FOR UPDATE"
        );

        $stmt->bind_param("i", $orderId);
        $stmt->execute();

        $result = $stmt->get_result();

        $rows = $result->fetch_all(MYSQLI_ASSOC);

        $result->free();
        $stmt->close();

        if (empty($rows)) {

            $this->db->rollback();

            return false;
        }

        foreach ($rows as $row) {

            if (!in_array((int)$row["status"], [2, 3], true)) {

                $this->db->rollback();

                return false;
            }
        }

        $stmt = $this->db->prepare(
            "UPDATE ordered_article
             SET status = ?
             WHERE ordering_id = ?"
        );

        $stmt->bind_param("ii", $status, $orderId);
        $stmt->execute();
        $stmt->close();

        $this->db->commit();

        return true;

    } catch (Throwable $e) {

        $this->db->rollback();

        throw $e;
    }
}

public function delete(int $orderId): bool
{
    $sql = "
        DELETE FROM ordering
        WHERE ordering_id = ?

        AND EXISTS (
            SELECT 1
            FROM ordered_article
            WHERE ordering_id = ?
        )

        AND NOT EXISTS (
            SELECT 1
            FROM ordered_article
            WHERE ordering_id = ?
              AND status <> 4
        )
    ";

    $stmt = $this->db->prepare($sql);

    $stmt->bind_param(
        "iii",
        $orderId,
        $orderId,
        $orderId
    );

    $stmt->execute();

    $deleted = $stmt->affected_rows > 0;

    $stmt->close();

    return $deleted;
}

    public function getForBaker(): array
    {
        $sql = "
            SELECT
                oa.ordered_article_id AS id,
                a.name,
                oa.status
            FROM ordered_article AS oa
            JOIN article AS a
                ON oa.article_id = a.article_id
            WHERE oa.status BETWEEN 0 AND 2
            ORDER BY oa.ordered_article_id
        ";

        return $this->readPizzas($sql);
    }

    public function getForDriver(): array
    {
        $sql = "
            SELECT
                o.ordering_id AS id,
                o.address,
                a.name,
                a.price,
                oa.status
            FROM ordering AS o
            JOIN ordered_article AS oa
                ON o.ordering_id = oa.ordering_id
            JOIN article AS a
                ON oa.article_id = a.article_id
            WHERE o.ordering_id IN (
                SELECT ordering_id
                FROM ordered_article
                GROUP BY ordering_id
                HAVING MIN(status) BETWEEN 2 AND 3
            )
            ORDER BY o.ordering_id, oa.ordered_article_id
        ";

        $result = $this->db->query($sql);

        $orders = [];

        while ($row = $result->fetch_assoc()) {

            $orderId = (int)$row["id"];
            $status = (int)$row["status"];

            if (!isset($orders[$orderId])) {

                $orders[$orderId] = [
                    "id" => $orderId,
                    "address" => $row["address"],
                    "pizzas" => [],
                    "priceCents" => 0,
                    "status" => $status
                ];
            }

            $orders[$orderId]["pizzas"][] = $row["name"];

            $orders[$orderId]["priceCents"] +=
                (int)round((float)$row["price"] * 100);

            $orders[$orderId]["status"] = min(
                $orders[$orderId]["status"],
                $status
            );
        }

        $result->free();

        foreach ($orders as $orderId => $order) {

            $orders[$orderId]["price"] =
                $order["priceCents"] / 100;

            unset($orders[$orderId]["priceCents"]);
        }

        return array_values($orders);
    }

    public function getForCustomer(int $orderId): array
    {
        $sql = "
            SELECT
                oa.ordered_article_id AS id,
                a.name,
                oa.status
            FROM ordered_article AS oa
            JOIN article AS a
                ON oa.article_id = a.article_id
            WHERE oa.ordering_id = ?
            ORDER BY oa.ordered_article_id
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bind_param("i", $orderId);
        $stmt->execute();

        $result = $stmt->get_result();

        $pizzas = [];

        while ($row = $result->fetch_assoc()) {

            $pizzas[] = [
                "id" => (int)$row["id"],
                "name" => $row["name"],
                "status" => (int)$row["status"]
            ];
        }

        $result->free();
        $stmt->close();

        return $pizzas;
    }

    private function readPizzas(string $sql): array
    {
        $result = $this->db->query($sql);

        $pizzas = [];

        while ($row = $result->fetch_assoc()) {

            $pizzas[] = [
                "id" => (int)$row["id"],
                "name" => $row["name"],
                "status" => (int)$row["status"]
            ];
        }

        $result->free();

        return $pizzas;
    }
}
