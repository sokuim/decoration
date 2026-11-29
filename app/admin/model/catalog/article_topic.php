<?php
class ModelCatalogArticleTopic extends Model {
	public function addTopic($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "article_topic SET name = '" . $this->db->escape($data['name']) . "', status = '1', sort_order = '" . (int)$data['sort_order'] . "', date_added = NOW(), date_modified = NOW()");

		return $this->db->getLastId();
	}

	public function editTopic($article_topic_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "article_topic SET name = '" . $this->db->escape($data['name']) . "', sort_order = '" . (int)$data['sort_order'] . "', date_modified = NOW() WHERE article_topic_id = '" . (int)$article_topic_id . "'");
	}

	public function deleteTopic($article_topic_id) {
		$this->db->query("DELETE FROM " . DB_PREFIX . "article_topic WHERE article_topic_id = '" . (int)$article_topic_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "article_category_to_topic WHERE article_topic_id = '" . (int)$article_topic_id . "'");
	}

	public function getTopic($article_topic_id) {
		$query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "article_topic WHERE article_topic_id = '" . (int)$article_topic_id . "'");

		return $query->row;
	}

	public function getTopics($data = array()) {
		$sql = "SELECT * FROM " . DB_PREFIX . "article_topic";

		if (!empty($data['filter_name'])) {
			$sql .= " WHERE name LIKE '%" . $this->db->escape((string)$data['filter_name']) . "%'";
		}

		$sql .= " ORDER BY sort_order ASC, name ASC";

		if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) {
				$data['start'] = 0;
			}

			if ($data['limit'] < 1) {
				$data['limit'] = 20;
			}

			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}

		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function getTotalTopics($data = array()) {
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "article_topic";

		if (!empty($data['filter_name'])) {
			$sql .= " WHERE name LIKE '%" . $this->db->escape((string)$data['filter_name']) . "%'";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}
