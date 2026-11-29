<?php
class ModelDesignFooterLink extends Model {
	public function addLink($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "footer_link SET footer_group_id = '" . (int)$data['footer_group_id'] . "', text = '" . $this->db->escape($data['text']) . "', href = '" . $this->db->escape($data['href']) . "', sort_order = '" . (int)$data['sort_order'] . "', date_added = NOW(), date_modified = NOW()");

		return $this->db->getLastId();
	}

	public function editLink($footer_link_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "footer_link SET footer_group_id = '" . (int)$data['footer_group_id'] . "', text = '" . $this->db->escape($data['text']) . "', href = '" . $this->db->escape($data['href']) . "', sort_order = '" . (int)$data['sort_order'] . "', date_modified = NOW() WHERE footer_link_id = '" . (int)$footer_link_id . "'");
	}

	public function deleteLink($footer_link_id) {
		$this->db->query("DELETE FROM " . DB_PREFIX . "footer_link WHERE footer_link_id = '" . (int)$footer_link_id . "'");
	}

	public function getLink($footer_link_id) {
		$query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "footer_link WHERE footer_link_id = '" . (int)$footer_link_id . "'");

		return $query->row;
	}

	public function getLinks($data = array()) {
		$sql = "SELECT fl.*, fg.name AS group_name FROM " . DB_PREFIX . "footer_link fl LEFT JOIN " . DB_PREFIX . "footer_group fg ON (fl.footer_group_id = fg.footer_group_id)";

		if (isset($data['filter_footer_group_id']) && $data['filter_footer_group_id'] != '') {
			$sql .= " WHERE fl.footer_group_id = '" . (int)$data['filter_footer_group_id'] . "'";
		}

		$sql .= " ORDER BY fg.sort_order ASC, fg.footer_group_id ASC, fl.sort_order ASC, fl.footer_link_id ASC";

		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function getTotalLinks($data = array()) {
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "footer_link";

		if (isset($data['filter_footer_group_id']) && $data['filter_footer_group_id'] != '') {
			$sql .= " WHERE footer_group_id = '" . (int)$data['filter_footer_group_id'] . "'";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}
