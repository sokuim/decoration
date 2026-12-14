<?php
class ControllerCommonHeader extends Controller {
	public function index() {
		// Analytics
		$this->load->model('setting/extension');

		$data['analytics'] = array();

		if ($this->config->get('config_analytics_status')) {
			$analytics = $this->model_setting_extension->getExtensions('analytics');

			foreach ($analytics as $analytic) {
				if ($this->config->get('analytics_' . $analytic['code'] . '_status')) {
					$data['analytics'][] = $this->load->controller('extension/analytics/' . $analytic['code'], $this->config->get('analytics_' . $analytic['code'] . '_status'));
				}
			}
		}

		if (is_file(DIR_IMAGE . $this->config->get('config_icon'))) {
			$this->document->addLink($this->config->get('config_url') . 'image/' . $this->config->get('config_icon'), 'icon');
		}

		$data['title'] = $this->document->getTitle();

		// 全局标题后缀：标题中未包含网站名称时自动追加（支持 {site_name} 占位符）
		$title_suffix = (string)$this->config->get('config_seo_title_suffix');

		if ($data['title'] !== '' && trim($title_suffix) !== '') {
			$site_name = trim(html_entity_decode((string)$this->config->get('config_name'), ENT_QUOTES, 'UTF-8'));
			$title_suffix = str_replace('{site_name}', $site_name, $title_suffix);

			if ($site_name === '' || mb_strpos($data['title'], $site_name) === false) {
				$data['title'] .= $title_suffix;
			}
		}

		$data['base'] = $this->config->get('config_url');
		$data['description'] = $this->document->getDescription();
		$data['keywords'] = $this->document->getKeywords();
		$data['links'] = $this->document->getLinks();
		$data['styles'] = $this->document->getStyles();
		$data['scripts'] = $this->document->getScripts('header');
		$data['lang'] = ($this->language->get('code') == 'ja-jp') ? 'ja' : $this->language->get('code');
		$data['direction'] = $this->language->get('direction');

		$data['name'] = $this->config->get('config_name');

		// 搜索引擎索引策略：账户、结账、搜索等无收录价值的页面不索引
		$route = isset($this->request->get['route']) ? (string)$this->request->get['route'] : 'common/home';

		$data['robots'] = 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';

		foreach (array('account/', 'checkout/', 'affiliate/', 'product/search', 'product/compare', 'information/contact') as $noindex_route) {
			if (strpos($route, rtrim($noindex_route, '/')) === 0) {
				$data['robots'] = 'noindex, follow';
				break;
			}
		}

		// canonical（用于 og:url 与 hreflang）
		$data['canonical'] = '';

		foreach ($this->document->getLinks() as $link) {
			if ($link['rel'] == 'canonical') {
				$data['canonical'] = $link['href'];
				break;
			}
		}

		if (!$data['canonical']) {
			$data['canonical'] = ($this->request->server['HTTPS'] ? 'https://' : 'http://') . $this->request->server['HTTP_HOST'] . strtok($this->request->server['REQUEST_URI'], '?');
		}

		$data['og_locale'] = 'ja_JP';

		// Schema.org JSON-LD
		$data['structured_data'] = '';

		foreach ($this->document->getStructuredData() as $structured_data) {
			$data['structured_data'] .= '<script type="application/ld+json">' . json_encode($structured_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) . '</script>' . "\n";
		}

		// Facebook share meta tag
		$this->load->model('tool/image');

		$facebook_share_image_width = 600;
		$facebook_share_image_height = 315;

		if($this->document->getImage()){
			$facebook_share_image = $this->model_tool_image->resize($this->document->getImage(), $facebook_share_image_width, $facebook_share_image_height);
		} else {
			$facebook_share_image = $this->model_tool_image->resize($this->config->get('config_logo'), $facebook_share_image_width, $facebook_share_image_height);
		}

		$data['facebook_site_name'] = $data['name'];
		$data['facebook_share_url'] = html_entity_decode($data['canonical'], ENT_QUOTES, 'UTF-8');
		$data['facebook_share_type'] = ($this->document->getType()) ? $this->document->getType() : 'website';
		$data['config_analytics_status'] = $this->config->get('config_analytics_status') ?? 0;
		$data['facebook_share_title'] = $this->document->getTitle();
		$data['facebook_share_description'] = $this->document->getDescription();
		$data['facebook_share_image'] = $facebook_share_image;
		$data['facebook_share_image_width'] = $facebook_share_image_width;
		$data['facebook_share_image_height'] = $facebook_share_image_height;
		$data['facebook_product_price_amount'] = number_format((float)$this->document->getPrice(), 0, '.', '');
		$data['facebook_product_price_currency'] = $this->config->get('config_currency');

		if (is_file(DIR_IMAGE . $this->config->get('config_logo'))) {
			$data['logo'] = $this->config->get('config_url') . 'image/' . $this->config->get('config_logo');
		} else {
			$data['logo'] = '';
		}

		// For page specific css
		if (isset($this->request->get['route'])) {
		    $data['class'] = str_replace('/', '-', $this->request->get['route']);
		} else {
		    $data['class'] = 'common-home';
		}

		$this->load->language('common/header');

		// Wishlist
		if ($this->customer->isLogged()) {
			$this->load->model('account/wishlist');

			$data['wishlist_total'] = $this->model_account_wishlist->getTotalWishlist();
			$data['text_wishlist'] = sprintf($this->language->get('text_wishlist'), $data['wishlist_total']);
		} else {
			$data['wishlist_total'] = (isset($this->session->data['wishlist']) ? count($this->session->data['wishlist']) : 0);
			$data['text_wishlist'] = sprintf($this->language->get('text_wishlist'), $data['wishlist_total']);
		}

		// 登录后收藏弹层：最新 5 个商品
		$data['wishlist_products'] = array();

		if ($this->customer->isLogged() && $data['wishlist_total'] > 0) {
			$this->load->model('catalog/product');
			$this->load->model('tool/image');

			$image_width = $this->config->get('theme_' . $this->config->get('config_theme') . '_image_wishlist_width');
			$image_height = $this->config->get('theme_' . $this->config->get('config_theme') . '_image_wishlist_height');

			foreach ($this->model_account_wishlist->getLatestWishlist(5) as $wishlist_item) {
				$product_info = $this->model_catalog_product->getProduct($wishlist_item['product_id']);

				if (!$product_info) {
					continue;
				}

				if ($product_info['image']) {
					$thumb = $this->model_tool_image->resize($product_info['image'], $image_width, $image_height);
				} else {
					$thumb = $this->model_tool_image->resize('placeholder.png', $image_width, $image_height);
				}

				$price = $this->currency->format($this->tax->calculate($product_info['price'], $product_info['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']);

				$data['wishlist_products'][] = array(
					'product_id'   => $product_info['product_id'],
					'thumb'        => $thumb,
					'name'         => $product_info['name'],
					'manufacturer' => $product_info['manufacturer'],
					'price'        => $price,
					'href'         => $this->url->link('product/product', 'product_id=' . $product_info['product_id'])
				);
			}
		}

		$data['text_logged'] = sprintf($this->language->get('text_logged'), $this->url->link('account/account'), get_name($this->customer->getFirstName(), $this->customer->getLastName()), $this->url->link('account/logout'));

		// 登录后账号名称（姓 名）
		$data['customer_name'] = get_name($this->customer->getFirstName(), $this->customer->getLastName());

		$data['home'] = $this->url->link('common/home');
		$data['wishlist'] = $this->url->link('account/wishlist');
		$data['search_page'] = $this->url->link('product/search');
		$data['logged'] = $this->customer->isLogged();
		$data['account'] = $this->url->link('account/account');
		$data['register'] = $this->url->link('account/register');
		$data['login'] = $this->url->link('account/login');
		$data['order'] = $this->url->link('account/order');
		$data['transaction'] = $this->url->link('account/transaction');
		$data['download'] = $this->url->link('account/download');
		$data['newsletter'] = $this->url->link('account/newsletter');
		$data['logout'] = $this->url->link('account/logout');
		$data['shopping_cart'] = $this->url->link('checkout/cart');
		$data['checkout'] = $this->url->link('checkout/checkout');
		$data['contact'] = $this->url->link('information/contact');
		$data['telephone'] = $this->config->get('config_telephone');
		$data['topbar_message'] = $this->config->get('config_topbar_message');
		$data['store_email'] = $this->config->get('config_email');

		$data['search'] = $this->load->controller('common/search');
		$data['cart'] = $this->load->controller('common/cart');
		$data['menu'] = $this->load->controller('common/menu');

		// 顶部菜单下拉：链接与最近浏览商品
		$data['manufacturer'] = $this->url->link('product/manufacturer');
		$data['article'] = $this->url->link('information/article');
		$data['menu_special'] = $this->url->link('product/special');
		$data['menu_featured'] = $this->url->link('product/featured');
		$data['menu_contact'] = $this->url->link('information/contact');

		$data['menu_collect'] = '';
		$this->load->model('setting/module');
		$collect_modules = $this->model_setting_module->getModulesByCode('collect');

		if ($collect_modules) {
			$data['menu_collect'] = $this->url->link('collect/index', 'module_id=' . $collect_modules[0]['module_id']);
		}

		if (!$data['menu_collect']) {
			$data['menu_collect'] = $data['menu_featured'];
		}

		$this->load->model('account/product_viewed');

		if ($this->customer->isLogged()) {
			$viewed_ids = $this->model_account_product_viewed->getViewedIds($this->customer->getId(), 6);
		} else {
			$viewed_ids = recently_viewed_get_ids();
		}

		$data['menu_recent_products'] = array();

		if ($viewed_ids) {
			$this->load->model('catalog/product');

			foreach ($this->model_account_product_viewed->getProductsByIds($viewed_ids) as $result) {
				$product = $this->model_catalog_product->handleSingleProduct($result, 120, 120);

				$data['menu_recent_products'][] = array(
					'name'  => $product['name'],
					'thumb' => $product['thumb'],
					'href'  => $product['href']
				);
			}
		}

		// header 菜单按钮下拉内容
		$data['nav_links'] = $this->config->get('config_nav_links');

		if (!is_array($data['nav_links'])) {
			$data['nav_links'] = array();
		}

		// 顶部广告：仅首页显示；顶部链接：所有页面显示
		$data['top_ad'] = '';
		$data['top_links'] = '';

		$this->load->model('setting/module');

		if ($route == 'common/home') {
			foreach ($this->model_setting_module->getModulesByCode('top_ad') as $top_ad_module) {
				$top_ad_setting = $top_ad_module['setting'] ? json_decode($top_ad_module['setting'], true) : array();

				$top_ad = $this->load->controller('extension/module/top_ad', $top_ad_setting);

				if ($top_ad) {
					$data['top_ad'] = $top_ad;
					break;
				}
			}
		}

		foreach ($this->model_setting_module->getModulesByCode('top_links') as $top_links_module) {
			$top_links_setting = $top_links_module['setting'] ? json_decode($top_links_module['setting'], true) : array();

			$top_links = $this->load->controller('extension/module/top_links', $top_links_setting);

			if ($top_links) {
				$data['top_links'] = $top_links;
				break;
			}
		}

        // modal view, no header logo, menu etc.
        $data['modal'] = array_get($this->request->get, 'modal');

		return $this->load->view('common/header', $data);
	}
}
