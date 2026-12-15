<?php

require_once __DIR__ . "/../Database/database.php";
require_once __DIR__ . "/001_create_users_table.php";
require_once __DIR__ . "/002_create_universities_table.php";
require_once __DIR__ . "/003_create_user_universities_table.php";
require_once __DIR__ . "/004_create_categories_table.php";
require_once __DIR__ . "/005_create_materials_table.php";
require_once __DIR__ . "/006_create_listings_table.php";
require_once __DIR__ . "/007_create_orders_table.php";
require_once __DIR__ . "/008_create_order_items_table.php";
require_once __DIR__ . "/009_create_messages_table.php";
require_once __DIR__ . "/010_create_exchange_requests_table.php";
require_once __DIR__ . "/011_seed_data.php";

$db = Database::connect();

$migrations = [
    new CreateUsersTable(),
    new CreateUniversitiesTable(),
    new CreateUserUniversitiesTable(),
    new CreateCategoriesTable(),
    new CreateMaterialsTable(),
    new CreateListingsTable(),
    new CreateOrdersTable(),
    new CreateOrderItemsTable(),
    new CreateMessagesTable(),
    new CreateExchangeRequestsTable(),
    new SeedData()
];

foreach ($migrations as $migration) {

    try {

        $migration->up($db);

        echo get_class($migration) . " - completed successfully!<br>\n";

    } catch (PDOException $e) {

        echo get_class($migration) . " - skipped: " . $e->getMessage() . "<br>\n";

    }
}
