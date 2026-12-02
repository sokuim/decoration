<?php
class ControllerAccountRegister extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('account/register');

		$this->load->model('account/customer');

		$step = isset($this->request->get['step']) ? (int)$this->request->get['step'] : 1;

		if ($step < 1 || $step > 4) {
			$step = 1;
		}

		// 完了画面：登録後に自動ログインするため、ログイン判定より先に処理する
		if ($step == 4) {
			if (empty($this->session->data['register_complete'])) {
				$this->response->redirect($this->url->link('account/register'));
			}

			unset($this->session->data['register_complete']);

			$this->complete();

			return;
		}

		if ($this->customer->isLogged()) {
			$this->response->redirect($this->url->link('account/account'));
		}

		$email = isset($this->session->data['register_email']) ? (string)$this->session->data['register_email'] : '';
		$register_data = isset($this->session->data['register_data']) ? $this->session->data['register_data'] : array();

		// 前面的步骤数据缺失时回到对应的步骤
		if ($step >= 2 && $email === '') {
			$this->response->redirect($this->url->link('account/register'));
		}

		if ($step == 3 && !$register_data) {
			$this->response->redirect($this->url->link('account/register', 'step=2'));
		}

		if ($this->request->server['REQUEST_METHOD'] == 'POST') {
			if ($step == 1) {
				$redirect = $this->saveEmail();
			} elseif ($step == 2) {
				$redirect = $this->saveInfo($email);
			} else {
				$redirect = $this->createCustomer($register_data);
			}

			if ($redirect) {
				$this->response->redirect($redirect);
			}
		}

		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment.min.js');
		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment-with-locales.min.js');
		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.js');
		$this->document->addStyle('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.css');

		$data['name'] = $this->config->get('config_name');
		$data['home'] = $this->url->link('common/home');
		$data['logo'] = is_file(DIR_IMAGE . $this->config->get('config_logo')) ? $this->config->get('config_url') . 'image/' . $this->config->get('config_logo') : '';
		$data['transparent_logo'] = is_file(DIR_IMAGE . $this->config->get('config_transparent_logo')) ? $this->config->get('config_url') . 'image/' . $this->config->get('config_transparent_logo') : '';
		$data['login'] = $this->url->link('account/login');
		$data['current_step'] = $step;
		$data['register_steps'] = array(
			1 => $this->language->get('text_step_1'),
			2 => $this->language->get('text_step_2'),
			3 => $this->language->get('text_step_3'),
			4 => $this->language->get('text_step_4')
		);

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if ($step == 1) {
			$this->document->setTitle($this->language->get('heading_title_step1'));

			$data['heading_title_step'] = $this->language->get('heading_title_step1');
			$data['action'] = $this->url->link('account/register');
			$data['email'] = isset($this->request->post['email']) ? $this->request->post['email'] : $email;
			$data['error_email'] = isset($this->error['email']) ? $this->error['email'] : '';

			// 会員規約：优先使用后台配置的条款内容（支持换行），留空时使用「会員規約」信息页
			$data['terms_content'] = '';

			$register_terms = (string)$this->config->get('config_register_terms');

			if (trim($register_terms) !== '') {
				$data['terms_content'] = nl2br(htmlspecialchars($register_terms, ENT_QUOTES, 'UTF-8'), false);
			} elseif ($this->config->get('config_account_id')) {
				$this->load->model('catalog/information');

				$information_info = $this->model_catalog_information->getInformation($this->config->get('config_account_id'));

				if ($information_info) {
					$data['terms_content'] = html_entity_decode($information_info['description'], ENT_QUOTES, 'UTF-8');
				}
			}

			$view = 'account/register';
		} elseif ($step == 2) {
			$this->document->setTitle($this->language->get('text_register_info_title'));

			// 页面标题保持步骤名称，页面内标题使用「新規会員情報入力」
			$data['heading_title_step'] = $this->language->get('text_register_info_title');
			$data['action'] = $this->url->link('account/register', 'step=2');
			$data['back'] = $this->url->link('account/register');
			$data['email'] = $email;

			$source = array_merge($register_data, $this->request->post);

			foreach (array('customer_group_id', 'lastname', 'firstname', 'lastname_kana', 'firstname_kana', 'telephone_1', 'telephone_2', 'telephone_3', 'password', 'confirm') as $key) {
				$data[$key] = isset($source[$key]) ? $source[$key] : '';
			}

			if ($data['customer_group_id'] === '') {
				$data['customer_group_id'] = $this->config->get('config_customer_group_id');
			}

			$data['newsletter'] = isset($source['newsletter']) ? $source['newsletter'] : '';

			foreach (array('firstname', 'lastname', 'firstname_kana', 'lastname_kana', 'email', 'telephone', 'password', 'confirm', 'custom_field') as $key) {
				$data['error_' . $key] = isset($this->error[$key]) ? $this->error[$key] : '';
			}

			// 客户组
			$data['customer_groups'] = array();

			if (is_array($this->config->get('config_customer_group_display'))) {
				$this->load->model('account/customer_group');

				$customer_groups = $this->model_account_customer_group->getCustomerGroups();

				foreach ($customer_groups as $customer_group) {
					if (in_array($customer_group['customer_group_id'], $this->config->get('config_customer_group_display'))) {
						$data['customer_groups'][] = $customer_group;
					}
				}
			}

			// 自定义字段
			$data['custom_fields'] = array();

			$this->load->model('account/custom_field');

			$custom_fields = $this->model_account_custom_field->getCustomFields();

			foreach ($custom_fields as $custom_field) {
				if ($custom_field['location'] == 'account') {
					$data['custom_fields'][] = $custom_field;
				}
			}

			if (isset($source['custom_field']['account'])) {
				$data['register_custom_field'] = $source['custom_field']['account'];
			} else {
				$data['register_custom_field'] = array();
			}

			// Captcha
			if ($this->config->get('captcha_' . $this->config->get('config_captcha') . '_status') && in_array('register', (array)$this->config->get('config_captcha_page'))) {
				$data['captcha'] = $this->load->controller('extension/captcha/' . $this->config->get('config_captcha'), $this->error);
			} else {
				$data['captcha'] = '';
			}

			$view = 'account/register_info';
		} else {
			$this->document->setTitle($this->language->get('text_register_confirm_title'));

			// 页面标题保持步骤名称，页面内标题使用「新規会員情報確認」
			$data['heading_title_step'] = $this->language->get('text_register_confirm_title');
			$data['action'] = $this->url->link('account/register', 'step=3');
			$data['back'] = $this->url->link('account/register', 'step=2');
			$data['confirm_rows'] = $this->getConfirmRows($register_data);

			$view = 'account/register_confirm';
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		$data['footer'] = $this->load->controller('common/footer');
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view($view, $data));
	}

	// 第 1 步：会員規約とメールアドレスの確認
	private function saveEmail() {
		$email = isset($this->request->post['email']) ? trim((string)$this->request->post['email']) : '';

		if ((utf8_strlen($email) < 1) || (utf8_strlen($email) > 50) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$this->error['email'] = $this->language->get('error_email');
		} elseif ($this->model_account_customer->getTotalCustomersByEmail($email)) {
			$this->error['warning'] = $this->language->get('error_exists');
		}

		if ($this->error) {
			return '';
		}

		$this->session->data['register_email'] = $email;

		unset($this->session->data['register_data']);

		return $this->url->link('account/register', 'step=2');
	}

	// 第 2 步：会員情報の入力
	private function saveInfo($email) {
		$this->request->post['email'] = $email;

		if ($this->validate()) {
			$this->session->data['register_data'] = $this->request->post;

			return $this->url->link('account/register', 'step=3');
		}

		return '';
	}

	// 第 3 步：会員情報の確認後、登録を実行
	private function createCustomer($data) {
		if ($this->model_account_customer->getTotalCustomersByEmail($data['email'])) {
			$this->error['warning'] = $this->language->get('error_exists');

			return '';
		}

		unset($this->session->data['guest']);

		$customer_id = $this->model_account_customer->addCustomer($data);

		// Clear any previous login attempts for unregistered accounts.
		$this->model_account_customer->deleteLoginAttempts($customer_id);

		$this->customer->login($customer_id, $data['password']);

		// Recently viewed
		recently_viewed_merge($this->customer->getId());

		// Log the IP info
		$this->model_account_customer->addLogin($this->customer->getId(), $this->request->server['REMOTE_ADDR']);

		unset($this->session->data['register_email']);
		unset($this->session->data['register_data']);

		$this->session->data['register_complete'] = true;

		return $this->url->link('account/register', 'step=4');
	}

	// 第 4 步：完了
	private function complete() {
		$this->document->setTitle($this->language->get('heading_title_step4'));

		$data['name'] = $this->config->get('config_name');
		$data['home'] = $this->url->link('common/home');
		$data['logo'] = is_file(DIR_IMAGE . $this->config->get('config_logo')) ? $this->config->get('config_url') . 'image/' . $this->config->get('config_logo') : '';
		$data['transparent_logo'] = is_file(DIR_IMAGE . $this->config->get('config_transparent_logo')) ? $this->config->get('config_url') . 'image/' . $this->config->get('config_transparent_logo') : '';
		$data['current_step'] = 4;
		$data['register_steps'] = array(
			1 => $this->language->get('text_step_1'),
			2 => $this->language->get('text_step_2'),
			3 => $this->language->get('text_step_3'),
			4 => $this->language->get('text_step_4')
		);
		$data['heading_title_step'] = $this->language->get('heading_title_step4');
		$data['account'] = $this->url->link('account/account');
		$data['error_warning'] = '';

		// 完成提示与会员ID展示
		$data['customer_name'] = $this->customer->isLogged() ? get_name($this->customer->getFirstName(), $this->customer->getLastName()) : '';
		$data['customer_email'] = $this->customer->isLogged() ? $this->customer->getEmail() : '';
		$data['complete_message'] = $data['customer_name'] !== ''
			? sprintf($this->language->get('text_complete_message'), $data['customer_name'])
			: $this->language->get('text_complete_message_nomember');

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		$data['footer'] = $this->load->controller('common/footer');
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/register_complete', $data));
	}

	// 确认页面的展示数据
	private function getConfirmRows($data) {
		$rows = array();

		$rows[] = array(
			'label' => $this->language->get('text_confirm_name'),
			'value' => trim($data['lastname'] . ' ' . $data['firstname'])
		);

		$rows[] = array(
			'label' => $this->language->get('text_confirm_kana'),
			'value' => trim($data['lastname_kana'] . ' ' . $data['firstname_kana'])
		);

		$rows[] = array(
			'label' => $this->language->get('entry_email'),
			'value' => $data['email']
		);

		$telephone = $data['telephone_1'] . '-' . $data['telephone_2'] . '-' . $data['telephone_3'];

		$rows[] = array(
			'label' => $this->language->get('text_confirm_tel'),
			'value' => $telephone
		);

		$this->load->model('account/custom_field');

		$customer_group_id = isset($data['customer_group_id']) ? $data['customer_group_id'] : $this->config->get('config_customer_group_id');

		$custom_fields = $this->model_account_custom_field->getCustomFields($customer_group_id);

		foreach ($custom_fields as $custom_field) {
			if ($custom_field['location'] != 'account') {
				continue;
			}

			$value = isset($data['custom_field']['account'][$custom_field['custom_field_id']]) ? $data['custom_field']['account'][$custom_field['custom_field_id']] : '';

			if (in_array($custom_field['type'], array('select', 'radio', 'checkbox'))) {
				$selected = is_array($value) ? $value : array($value);
				$names = array();

				foreach ($custom_field['custom_field_value'] as $custom_field_value) {
					if (in_array($custom_field_value['custom_field_value_id'], $selected)) {
						$names[] = $custom_field_value['name'];
					}
				}

				$value = implode('、', $names);
			} elseif (is_array($value)) {
				$value = implode('、', $value);
			}

			$rows[] = array(
				'label' => $custom_field['name'],
				'value' => $value
			);
		}

		$rows[] = array(
			'label' => $this->language->get('text_confirm_password'),
			'value' => '********'
		);

		$rows[] = array(
			'label' => $this->language->get('entry_newsletter'),
			'value' => !empty($data['newsletter']) ? $this->language->get('text_newsletter_receive') : $this->language->get('text_newsletter_none')
		);

		return $rows;
	}

	private function validate() {
        // お名前：全角5文字以内
        $firstname = trim((string)$this->request->post['firstname']);
        $name_invalid = !preg_match('/^[^\x00-\x7F]+$/u', $firstname) || (utf8_strlen($firstname) > 5);

        if (is_ft()) {
            $lastname = trim((string)$this->request->post['lastname']);
            $name_invalid = $name_invalid || !preg_match('/^[^\x00-\x7F]+$/u', $lastname) || (utf8_strlen($lastname) > 5);
        }

        if ($name_invalid) {
            $this->error['firstname'] = $this->language->get('error_name');
        }

        // フリガナ：全角カタカナ12文字以内
        $firstname_kana = is_katakana(array_get($this->request->post, 'firstname_kana', ''));
        $lastname_kana = is_katakana(array_get($this->request->post, 'lastname_kana', ''));
        if ($firstname_kana === false || $lastname_kana === false || utf8_strlen($firstname_kana) > 12 || utf8_strlen($lastname_kana) > 12) {
            $this->error['firstname_kana'] = $this->language->get('error_kana');
        } else {
            $this->request->post['firstname_kana'] = $firstname_kana;
            $this->request->post['lastname_kana'] = $lastname_kana;
        }

		if ((utf8_strlen(trim($this->request->post['email'])) < 1) || (utf8_strlen($this->request->post['email']) > 50) || !filter_var($this->request->post['email'], FILTER_VALIDATE_EMAIL)) {
			$this->error['email'] = $this->language->get('error_email');
		}

		if ($this->request->post['email'] && $this->model_account_customer->getTotalCustomersByEmail($this->request->post['email'])) {
			$this->error['warning'] = $this->language->get('error_exists');
		}

		$telephone_1 = is_valid_phone_segment(array_get($this->request->post, 'telephone_1', ''), 2, 6);
		$telephone_2 = is_valid_phone_segment(array_get($this->request->post, 'telephone_2', ''), 4, 4);
		$telephone_3 = is_valid_phone_segment(array_get($this->request->post, 'telephone_3', ''), 4, 4);
		if ($telephone_1 === false || $telephone_2 === false || $telephone_3 === false) {
			$this->error['telephone'] = $this->language->get('error_telephone');
		} else {
			$this->request->post['telephone_1'] = $telephone_1;
			$this->request->post['telephone_2'] = $telephone_2;
			$this->request->post['telephone_3'] = $telephone_3;
		}

		// Customer Group
		if (isset($this->request->post['customer_group_id']) && is_array($this->config->get('config_customer_group_display')) && in_array($this->request->post['customer_group_id'], $this->config->get('config_customer_group_display'))) {
			$customer_group_id = $this->request->post['customer_group_id'];
		} else {
			$customer_group_id = $this->config->get('config_customer_group_id');
		}

		// Custom field validation
		$this->load->model('account/custom_field');

		$custom_fields = $this->model_account_custom_field->getCustomFields($customer_group_id);

		foreach ($custom_fields as $custom_field) {
			if ($custom_field['location'] == 'account') {
				if ($custom_field['required'] && empty($this->request->post['custom_field'][$custom_field['location']][$custom_field['custom_field_id']])) {
					$this->error['custom_field'][$custom_field['custom_field_id']] = sprintf($this->language->get('error_custom_field'), $custom_field['name']);
				} elseif (($custom_field['type'] == 'text') && !empty($custom_field['validation']) && !filter_var($this->request->post['custom_field'][$custom_field['location']][$custom_field['custom_field_id']], FILTER_VALIDATE_REGEXP, array('options' => array('regexp' => $custom_field['validation'])))) {
					$this->error['custom_field'][$custom_field['custom_field_id']] = sprintf($this->language->get('error_custom_field'), $custom_field['name']);
				}
			}
		}

		// パスワード：半角英数字・記号8～20文字
		if (!preg_match('/^[\x21-\x7E]{8,20}$/', (string)$this->request->post['password'])) {
			$this->error['password'] = $this->language->get('error_password');
		}

		if ($this->request->post['confirm'] !== $this->request->post['password']) {
			$this->error['confirm'] = $this->language->get('error_confirm');
		}

		// Captcha
		if ($this->config->get('captcha_' . $this->config->get('config_captcha') . '_status') && in_array('register', (array)$this->config->get('config_captcha_page'))) {
			$captcha = $this->load->controller('extension/captcha/' . $this->config->get('config_captcha') . '/validate');

			if ($captcha) {
				$this->error['captcha'] = $captcha;
			}
		}

		return !$this->error;
	}

	// 第 1 步：邮箱可用性校验（供「会員規約に同意して送信する」按钮禁用判断）
	public function checkEmail() {
		$this->load->language('account/register');

		$this->load->model('account/customer');

		$email = isset($this->request->get['email']) ? trim((string)$this->request->get['email']) : '';

		if ((utf8_strlen($email) < 1) || (utf8_strlen($email) > 50) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$json = array('valid' => false, 'exists' => false, 'error' => $this->language->get('error_email'));
		} elseif ($this->model_account_customer->getTotalCustomersByEmail($email)) {
			$json = array('valid' => false, 'exists' => true, 'error' => $this->language->get('error_exists'));
		} else {
			$json = array('valid' => true, 'exists' => false, 'error' => '');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function customfield() {
		$json = array();

		$this->load->model('account/custom_field');

		// Customer Group
		if (isset($this->request->get['customer_group_id']) && is_array($this->config->get('config_customer_group_display')) && in_array($this->request->get['customer_group_id'], $this->config->get('config_customer_group_display'))) {
			$customer_group_id = $this->request->get['customer_group_id'];
		} else {
			$customer_group_id = $this->config->get('config_customer_group_id');
		}

		$custom_fields = $this->model_account_custom_field->getCustomFields($customer_group_id);

		foreach ($custom_fields as $custom_field) {
			$json[] = array(
				'custom_field_id' => $custom_field['custom_field_id'],
				'required'        => $custom_field['required']
			);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

    public function zone() {
        $json = array();

        $this->load->model('localisation/zone');

        $zone_info = $this->model_localisation_zone->getZone($this->request->get['zone_id']);

        if ($zone_info) {
            $this->load->model('localisation/city');

            $json = array(
                'zone_id'   => $zone_info['zone_id'],
                'name'      => $zone_info['name'],
                'city'      => $this->model_localisation_city->getCitiesByZoneId($this->request->get['zone_id']),
                'status'    => $zone_info['status']
            );
        }

        $this->response->setOutput(json_encode($json));
    }

}
