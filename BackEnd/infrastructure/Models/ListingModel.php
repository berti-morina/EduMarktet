<?php

require_once __DIR__ . "/../Database/database.php";
require_once __DIR__ . "/../../domain/Entity/SaleListing.php";
require_once __DIR__ . "/../../domain/Entity/FreeListing.php";
require_once __DIR__ . "/../../domain/Entity/ExchangeListing.php";

class ListingModel
{
    private $db;

    private $select = "SELECT l.*, m.type AS material_type, m.material_condition, m.faculty, m.image,
                              m.category_id, m.university_id,
                              c.name AS category_name, un.name AS university_name,
                              u.name AS user_name, u.surname AS user_surname
                       FROM listings l
                       JOIN materials m ON m.material_id = l.material_id
                       JOIN users u ON u.user_id = l.user_id
                       LEFT JOIN categories c ON c.category_id = m.category_id
                       LEFT JOIN universities un ON un.university_id = m.university_id";

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(Listing $listing)
    {
        $price = null;
        $pickupMethod = null;
        $wantedMaterial = null;

        if ($listing instanceof SaleListing) {
            $price = $listing->getPrice();
        } elseif ($listing instanceof FreeListing) {
            $pickupMethod = $listing->getPickupMethod();
        } elseif ($listing instanceof ExchangeListing) {
            $wantedMaterial = $listing->getWantedMaterial();
        }

        $sql = "INSERT INTO listings
                (user_id, material_id, title, description, published_at, status,
                 listing_type, price, pickup_method, wanted_material)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $listing->getUserId(),
            $listing->getMaterialId(),
            $listing->getTitle(),
            $listing->getDescription(),
            $listing->getPublishedAt(),
            $listing->getStatus(),
            $listing->getType(),
            $price,
            $pickupMethod,
            $wantedMaterial
        ]);

        return $this->findById($this->db->lastInsertId());
    }

    public function findAll($filters)
    {
        $sql = $this->select . " WHERE l.status = 'active'";
        $params = [];

        if (!empty($filters["search"])) {
            $sql .= " AND (l.title LIKE ? OR l.description LIKE ? OR c.name LIKE ? OR un.name LIKE ?)";
            $search = "%" . $filters["search"] . "%";
            array_push($params, $search, $search, $search, $search);
        }

        $lists = [
            "type" => "l.listing_type",
            "university" => "m.university_id",
            "category" => "m.category_id",
            "condition" => "m.material_condition"
        ];

        foreach ($lists as $key => $column) {
            if (!empty($filters[$key])) {
                $values = explode(",", $filters[$key]);
                $sql .= " AND $column IN (" . implode(",", array_fill(0, count($values), "?")) . ")";
                $params = array_merge($params, $values);
            }
        }

        if (isset($filters["minPrice"]) && $filters["minPrice"] !== "") {
            $sql .= " AND (l.listing_type <> 'sale' OR l.price >= ?)";
            $params[] = $filters["minPrice"];
        }

        if (isset($filters["maxPrice"]) && $filters["maxPrice"] !== "") {
            $sql .= " AND (l.listing_type <> 'sale' OR l.price <= ?)";
            $params[] = $filters["maxPrice"];
        }

        $sort = $filters["sort"] ?? "";

        if ($sort === "price_asc") {
            $sql .= " ORDER BY l.price IS NULL, l.price ASC";
        } elseif ($sort === "price_desc") {
            $sql .= " ORDER BY l.price DESC";
        } else {
            $sql .= " ORDER BY l.listing_id DESC";
        }

        if (!empty($filters["limit"])) {
            $sql .= " LIMIT " . (int) $filters["limit"];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $sql = str_replace(
            "u.surname AS user_surname",
            "u.surname AS user_surname, u.email AS user_email, u.telephone_number AS user_phone",
            $this->select
        ) . " WHERE l.listing_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function findByUser($userId)
    {
        $stmt = $this->db->prepare($this->select . " WHERE l.user_id = ? ORDER BY l.listing_id DESC");
        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE listings SET status = ? WHERE listing_id = ?");
        $stmt->execute([$status, $id]);
    }

    public function countActive()
    {
        return $this->db->query("SELECT COUNT(*) FROM listings WHERE status = 'active'")->fetchColumn();
    }

    public function countUsers()
    {
        return $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
    }

    public function countUniversities()
    {
        return $this->db->query("SELECT COUNT(*) FROM universities")->fetchColumn();
    }
}
