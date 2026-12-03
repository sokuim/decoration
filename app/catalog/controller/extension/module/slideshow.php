<?php
class ControllerExtensionModuleSlideshow extends Controller {
  public function index($setting) {
    static $module = 0;

    // 按设备判断是否显示（旧模块未配置时默认都显示）
    $is_mobile = is_mobile_device();

    if ($is_mobile && isset($setting['show_mobile']) && !$setting['show_mobile']) {
      return '';
    }

    if (!$is_mobile && isset($setting['show_web']) && !$setting['show_web']) {
      return '';
    }

    $this->load->model('design/banner');
    $this->load->model('tool/image');

    $this->document->addStyle('catalog/view/javascript/jquery/swiper/css/swiper.min.css');
    $this->document->addScript('catalog/view/javascript/jquery/swiper/js/swiper.min.js');

    $data['banners'] = array();

    $results = $this->model_design_banner->getBanner($setting['banner_id']);

    foreach ($results as $result) {
      if (is_file(DIR_IMAGE . $result['image'])) {
        $data['banners'][] = array(
          'title' => $result['title'],
          'link'  => $result['link'],
          'image' => $this->model_tool_image->resize($result['image'], $setting['width'], $setting['height'])
        );
      }
    }

    $data['module'] = $module++;

    return $this->load->view('extension/module/slideshow', $data);
  }
}