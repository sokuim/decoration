<?php
/**
 * @package		OpenCart
 * @author		Daniel Kerr
 * @copyright	Copyright (c) 2005 - 2017, OpenCart, Ltd. (https://www.opencart.com/)
 * @license		https://opensource.org/licenses/GPL-3.0
 * @link		https://www.opencart.com
*/

/**
* Pagination class
*/
class Pagination {
	public $total = 0;
	public $page = 1;
	public $limit = 20;
	public $num_links = 8;
	public $url = '';
	public $text_first = '|&lt;';
	public $text_last = '&gt;|';
	public $text_next = '&gt;';
	public $text_prev = '&lt;';

	/**
     * 
     *
     * @return	text
     */
	public function render() {
		$total = $this->total;

		if ($this->page < 1) {
			$page = 1;
		} else {
			$page = $this->page;
		}

		if (!(int)$this->limit) {
			$limit = 10;
		} else {
			$limit = $this->limit;
		}

		$num_pages = (int)ceil($total / $limit);

		if ($num_pages <= 1) {
			return '';
		}

		$this->url = str_replace('%7Bpage%7D', '{page}', $this->url);

		if ($num_pages <= 4) {
			$pages = range(1, $num_pages);
		} elseif ($page <= 3) {
			$pages = array(1, 2, 3, $num_pages);
		} elseif ($page >= $num_pages - 2) {
			$pages = array(1, $num_pages - 2, $num_pages - 1, $num_pages);
		} else {
			$pages = array(1, $page - 1, $page, $num_pages);
		}

		$pages = array_values(array_unique($pages));
		sort($pages);

		$output = '<ul class="pagination">';

		$previous = 0;

		foreach ($pages as $i) {
			if ($previous && ($i - $previous) > 1) {
				$output .= '<li class="ellipsis"><span>…</span></li>';
			}

			if ($page == $i) {
				$output .= '<li class="active"><span>' . $i . '</span></li>';
			} elseif ($i === 1) {
				$output .= '<li><a href="' . str_replace(array('&amp;page={page}', '?page={page}', '&page={page}'), '', $this->url) . '">' . $i . '</a></li>';
			} else {
				$output .= '<li><a href="' . str_replace('{page}', $i, $this->url) . '">' . $i . '</a></li>';
			}

			$previous = $i;
		}

		$output .= '</ul>';

		return $output;
	}
}
