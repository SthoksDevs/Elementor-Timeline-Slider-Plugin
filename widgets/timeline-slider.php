<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class TSE_Timeline_Slider_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'timeline_slider'; }
    public function get_title() { return 'Timeline Slider'; }
    public function get_icon() { return 'eicon-slider-push'; }
    public function get_categories() { return [ 'general' ]; }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [ 'label' => 'Timeline Items', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'date',
            [
                'label' => 'Date',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '2025',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'content',
            [
                'label' => 'Content',
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => 'Timeline content goes here.',
            ]
        );

        $repeater->add_control(
            'image',
            [
                'label' => 'Image',
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'timeline_items',
            [
                'label' => 'Timeline Items',
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ date }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if ( empty( $settings['timeline_items'] ) ) return;
        ?>

        <div class="timeline-container">
            <div class="timeline-dates">
                <div class="timeline-rail"></div>
                <div class="active-marker"></div>
                <ul>
                    <?php foreach ( $settings['timeline_items'] as $index => $item ): ?>
                        <li class="<?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>">
                            <span class="dot"></span><?php echo esc_html( $item['date'] ); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="swiper timeline-swiper">
                <div class="swiper-wrapper">
                    <?php foreach ( $settings['timeline_items'] as $item ): ?>
                        <div class="swiper-slide">
                            <div class="slide-content">
                                <div class="slide-text"><?php echo wp_kses_post( $item['content'] ); ?></div>
                                <div class="slide-image">
                                    <img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <?php
    }
}
