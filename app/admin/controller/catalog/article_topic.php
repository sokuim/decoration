<?php
class ControllerCatalogArticleTopic extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('catalog/article_topic');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('catalog/article_topic');

		$this->getList();
	}

	public function add() {
		$this->load->language('catalog/article_topic');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('catalog/article_topic');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_catalog_article_topic->addTopic($this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('catalog/article_topic', 'user_token=' . $this->session->data['user_token']));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('catalog/article_topic');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('catalog/article_topic');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_catalog_article_topic->editTopic($this->request->get['article_topic_id'], $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('catalog/article_topic', 'user_token=' . $this->session->data['user_token']));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('catalog/article_topic');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('catalog/article_topic');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $article_topic_id) {
				$this->model_catalog_article_topic->deleteTopic($article_topic_id);
			}

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('catalog/article_topic', 'user_token=' . $this->session->data['user_token']));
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
			'href' => $this->url->link('catalog/article_topic', 'user_token=' . $this->session->data['user_token'])
		);

		$data['add'] = $this->url->link('catalog/article_topic/add', 'user_token=' . $this->session->data['user_token']);
		$data['delete'] = $this->url->link('catalog/article_topic/delete', 'user_token=' . $this->session->data['user_token']);

		$data['topics'] = array();

		$results = $this->model_catalog_article_topic->getTopics();

		foreach ($results as $result) {
			$data['topics'][] = array(
				'article_topic_id' => $result['article_topic_id'],
				'name'             => $result['name'],
				'sort_order'       => $result['sort_order'],
				'edit'             => $this->url->link('catalog/article_topic/edit', 'user_token=' . $this->session->data['user_token'] . '&article_topic_id=' . $result['article_topic_id'])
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

		$this->response->setOutput($this->load->view('catalog/article_topic_list', $data));
	}

	protected function getForm() {
		$data['text_form'] = !isset($this->request->get['article_topic_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		$data['error_warning'] = isset($this->error['warning']) ? $this->error['warning'] : '';
		$data['error_name'] = isset($this->error['name']) ? $this->error['name'] : '';

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('catalog/article_topic', 'user_token=' . $this->session->data['user_token'])
		);

		if (!isset($this->request->get['article_topic_id'])) {
			$data['action'] = $this->url->link('catalog/article_topic/add', 'user_token=' . $this->session->data['user_token']);
		} else {
			$data['action'] = $this->url->link('catalog/article_topic/edit', 'user_token=' . $this->session->data['user_token'] . '&article_topic_id=' . $this->request->get['article_topic_id']);
		}

		$data['cancel'] = $this->url->link('catalog/article_topic', 'user_token=' . $this->session->data['user_token']);

		if (isset($this->request->post['name'])) {
			$data['name'] = $this->request->post['name'];
		} elseif (isset($this->request->get['article_topic_id'])) {
			$topic_info = $this->model_catalog_article_topic->getTopic($this->request->get['article_topic_id']);

			$data['name'] = !empty($topic_info) ? $topic_info['name'] : '';
		} else {
			$data['name'] = '';
		}

		if (isset($this->request->post['sort_order'])) {
			$data['sort_order'] = $this->request->post['sort_order'];
		} elseif (isset($this->request->get['article_topic_id'])) {
			$topic_info = $this->model_catalog_article_topic->getTopic($this->request->get['article_topic_id']);

			$data['sort_order'] = !empty($topic_info) ? $topic_info['sort_order'] : 0;
		} else {
			$data['sort_order'] = 0;
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('catalog/article_topic_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'catalog/article_topic')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['name']) < 1) || (utf8_strlen($this->request->post['name']) > 255)) {
			$this->error['name'] = $this->language->get('error_name');
		}

		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'catalog/article_topic')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
}
