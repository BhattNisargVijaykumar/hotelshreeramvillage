<?php
/**
 * Data Loader for Hotel Shree Ram Village
 * Loads all site settings, menu categories/items, and management team strictly from MySQL (`shreeramvillage`).
 */

require_once __DIR__ . '/../config/db.php';

/**
 * Safely escape HTML output.
 */
function e($str)
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/**
 * Loads full page data strictly from MySQL database via PDO.
 */
function loadSiteData()
{
    $dbError = null;
    $pdo = getDbConnection($dbError);

    // Empty-safe key structure in case a setting key is missing in site_settings
    $settings = [
        'hotel_name_en'    => '',
        'hotel_name_gu'    => '',
        'tagline_gu'       => '',
        'tagline_en'       => '',
        'address_gu'       => '',
        'address_en'       => '',
        'phone_primary'    => '',
        'phone_secondary'  => '',
        'opening_hours_gu' => '',
        'opening_hours_en' => '',
        'email'            => '',
        'about_gu'         => '',
        'about_en'         => '',
        'map_embed_query'  => '',
    ];

    $categories   = [];
    $items        = [];
    $management   = [];
    $thoughtDishes = [];
    $dbConnected  = false;

    if ($pdo instanceof PDO) {
        try {
            // 1. Site Settings
            $stmt = $pdo->query('SELECT setting_key, setting_value FROM site_settings');
            if ($stmt) {
                while ($row = $stmt->fetch()) {
                    $settings[$row['setting_key']] = (string)$row['setting_value'];
                }
            }

            // 2. Menu Categories
            $catStmt = $pdo->query(
                'SELECT id, slug, name_en, name_gu, image_path
                 FROM menu_categories
                 WHERE is_active = 1
                 ORDER BY sort_order ASC, id ASC'
            );
            $categories = $catStmt ? $catStmt->fetchAll() : [];

            // 3. Menu Items
            $itemStmt = $pdo->query(
                'SELECT id, category_id, name_en, name_gu, description_en, description_gu, price, is_special
                 FROM menu_items
                 WHERE is_available = 1
                 ORDER BY sort_order ASC, id ASC'
            );
            $items = $itemStmt ? $itemStmt->fetchAll() : [];

            // Build dynamic thought-bubble prompts from live DB items
            foreach ($items as $it) {
                if (!empty($it['is_special']) || count($thoughtDishes) < 6) {
                    $thoughtDishes[] = '🤔 ' . $it['name_gu'] . ' (' . $it['name_en'] . ')?';
                }
                if (count($thoughtDishes) >= 6) {
                    break;
                }
            }

            // 4. Management / Owners & Partners
            $mgmtStmt = $pdo->query(
                'SELECT id, name_en, name_gu, role_en, role_gu, photo_path
                 FROM management_team
                 WHERE is_active = 1
                 ORDER BY sort_order ASC, id ASC'
            );
            $management = $mgmtStmt ? $mgmtStmt->fetchAll() : [];

            $dbConnected = true;
        } catch (PDOException $e) {
            $dbError = $e->getMessage();
        }
    }

    // Group menu items by category_id
    $itemsByCategory = [];
    foreach ($items as $item) {
        $cid = (int)$item['category_id'];
        if (!isset($itemsByCategory[$cid])) {
            $itemsByCategory[$cid] = [];
        }
        $itemsByCategory[$cid][] = $item;
    }

    return [
        'db_connected'      => $dbConnected,
        'db_error'          => $dbError,
        'settings'          => $settings,
        'categories'        => $categories,
        'items_by_category' => $itemsByCategory,
        'management'        => $management,
        'thought_dishes'    => $thoughtDishes,
    ];
}
