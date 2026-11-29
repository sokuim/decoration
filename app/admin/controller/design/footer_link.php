<?php
class ControllerDesignFooterLink extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('design/footer_link');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('design/footer_link');

		$this->getList();
	}

	public function add() {
		$this->load->language('design/footer_link');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('design/footer_link');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_design_footer_link->addLink($this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->getListUrl());
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('design/footer_link');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('design/footer_link');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_design_footer_link->editLink($this->request->get['footer_link_id'], $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->getListUrl());
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('design/footer_link');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('design/footer_link');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $footer_link_id) {
				$this->model_design_footer_link->deleteLink($footer_link_id);
			}

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->getListUrl());
		}

		$this->getList();
	}

	protected function getListUrl() {
		$url = 'user_token=' . $this->session->data['user_token'];

		if (isset($this->request->get['footer_group_id']) && $this->request->get['footer_group_id'] !== '') {
			$url .= '&footer_group_id=' . (int)$this->request->get['footer_group_id'];
		}

		return $this->url->link('design/footer_link', $url);
	}

	protected function getList() {
		$filter_footer_group_id = isset($this->request->get['footer_group_id']) ? $this->request->get['footer_group_id'] : '';

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->getListUrl()
		);

		$data['add'] = $this->url->link('design/footer_link/add', 'user_token=' . $this->session->data['user_token'] . ($filter_footer_group_id !== '' ? '&footer_group_id=' . (int)$filter_footer_group_id : ''));
		$data['delete'] = $this->url->link('design/footer_link/delete', 'user_token=' . $this->session->data['user_token'] . ($filter_footer_group_id !== '' ? '&footer_group_id=' . (int)$filter_footer_group_id : ''));
		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('design/footer_group');

		$data['groups'] = $this->model_design_footer_group->getGroups();
		$data['filter_footer_group_id'] = $filter_footer_group_id;

		$data['links'] = array();

		$filter_data = array(
			'filter_footer_group_id' => $filter_footer_group_id
		);

		foreach ($this->model_design_footer_link->getLinks($filter_data) as $result) {
			$data['links'][] = array(
				'footer_link_id' => $result['footer_link_id'],
				'group_name'     => $result['group_name'],
				'text'           => $result['text'],
				'href'           => $result['href'],
				'sort_order'     => $result['sort_order'],
				'edit'           => $this->url->link('design/footer_link/edit', 'user_token=' . $this->session->data['user_token'] . '&footer_link_id=' . $result['footer_link_id'] . ($filter_footer_group_id !== '' ? '&footer_group_id=' . (int)$filter_footer_group_id : ''))
			);
		}

		$data['error_warning'] = isset($this->error['warning']) ? $this->error['warning'] : '';
		$data['success'] = isset($this->session->data['success']) ? $this->session->data['success'] : '';

		if (isset($this->session->data['success'])) {
			unset($this->session->data['success']);
		}

		$data['selected'] = isset($this->request->post['selected']) ? (array)$this->request->post['selected'] : array();

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('design/footer_link_list', $data));
	}

	protected function getForm() {
		$data['text_form'] = !isset($this->request->get['footer_link_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		$data['error_warning'] = isset($this->error['warning']) ? $this->error['warning'] : '';
		$data['error_group'] = isset($this->error['group']) ? $this->error['group'] : '';
		$data['error_text'] = isset($this->error['text']) ? $this->error['text'] : '';
		$data['error_href'] = isset($this->error['href']) ? $this->error['href'] : '';

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->getListUrl()
		);

		if (!isset($this->request->get['footer_link_id'])) {
			$data['action'] = $this->url->link('design/footer_link/add', 'user_token=' . $this->session->data['user_token'] . (isset($this->request->get['footer_group_id']) ? '&footer_group_id=' . (int)$this->request->get['footer_group_id'] : ''));
		} else {
			$data['action'] = $this->url->link('design/footer_link/edit', 'user_token=' . $this->session->data['user_token'] . '&footer_link_id=' . $this->request->get['footer_link_id'] . (isset($this->request->get['footer_group_id']) ? '&footer_group_id=' . (int)$this->request->get['footer_group_id'] : ''));
		}

		$data['cancel'] = $this->getListUrl();

		$this->load->model('design/footer_group');

		$data['groups'] = $this->model_design_footer_group->getGroups();

		$link_info = array();

		if (isset($this->request->get['footer_link_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$link_info = $this->model_design_footer_link->getLink($this->request->get['footer_link_id']);
		}

		if (isset($this->request->post['footer_group_id'])) {
			$data['footer_group_id'] = $this->request->post['footer_group_id'];
		} elseif (!empty($link_info)) {
			$data['footer_group_id'] = $link_info['footer_group_id'];
		} elseif (isset($this->request->get['footer_group_id'])) {
			$data['footer_group_id'] = $this->request->get['footer_group_id'];
		} else {
			$data['footer_group_id'] = 0;
		}

		if (isset($this->request->post['text'])) {
			$data['text'] = $this->request->post['text'];
		} elseif (!empty($link_info)) {
			$data['text'] = $link_info['text'];
		} else {
			$data['text'] = '';
		}

		if (isset($this->request->post['href'])) {
			$data['href'] = $this->request->post['href'];
		} elseif (!empty($link_info)) {
			$data['href'] = $link_info['href'];
		} else {
			$data['href'] = '';
		}

		if (isset($this->request->post['sort_order'])) {
			$data['sort_order'] = $this->request->post['sort_order'];
		} elseif (!empty($link_info)) {
			$data['sort_order'] = $link_info['sort_order'];
		} else {
			$data['sort_order'] = 0;
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('design/footer_link_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'design/footer_link')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if (empty($this->request->post['footer_group_id'])) {
			$this->error['group'] = $this->language->get('error_group');
		}

		if ((utf8_strlen($this->request->post['text']) < 1) || (utf8_strlen($this->request->post['text']) > 255)) {
			$this->error['text'] = $this->language->get('error_text');
		}

		if ((utf8_strlen($this->request->post['href']) < 1) || (utf8_strlen($this->request->post['href']) > 255)) {
			$this->error['href'] = $this->language->get('error_href');
		}

		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'design/footer_link')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
}
