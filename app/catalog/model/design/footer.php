<?php
class ModelDesignFooter extends Model {
	public function getFooterGroups() {
		$groups = array();

		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "footer_group ORDER BY sort_order ASC, footer_group_id ASC");

		foreach ($query->rows as $group) {
			$link_query = $this->db->query("SELECT * FROM " . DB_PREFIX . "footer_link WHERE footer_group_id = '" . (int)$group['footer_group_id'] . "' ORDER BY sort_order ASC, footer_link_id ASC");

			if (!$link_query->rows) {
				continue;
			}

			$group['name'] = html_entity_decode($group['name'], ENT_QUOTES, 'UTF-8');
			$group['links'] = array();

			foreach ($link_query->rows as $link) {
				$group['links'][] = array(
					'text' => html_entity_decode($link['text'], ENT_QUOTES, 'UTF-8'),
					'href' => $link['href']
				);
			}

			$groups[] = $group;
		}

		return $groups;
	}
}
