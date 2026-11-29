<?php
class ControllerDesignFooterGroup extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('design/footer_group');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('design/footer_group');

		$this->getList();
	}

	public function add() {
		$this->load->language('design/footer_group');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('design/footer_group');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_design_footer_group->addGroup($this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('design/footer_group', 'user_token=' . $this->session->data['user_token']));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('design/footer_group');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('design/footer_group');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_design_footer_group->editGroup($this->request->get['footer_group_id'], $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('design/footer_group', 'user_token=' . $this->session->data['user_token']));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('design/footer_group');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('design/footer_group');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $footer_group_id) {
				$this->model_design_footer_group->deleteGroup($footer_group_id);
			}

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('design/footer_group', 'user_token=' . $this->session->data['user_token']));
		}

		$this->getList();
	}

	protected function getList() {
		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('design/footer_group', 'user_token=' . $this->session->data['user_token'])
		);

		$data['add'] = $this->url->link('design/footer_group/add', 'user_token=' . $this->session->data['user_token']);
		$data['delete'] = $this->url->link('design/footer_group/delete', 'user_token=' . $this->session->data['user_token']);

		$data['groups'] = array();

		foreach ($this->model_design_footer_group->getGroups() as $result) {
			$data['groups'][] = array(
				'footer_group_id' => $result['footer_group_id'],
				'name'            => $result['name'],
				'sort_order'      => $result['sort_order'],
				'link_count'      => $result['link_count'],
				'edit'            => $this->url->link('design/footer_group/edit', 'user_token=' . $this->session->data['user_token'] . '&footer_group_id=' . $result['footer_group_id']),
				'links'           => $this->url->link('design/footer_link', 'user_token=' . $this->session->data['user_token'] . '&footer_group_id=' . $result['footer_group_id'])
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

		$this->response->setOutput($this->load->view('design/footer_group_list', $data));
	}

	protected function getForm() {
		$data['text_form'] = !isset($this->request->get['footer_group_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		$data['error_warning'] = isset($this->error['warning']) ? $this->error['warning'] : '';
		$data['error_name'] = isset($this->error['name']) ? $this->error['name'] : '';

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('design/footer_group', 'user_token=' . $this->session->data['user_token'])
		);

		if (!isset($this->request->get['footer_group_id'])) {
			$data['action'] = $this->url->link('design/footer_group/add', 'user_token=' . $this->session->data['user_token']);
		} else {
			$data['action'] = $this->url->link('design/footer_group/edit', 'user_token=' . $this->session->data['user_token'] . '&footer_group_id=' . $this->request->get['footer_group_id']);
		}

		$data['cancel'] = $this->url->link('design/footer_group', 'user_token=' . $this->session->data['user_token']);

		$group_info = array();

		if (isset($this->request->get['footer_group_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$group_info = $this->model_design_footer_group->getGroup($this->request->get['footer_group_id']);
		}

		if (isset($this->request->post['name'])) {
			$data['name'] = $this->request->post['name'];
		} elseif (!empty($group_info)) {
			$data['name'] = $group_info['name'];
		} else {
			$data['name'] = '';
		}

		if (isset($this->request->post['sort_order'])) {
			$data['sort_order'] = $this->request->post['sort_order'];
		} elseif (!empty($group_info)) {
			$data['sort_order'] = $group_info['sort_order'];
		} else {
			$data['sort_order'] = 0;
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('design/footer_group_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'design/footer_group')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['name']) < 1) || (utf8_strlen($this->request->post['name']) > 255)) {
			$this->error['name'] = $this->language->get('error_name');
		}

		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'design/footer_group')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
}
