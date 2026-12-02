<?php
class ControllerCommonMenu extends Controller {
	public function index() {
		$this->load->language('common/menu');

		if ($this->config->get('config_welcome_text')) {
			$data['text_welcome'] = $this->config->get('config_welcome_text');
		}

		$data['home'] = $this->url->link('common/home');
		$data['logo'] = is_file(DIR_IMAGE . $this->config->get('config_logo')) ? $this->config->get('config_url') . 'image/' . $this->config->get('config_logo') : '';

		$data['nav_links'] = $this->config->get('config_nav_links');
		if (!is_array($data['nav_links'])) {
			$data['nav_links'] = array();
		}

		$data['drawer_menu'] = $this->config->get('config_drawer_menu');
		if (!is_array($data['drawer_menu'])) {
			$data['drawer_menu'] = array();
		}

		$data['logged'] = $this->customer->isLogged();

		$data['login'] = $this->url->link('account/login');
		$data['register'] = $this->url->link('account/register');
		$data['account'] = $this->url->link('account/account');
		$data['logout'] = $this->url->link('account/logout');
		$data['wishlist'] = $this->url->link('account/wishlist');
		$data['article'] = $this->url->link('information/article');
		$data['newsletter'] = $this->url->link('account/newsletter');
		$data['category_list'] = $this->url->link('product/category_list');
		$data['manufacturer'] = $this->url->link('product/manufacturer');
		$data['search_page'] = $this->url->link('product/search');

		// 一级分类（抽屉内「カテゴリ」展开）
		$this->load->model('catalog/category');

		$data['categories'] = array();

		foreach ($this->model_catalog_category->getCategories(0) as $category) {
			$data['categories'][] = array(
				'name' => $category['name'],
				'href' => $this->url->link('product/category', 'path=' . $category['category_id'])
			);
		}

		// 最近浏览的商品
		$this->load->model('account/product_viewed');

		if ($this->customer->isLogged()) {
			$viewed_ids = $this->model_account_product_viewed->getViewedIds($this->customer->getId(), 10);
		} else {
			$viewed_ids = recently_viewed_get_ids();
		}

		$data['recent_products'] = array();

		if ($viewed_ids) {
			$this->load->model('catalog/product');

			foreach ($this->model_account_product_viewed->getProductsByIds($viewed_ids) as $result) {
				$data['recent_products'][] = $this->model_catalog_product->handleSingleProduct($result, 160, 160);
			}
		}

		// 特集一覧（取第一个特集模块）
		$this->load->model('setting/module');

		$data['collect'] = '';

		$collect_modules = $this->model_setting_module->getModulesByCode('collect');

		if ($collect_modules) {
			$data['collect'] = $this->url->link('collect/index', 'module_id=' . $collect_modules[0]['module_id']);
		}

		return $this->load->view('common/menu', $data);
	}
}
