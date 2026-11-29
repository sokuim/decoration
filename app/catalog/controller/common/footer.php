<?php
class ControllerCommonFooter extends Controller {
	public function index() {
		$this->load->language('common/footer');

		$this->load->model('design/footer');

		$data['footer_groups'] = $this->model_design_footer->getFooterGroups();

		$data['name'] = $this->config->get('config_name');
		$data['logo'] = is_file(DIR_IMAGE . $this->config->get('config_logo')) ? $this->config->get('config_url') . 'image/' . $this->config->get('config_logo') : '';
		$data['transparent_logo'] = is_file(DIR_IMAGE . $this->config->get('config_transparent_logo')) ? $this->config->get('config_url') . 'image/' . $this->config->get('config_transparent_logo') : '';

		// Logo 右侧显示的信息页链接
		$this->load->model('catalog/information');

		$data['informations'] = array();

		foreach ($this->model_catalog_information->getInformations() as $result) {
			if ($result['bottom']) {
				$data['informations'][] = array(
					'title' => $result['title'],
					'href'  => $this->url->link('information/information', 'information_id=' . $result['information_id'])
				);
			}
		}

		$data['wishlist'] = $this->url->link('account/wishlist');

		// 版权信息：后台未配置时使用默认格式
		$data['copyright_text'] = trim((string)$this->config->get('config_copyright_text'));

		if ($data['copyright_text'] === '') {
			$data['copyright_text'] = '© ' . date('Y') . ' ' . $this->config->get('config_name');
		}

		// Cookie 提示
		$data['privacy_policy_url'] = $this->config->get('config_privacy_policy_url');
		$data['cookie_notice_show'] = !isset($this->request->cookie['cookie_notice_accepted']);

		// Whos Online
		if ($this->config->get('config_customer_online')) {
			$this->load->model('tool/online');

			if (isset($this->request->server['REMOTE_ADDR'])) {
				$ip = $this->request->server['REMOTE_ADDR'];
			} else {
				$ip = '';
			}

			if (isset($this->request->server['HTTP_HOST']) && isset($this->request->server['REQUEST_URI'])) {
				$url = ($this->request->server['HTTPS'] ? 'https://' : 'http://') . $this->request->server['HTTP_HOST'] . $this->request->server['REQUEST_URI'];
			} else {
				$url = '';
			}

			if (isset($this->request->server['HTTP_REFERER'])) {
				$referer = $this->request->server['HTTP_REFERER'];
			} else {
				$referer = '';
			}

			$this->model_tool_online->addOnline($ip, $this->customer->getId(), $url, $referer);
		}

		$data['scripts'] = $this->document->getScripts('footer');

        // modal view, no header logo, menu etc.
        $data['modal'] = array_get($this->request->get, 'modal');

        return $this->load->view('common/footer', $data);
	}
}
