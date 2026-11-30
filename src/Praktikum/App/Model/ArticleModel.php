<?php
declare(strict_types=1);

require_once __DIR__ . "/../Core/BaseModel.php";

class ArticleModel extends BaseModel
{
    public function getAll(): array
    {
        $sql = "
            SELECT article_id AS id, name, picture, price
            FROM article
            ORDER BY article_id
        ";

        $result = $this->db->query($sql);

        $articles = $result->fetch_all(MYSQLI_ASSOC);

        $result->free();

        return $articles;
    }
}
