<?php
class ModelDesignFooterGroup extends Model {
	public function addGroup($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "footer_group SET name = '" . $this->db->escape($data['name']) . "', sort_order = '" . (int)$data['sort_order'] . "', date_added = NOW(), date_modified = NOW()");

		return $this->db->getLastId();
	}

	public function editGroup($footer_group_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "footer_group SET name = '" . $this->db->escape($data['name']) . "', sort_order = '" . (int)$data['sort_order'] . "', date_modified = NOW() WHERE footer_group_id = '" . (int)$footer_group_id . "'");
	}

	public function deleteGroup($footer_group_id) {
		$this->db->query("DELETE FROM " . DB_PREFIX . "footer_group WHERE footer_group_id = '" . (int)$footer_group_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "footer_link WHERE footer_group_id = '" . (int)$footer_group_id . "'");
	}

	public function getGroup($footer_group_id) {
		$query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "footer_group WHERE footer_group_id = '" . (int)$footer_group_id . "'");

		return $query->row;
	}

	public function getGroups() {
		$query = $this->db->query("SELECT fg.*, (SELECT COUNT(*) FROM " . DB_PREFIX . "footer_link fl WHERE fl.footer_group_id = fg.footer_group_id) AS link_count FROM " . DB_PREFIX . "footer_group fg ORDER BY fg.sort_order ASC, fg.footer_group_id ASC");

		return $query->rows;
	}
}
