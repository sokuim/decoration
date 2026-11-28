<?php
class ModelCatalogArticle extends Model {
	public function getArticle($article_id) {
		$query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "article WHERE article_id = '" . (int)$article_id . "' AND status = '1'");

		return $query->row;
	}

	public function getArticles($data = array()) {
		$sql = "SELECT * FROM " . DB_PREFIX . "article WHERE status = '1'";

		if (!empty($data['filter_article_category_id'])) {
			$sql .= " AND article_category_id = '" . (int)$data['filter_article_category_id'] . "'";
		}

		$sort_data = array(
			'title',
			'sort_order',
			'date_added'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY date_added";
		}

		if (isset($data['order']) && ($data['order'] == 'ASC')) {
			$sql .= " ASC";
		} else {
			$sql .= " DESC";
		}

		if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) {
				$data['start'] = 0;
			}

			if ($data['limit'] < 1) {
				$data['limit'] = 10;
			}

			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}

		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function getArticleCategory($article_category_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "article_category WHERE article_category_id = '" . (int)$article_category_id . "' AND status = '1'");

		return $query->row;
	}

	public function getArticleCategories() {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "article_category WHERE status = '1' ORDER BY sort_order, name ASC");

		return $query->rows;
	}

	public function getTopics() {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "article_topic WHERE status = '1' ORDER BY sort_order ASC, name ASC");

		return $query->rows;
	}

	public function getCategoriesByTopic($article_topic_id) {
		$query = $this->db->query("SELECT ac.* FROM " . DB_PREFIX . "article_category ac LEFT JOIN " . DB_PREFIX . "article_category_to_topic act ON (ac.article_category_id = act.article_category_id) WHERE act.article_topic_id = '" . (int)$article_topic_id . "' AND ac.status = '1' ORDER BY ac.sort_order ASC, ac.name ASC");

		return $query->rows;
	}

	public function getArticleProducts($article_id) {
		$products = array();

		$query = $this->db->query("SELECT product_id FROM " . DB_PREFIX . "article_to_product WHERE article_id = '" . (int)$article_id . "'");

		foreach ($query->rows as $row) {
			$products[] = (int)$row['product_id'];
		}

		return $products;
	}

	public function getArticlesByIds($article_ids) {
		$article_ids = array_map('intval', (array)$article_ids);

		if (!$article_ids) {
			return array();
		}

		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "article WHERE article_id IN (" . implode(',', $article_ids) . ") AND status = '1'");

		$articles = array();

		foreach ($query->rows as $row) {
			$articles[(int)$row['article_id']] = $row;
		}

		// 按传入顺序返回
		$results = array();

		foreach ($article_ids as $article_id) {
			if (isset($articles[$article_id])) {
				$results[] = $articles[$article_id];
			}
		}

		return $results;
	}

	public function getTotalArticles($data = array()) {
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "article WHERE status = '1'";

		if (!empty($data['filter_article_category_id'])) {
			$sql .= " AND article_category_id = '" . (int)$data['filter_article_category_id'] . "'";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}
