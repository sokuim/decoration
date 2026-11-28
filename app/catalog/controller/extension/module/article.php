<?php
class ControllerExtensionModuleArticle extends Controller {
	public function index($setting) {
		if (empty($setting['article'])) {
			return;
		}

		$this->load->language('extension/module/article');
		$this->load->model('catalog/article');
		$this->load->model('tool/image');

		$heading = isset($setting['heading']) ? trim(html_entity_decode((string)$setting['heading'], ENT_QUOTES, 'UTF-8')) : '';

		$data['heading_title'] = $heading;
		$data['more_href'] = $this->url->link('information/article');
		$data['more_text'] = $this->language->get('text_view_all');
		$data['articles'] = array();

		foreach ($this->model_catalog_article->getArticlesByIds($setting['article']) as $result) {
			$description = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($result['description'], ENT_QUOTES, 'UTF-8'))));

			if (utf8_strlen($description) > 90) {
				$description = utf8_substr($description, 0, 90) . '…';
			}

			$image = '';

			if (!empty($result['image']) && is_file(DIR_IMAGE . $result['image'])) {
				$image = $this->model_tool_image->resize($result['image'], 600, 338);
			}

			$data['articles'][] = array(
				'article_id'  => $result['article_id'],
				'title'       => html_entity_decode($result['title'], ENT_QUOTES, 'UTF-8'),
				'description' => $description,
				'date_added'  => date('Y.m.d', strtotime($result['date_added'])),
				'image'       => $image,
				'href'        => $this->url->link('information/article/info', 'article_id=' . $result['article_id'])
			);
		}

		if (!$data['articles']) {
			return;
		}

		return $this->load->view('extension/module/article', $data);
	}
}
