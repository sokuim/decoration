<?php
class ControllerCommonFooter extends Controller {
	public function index() {
		$this->load->language('common/footer');

		// 版权信息：后台设置优先，未配置时使用年份 + 店铺名称
		$copyright_text = trim((string)$this->config->get('config_copyright_text'));

		if ($copyright_text === '') {
			$copyright_text = '© ' . date('Y') . ' ' . $this->config->get('config_name');
		}

		$data['text_footer'] = $copyright_text;

		if ($this->user->isLogged() && isset($this->request->get['user_token']) && ($this->request->get['user_token'] == $this->session->data['user_token'])) {
			$data['text_version'] = sprintf($this->language->get('text_version'), VERSION);
		} else {
			$data['text_version'] = '';
		}
		
		return $this->load->view('common/footer', $data);
	}
}
