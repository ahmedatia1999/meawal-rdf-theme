<?php

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

class RDF_Footer_Widget extends Widget_Base {

    public function get_name() {
        return 'rdf_footer';
    }

    public function get_title() {
        return __('Footer', 'rdf');
    }

    public function get_icon() {
        return 'eicon-footer';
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
            'description',
            [
                'label' => __('Description', 'rdf'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('نعمل على بناء مستقبل تنموي شامل من خلال التمويل الذي يعزز الإنتاجية ويخلق تأثيرًا.', 'rdf'),
            ]
        );

        $this->add_control(
            'email',
            [
                'label' => __('Email', 'rdf'),
                'type' => Controls_Manager::TEXT,
                'default' => 'info@rdf.org.sa',
            ]
        );

        $menu = new Repeater();

        $menu->add_control(
            'menu_text',
            [
                'label' => __('Menu Text', 'rdf'),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $menu->add_control(
            'menu_link',
            [
                'label' => __('Menu Link', 'rdf'),
                'type' => Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'footer_menu',
            [
                'label' => __('Footer Menu', 'rdf'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $menu->get_controls(),
                'title_field' => '{{{ menu_text }}}',   
            ]
        );

        $social = new Repeater();

        $social->add_control(
            'icon_class',
            [
                'label' => __('Icon Class', 'rdf'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => 'fa-brands fa-instagram',
            ]
        );

        $social->add_control(
            'icon_link',
            [
                'label' => __('Icon Link', 'rdf'),
                'type' => Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'social_links',
            [
                'label' => __('Social Links', 'rdf'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $social->get_controls(),
                'title_field' => '{{{ icon_class }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        ?>
        <footer id="footer">
            <div class="container" style="position: relative; z-index: 2;">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="cont-ft wow fadeInUp">
                            <figure class="logo-ft">
                                <img src="<?php echo esc_url($s['logo']['url']); ?>" alt="Logo" class="img-fluid">
                            </figure>
                            <p><?php echo esc_html($s['description']); ?></p>
                            <a href="mailto:<?php echo esc_attr($s['email']); ?>">
                                <span><i class="fa-regular fa-envelope"></i></span>
                                <?php echo esc_html($s['email']); ?>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="menu-ft">
                            <ul class="li-ft wow fadeInUp">
                                <?php foreach ($s['footer_menu'] as $item): ?>
                                    <li>
                                        <a href="<?php echo esc_url($item['menu_link']['url']); ?>">
                                            <?php echo esc_html($item['menu_text']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <ul class="list-social wow fadeInUp">
                                <?php foreach ($s['social_links'] as $icon): ?>
                                    <li>
                                        <a href="<?php echo esc_url($icon['icon_link']['url']); ?>">
                                            <i class="<?php echo esc_attr($icon['icon_class']); ?>"></i>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!--footer-->
        <?php
    }
}
