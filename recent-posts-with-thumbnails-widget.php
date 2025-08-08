<?php
/**
 * Plugin Name: Recent Posts with Thumbnails Widget
 * Description: A widget to display recent blog posts with thumbnails and optional date.
 * Version: 1.0
 * Author: Aadam Hashmi
 */

class Recent_Posts_With_Thumbnails_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'recent_posts_with_thumbnails_widget',
            __('Recent Posts with Thumbnails', 'text_domain'),
            ['description' => __('Displays recent blog posts with thumbnails.', 'text_domain')]
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];

        $title         = apply_filters('widget_title', $instance['title']);
        $num_posts     = !empty($instance['num_posts']) ? absint($instance['num_posts']) : 5;
        $show_date     = isset($instance['show_date']) ? (bool) $instance['show_date'] : true;
        $char_limit    = !empty($instance['char_limit']) ? absint($instance['char_limit']) : 50;
        $category      = !empty($instance['category']) ? absint($instance['category']) : '';

        if ($title) {
            echo $args['before_title'] . esc_html($title) . $args['after_title'];
        }

        $query_args = [
            'posts_per_page' => $num_posts,
            'post_status'    => 'publish',
            'cat'            => $category,
        ];

        $posts = get_posts($query_args);

        echo '<ul class="rpt-widget">';
        foreach ($posts as $post) {
            echo '<li class="rpt-item">';
            if (has_post_thumbnail($post->ID)) {
                echo '<div class="rpt-thumb">' . get_the_post_thumbnail($post->ID, 'thumbnail') . '</div>';
            }
            echo '<div class="rpt-content">';
            $title_text = mb_substr($post->post_title, 0, $char_limit);
            echo '<a href="' . get_permalink($post->ID) . '">' . esc_html($title_text) . '</a>';
            if ($show_date) {
                echo '<br><span class="rpt-date">' . get_the_date('', $post->ID) . '</span>';
            }
            echo '</div></li>';
        }
        echo '</ul>';

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title      = isset($instance['title']) ? $instance['title'] : 'Recent Posts';
        $num_posts  = isset($instance['num_posts']) ? $instance['num_posts'] : 5;
        $show_date  = isset($instance['show_date']) ? (bool) $instance['show_date'] : true;
        $char_limit = isset($instance['char_limit']) ? $instance['char_limit'] : 50;
        $category   = isset($instance['category']) ? $instance['category'] : '';

        $categories = get_categories(['hide_empty' => false]);
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>">Title:</label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>"
                   name="<?php echo $this->get_field_name('title'); ?>" type="text"
                   value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('num_posts'); ?>">Number of posts:</label>
            <input class="tiny-text" id="<?php echo $this->get_field_id('num_posts'); ?>"
                   name="<?php echo $this->get_field_name('num_posts'); ?>" type="number"
                   value="<?php echo esc_attr($num_posts); ?>" min="1" max="10">
        </p>
        <p>
            <input class="checkbox" type="checkbox"
                   <?php checked($show_date); ?>
                   id="<?php echo $this->get_field_id('show_date'); ?>"
                   name="<?php echo $this->get_field_name('show_date'); ?>" />
            <label for="<?php echo $this->get_field_id('show_date'); ?>">Show post date</label>
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('char_limit'); ?>">Title character limit:</label>
            <input class="tiny-text" id="<?php echo $this->get_field_id('char_limit'); ?>"
                   name="<?php echo $this->get_field_name('char_limit'); ?>" type="number"
                   value="<?php echo esc_attr($char_limit); ?>" min="10" max="100">
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('category'); ?>">Filter by category:</label>
            <select class="widefat" id="<?php echo $this->get_field_id('category'); ?>"
                    name="<?php echo $this->get_field_name('category'); ?>">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat->term_id; ?>" <?php selected($category, $cat->term_id); ?>>
                        <?php echo esc_html($cat->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        return [
            'title'      => sanitize_text_field($new_instance['title']),
            'num_posts'  => absint($new_instance['num_posts']),
            'show_date'  => !empty($new_instance['show_date']) ? 1 : 0,
            'char_limit' => absint($new_instance['char_limit']),
            'category'   => absint($new_instance['category']),
        ];
    }
}

function register_recent_posts_with_thumbnails_widget() {
    register_widget('Recent_Posts_With_Thumbnails_Widget');
}
add_action('widgets_init', 'register_recent_posts_with_thumbnails_widget');
