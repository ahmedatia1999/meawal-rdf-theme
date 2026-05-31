<?php

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

class RDF_Home_Hero_Widget extends Widget_Base {

    public function get_name() {
        return 'rdf_home_hero';
    }

    public function get_title() {
        return __('Home Hero', 'rdf');
    }

    public function get_icon() {
        return 'eicon-slides';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'section_hero',
            [
                'label' => __('Hero Content', 'rdf'),
            ]
        );

        $this->add_control(
            'hero_background',
            [
                'label' => __('Background Image', 'rdf'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'hero_heading',
            [
                'label' => __('Heading', 'rdf'),
                'type' => Controls_Manager::TEXT,
                'default' => __('مؤسسة سليمان الراجحي للتمويل التنموي', 'rdf'),
            ]
        );

        $this->add_control(
            'hero_text',
            [
                'label' => __('Text', 'rdf'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('تمكين المجتمعات من خلال التمويل المسؤول والتنمية المستدامة.', 'rdf'),
            ]
        );

        $this->add_control(
            'hero_sub_text',
            [
                'label' => __('Sub Text', 'rdf'),
                'type' => Controls_Manager::TEXT,
                'default' => __('نمو مستدام.. تمويل التنمية.. مجتمع متمكن.', 'rdf'),
            ]
        );

        $this->add_control(
            'hero_button_text',
            [
                'label' => __('Button Text', 'rdf'),
                'type' => Controls_Manager::TEXT,
                'default' => __('تقدم بطلب للحصول على تمويل', 'rdf'),
            ]
        );

        $this->add_control(
            'hero_button_link',
            [
                'label' => __('Button Link', 'rdf'),
                'type' => Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'rdf'),
                'default' => [
                    'url' => '',
                ],
            ]
        );

        $this->add_control(
            'beneficiary_count',
            [
                'label' => __('Beneficiary Count', 'rdf'),
                'type' => Controls_Manager::TEXT,
                'default' => __('300,000+', 'rdf'),
            ]
        );

        $this->add_control(
            'beneficiary_label',
            [
                'label' => __('Beneficiary Label', 'rdf'),
                'type' => Controls_Manager::TEXT,
                'default' => __('استفاد الطلاب', 'rdf'),
            ]
        );

        $this->add_control(
            'beneficiary_image_1',
            [
                'label' => __('Beneficiary Image 1', 'rdf'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'beneficiary_image_2',
            [
                'label' => __('Beneficiary Image 2', 'rdf'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'beneficiary_image_3',
            [
                'label' => __('Beneficiary Image 3', 'rdf'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $bg_url = !empty($settings['hero_background']['url']) ? $settings['hero_background']['url'] : '';
        $btn_url = !empty($settings['hero_button_link']['url']) ? $settings['hero_button_link']['url'] : '';
        ?>
        <section class="section_home" style="background: url(<?php echo esc_url($bg_url); ?>)">
            <div class="container">
                <div class="home_txt wow fadeInUp">
                    <h1><?php echo esc_html($settings['hero_heading']); ?></h1>
                    <p><?php echo esc_html($settings['hero_text']); ?></p>
                    <span><?php echo esc_html($settings['hero_sub_text']); ?></span>

                    <div class="cont-beneficiary">
                        <a href="<?php echo esc_url($btn_url); ?>" class="btn-site">
                            <?php echo esc_html($settings['hero_button_text']); ?>
                        </a>

                        <div class="beneficiary-students">
                            <div>
                                <figure>
                                    <img src="<?php echo esc_url($settings['beneficiary_image_1']['url']); ?>" alt="" />
                                </figure>
                                <figure>
                                    <img src="<?php echo esc_url($settings['beneficiary_image_2']['url']); ?>" alt="" />
                                </figure>
                                <figure>
                                    <img src="<?php echo esc_url($settings['beneficiary_image_3']['url']); ?>" alt="" />
                                </figure>
                            </div>
                            <p><b><?php echo esc_html($settings['beneficiary_count']); ?></b> <?php echo esc_html($settings['beneficiary_label']); ?></p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!--section_home-->
        <?php
    }
}
