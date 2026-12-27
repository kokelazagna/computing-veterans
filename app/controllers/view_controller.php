<?php
require_once __DIR__ . '/../config/base_path.php';
	
	function handleViewRequest($action, $conn = null){
		// Make connection available globally
		if ($conn) {
			$GLOBALS['conn'] = $conn;
		}
		switch($action){
			case 'cc':
				require_once __DIR__ .'/../views/pages/services/cloud_computing.html';
			break;

			case 'inc':
				require_once __DIR__ .'/../views/pages/services/internt_connectivity.html';
			break;
			
			case 'igsar':
				require_once __DIR__ .'/../views/pages/services/sales_repairs.html';
			break;

			case 'ov':
				require_once __DIR__ .'/../views/pages/services/online_visibility.html';
			break;

			case 'oss':
				require_once __DIR__ .'/../views/pages/services/office_ecurity_systems.html';
			break;

			case 'iaat':
				require_once __DIR__ .'/../views/pages/services/advisory_training.html';
			break;

			case 'dashboard':
				require_once __DIR__ .'/../views/dashboard.php';
			break;

			case 'manageService':
				require_once __DIR__ .'/../views/manage_service.php';
			break;

			case 'addService':
				require_once __DIR__ .'/../views/add_service.php';
			break;

			case 'service':
				require_once __DIR__ .'/../views/pages/services/service_detail.php';
			break;

			case 'manageProduct':
				require_once __DIR__ .'/../views/manage_product.php';
			break;

			case 'addProduct':
				require_once __DIR__ .'/../views/add_product.php';
			break;

			case 'manageCategory':
				require_once __DIR__ .'/../views/manage_category.php';
			break;

			case 'addCategory':
				require_once __DIR__ .'/../views/add_category.php';
			break;

			case 'manageNews':
				require_once __DIR__ .'/../views/manage_news.php';
			break;

			case 'addNews':
				require_once __DIR__ .'/../views/add_news.php';
			break;

			case 'manageNewsCategory':
				require_once __DIR__ .'/../views/manage_news_category.php';
			break;

			case 'products':
				require_once __DIR__ .'/../views/pages/products/product_catalog.php';
			break;

			case 'news':
				require_once __DIR__ .'/../views/pages/news/news_list.php';
			break;

			case 'article':
				// Get slug or ID from URL
				$url = trim($_GET['url'] ?? '');
				
				// Filter out empty parts and 'cv' base path (same as route.php)
				$urlParts = array_filter(explode('/', $url), function($part) {
					return !empty($part) && strtolower($part) !== 'cv';
				});
				$urlParts = array_values($urlParts); // Re-index
				
				// URL can be: news/slug OR news/article/id
				// After filtering: ['news', 'slug'] OR ['news', 'article', 'id']
				$identifier = '';
				if (count($urlParts) >= 2) {
					if ($urlParts[0] === 'news') {
						if (isset($urlParts[1])) {
							if ($urlParts[1] === 'article' && isset($urlParts[2])) {
								$identifier = $urlParts[2]; // ID from news/article/123
							} else {
								$identifier = $urlParts[1]; // Slug from news/some-slug
							}
						}
					}
				}
				
				if (empty($identifier)) {
					header('Location: ' . baseUrl('view/news'));
					exit;
				}
				
				require_once __DIR__ .'/../views/pages/news/article_detail.php';
			break;

			case 'csr':
				// Check if it's a detail page (view/csr/program/1 or view/csr/impact/1)
				$url = trim($_GET['url'] ?? '');
				
				// Filter out empty parts and 'cv' base path
				$urlParts = array_filter(explode('/', $url), function($part) {
					return !empty($part) && strtolower($part) !== 'cv';
				});
				$urlParts = array_values($urlParts); // Re-index
				
				// URL structure after filtering: ['view', 'csr', 'program', '1'] or ['view', 'csr', 'impact', '1']
				// If we have 4 parts and the 3rd part is 'program' or 'impact', it's a detail page
				if (count($urlParts) >= 4 && isset($urlParts[2]) && isset($urlParts[3])) {
					$subType = $urlParts[2]; // 'program' or 'impact'
					$itemId = $urlParts[3]; // ID
					
					if (($subType === 'program' || $subType === 'impact') && is_numeric($itemId)) {
						require_once __DIR__ .'/../views/pages/csr/csr_detail.php';
						break;
					}
				}
				
				// Default: show CSR list page
				require_once __DIR__ .'/../views/pages/csr.php';
			break;

			case 'manageCsr':
				require_once __DIR__ .'/../views/manage_csr.php';
			break;

			case 'addCsr':
				require_once __DIR__ .'/../views/add_csr.php';
			break;

			case 'manageUser':
				// Only admins can access manage users page
				if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
					header('Location: ' . baseUrl('view/dashboard'));
					exit;
				}
				require_once __DIR__ .'/../views/manage_user.php';
			break;

			case 'addUser':
				if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
					header('Location: ' . baseUrl('view/dashboard'));
					exit;
				}
				require_once __DIR__ .'/../views/add_user.php';
			break;
			

			default:
				http_response_code(404);
			break;
				}
	}

 ?>