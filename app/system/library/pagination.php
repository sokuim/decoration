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

		// 当前页居中显示 5 个连续页码，两侧按需显示省略号与首尾页
		$window = 5;

		$start = max(1, min($page - 2, $num_pages - $window + 1));
		$end = min($num_pages, $start + $window - 1);
		$start = max(1, $end - $window + 1);

		$pages = range($start, $end);

		if ($start > 1) {
			if ($start > 2) {
				$pages = array_merge(array(1, '...'), $pages);
			} else {
				$pages = array_merge(array(1), $pages);
			}
		}

		if ($end < $num_pages) {
			if ($end < $num_pages - 1) {
				$pages[] = '...';
			}

			$pages[] = $num_pages;
		}

		$output = '<ul class="pagination">';

		foreach ($pages as $i) {
			if ($i === '...') {
				$output .= '<li class="ellipsis"><span>…</span></li>';

				continue;
			}

			if ($page == $i) {
				$output .= '<li class="active"><span>' . $i . '</span></li>';
			} elseif ($i === 1) {
				$output .= '<li><a href="' . str_replace(array('&amp;page={page}', '?page={page}', '&page={page}'), '', $this->url) . '">' . $i . '</a></li>';
			} else {
				$output .= '<li><a href="' . str_replace('{page}', $i, $this->url) . '">' . $i . '</a></li>';
			}
		}

		$output .= '</ul>';

		return $output;
	}
}
