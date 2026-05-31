<?php

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

class RDF_Header_Widget extends Widget_Base {

    public function get_name() {
        return 'rdf_header';
    }

    public function get_title() {
        return __('Header', 'rdf');
    }

    public function get_icon() {
        return 'eicon-nav-menu';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Content', 'rdf'),
            ]
        );

        $this->add_control(
            'logo',
            [
                'label' => __('Logo', 'rdf'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'logo_color',
            [
                'label' => __('Colored Logo', 'rdf'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        // select menu from wp menus
        $this->add_control(
            'menu',
            [
                'label' => __('Select Menu', 'rdf'),
                'type' => Controls_Manager::SELECT,
                'options' => $this->rdf_get_menus(),
                'default' => '',
            ]
        );

        $this->end_controls_section();
    }

protected function render() {
    $s = $this->get_settings_for_display();

    $menu_items = wp_get_nav_menu_items($s['menu']);
    $menu = [];

    // Build menu tree
    foreach ($menu_items as $item) {
        if ($item->menu_item_parent == 0) {
            $menu[$item->ID] = [
                'title' => $item->title,
                'url'   => $item->url,
                'active'=> in_array('current-menu-item', $item->classes),
                'children' => [],
            ];
        }
    }

    foreach ($menu_items as $item) {
        if ($item->menu_item_parent && isset($menu[$item->menu_item_parent])) {
            $menu[$item->menu_item_parent]['children'][] = [
                'title' => $item->title,
                'url'   => $item->url,
                'icon'  => get_post_meta($item->ID, 'icon_class', true),
            ];
        }
    }
    ?>

    <div>
        <!-- Mobile Menu -->
        <div class="mobile-menu">
            <div class="logo-mobile">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo esc_url($s['logo_color']['url']); ?>" alt="Logo">
                </a>
                <div class="is-closed"><i class="fa-solid fa-xmark"></i></div>
            </div>

            <div class="mmenu">
                <ul class="main_menu">
                    <?php foreach ($menu as $item): ?>
                        <li class="<?php echo $item['active'] ? 'active' : ''; ?> <?php echo !empty($item['children']) ? 'dropdown' : ''; ?>">
                            <a class="page-scroll <?php echo !empty($item['children']) ? 'dropdown-toggle' : ''; ?>"
                               <?php if (!empty($item['children'])): ?>
                                   id="navbarDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                               <?php else: ?>
                                   href="<?php echo esc_url($item['url']); ?>"
                               <?php endif; ?>
                            >
                                <?php echo esc_html($item['title']); ?>
                            </a>

                            <?php if (!empty($item['children'])): ?>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <?php foreach ($item['children'] as $child): ?>
                                        <li>
                                            <a class="dropdown-item page-scroll" href="<?php echo esc_url($child['url']); ?>">
                                                <?php if ($child['icon']): ?>
                                                    <i class="<?php echo esc_attr($child['icon']); ?>"></i>
                                                <?php endif; ?>
                                                <?php echo esc_html($child['title']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Desktop -->
        <div class="container">
            <div class="logo-site">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img class="logo" src="<?php echo esc_url($s['logo']['url']); ?>" alt="">
                    <img class="logo-color" src="<?php echo esc_url($s['logo_color']['url']); ?>" alt="">
                </a>
            </div>

            <ul class="main_menu">
                <?php foreach ($menu as $item): ?>
                    <li class="<?php echo $item['active'] ? 'active' : ''; ?> <?php echo !empty($item['children']) ? 'dropdown' : ''; ?>">
                        <a class="page-scroll <?php echo !empty($item['children']) ? 'dropdown-toggle' : ''; ?>"
                           <?php if (!empty($item['children'])): ?>
                               id="navbarDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                           <?php else: ?>
                               href="<?php echo esc_url($item['url']); ?>"
                           <?php endif; ?>
                        >
                            <?php echo esc_html($item['title']); ?>
                        </a>

                        <?php if (!empty($item['children'])): ?>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <?php foreach ($item['children'] as $child): ?>
                                    <li>
                                        <a class="dropdown-item page-scroll" href="<?php echo esc_url($child['url']); ?>">
                                            <?php if ($child['icon']): ?>
                                                <i class="<?php echo esc_attr($child['icon']); ?>"></i>
                                            <?php endif; ?>
                                            <?php echo esc_html($child['title']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <button type="button" class="hamburger">
                <i class="icon-hamburger"></i>
            </button>
        </div>
    </div>
    <!--header-->
    <?php
}


    function rdf_get_menus() {
        $menus = wp_get_nav_menus();
        $menu_options = [];
        foreach ($menus as $menu) {
            $menu_options[$menu->term_id] = $menu->name;
        }
        return $menu_options;
    }
}
