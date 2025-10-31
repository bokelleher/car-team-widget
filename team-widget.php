<?php
/**
 * Team Widget Class
 * This file should be in the same folder as the main plugin file
 */

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

// Only define the class if Elementor's Widget_Base exists
if (!class_exists('\Elementor\Widget_Base')) {
    return;
}

class CAR_Team_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'car_team';
    }
    
    public function get_title() {
        return 'CAR Team Members';
    }
    
    public function get_icon() {
        return 'eicon-person';
    }
    
    public function get_categories() {
        return ['general'];
    }
    
    protected function register_controls() {
        
        // CONTENT TAB
        $this->start_controls_section(
            'content_section',
            [
                'label' => 'Content Settings',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        // Get committees for dropdown
        $committees = get_terms(['taxonomy' => 'committee', 'hide_empty' => false]);
        $committee_options = [
            '' => 'All Committees',
            'everyone' => 'Everyone (All Members)'
        ];
        if ($committees && !is_wp_error($committees)) {
            foreach ($committees as $committee) {
                $committee_options[$committee->slug] = $committee->name;
            }
        }
        
        $this->add_control(
            'committee',
            [
                'label' => 'Select Committee',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '',
                'options' => $committee_options,
            ]
        );
        
        $this->add_control(
            'show_title',
            [
                'label' => 'Show Committee Title',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => [
                    'committee!' => '',
                ],
            ]
        );
        
        $this->add_control(
            'title_spacing',
            [
                'label' => 'Title Bottom Spacing',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'default' => [
                    'size' => 20,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'condition' => [
                    'show_title' => 'yes',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'columns',
            [
                'label' => 'Columns',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '4',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
            ]
        );
        
        $this->add_control(
            'gap',
            [
                'label' => 'Gap Between Cards',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'default' => [
                    'size' => 20,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
            ]
        );
        
        $this->add_control(
            'show_photo',
            [
                'label' => 'Show Photos',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );
        
        $this->add_control(
            'show_role',
            [
                'label' => 'Show Role',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );
        
        $this->add_control(
            'show_year',
            [
                'label' => 'Show Term Through',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );
        
        $this->add_control(
            'show_committee_labels',
            [
                'label' => 'Show Committee Labels',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'description' => 'Display committee/taxonomy badges below the role',
            ]
        );
        
        $this->add_control(
            'show_contact',
            [
                'label' => 'Show Contact Info',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );
        
        $this->add_control(
            'contact_style',
            [
                'label' => 'Contact Style',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'buttons',
                'options' => [
                    'text' => 'Text Links',
                    'buttons' => 'Icon Buttons',
                    'icons-text' => 'Icons + Text',
                ],
                'condition' => [
                    'show_contact' => 'yes',
                ],
            ]
        );
        
        $this->add_control(
            'show_search',
            [
                'label' => 'Show Search Box',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'no',
                'description' => 'Add a search box to filter team members by name',
            ]
        );
        
        $this->add_control(
            'search_placeholder',
            [
                'label' => 'Search Placeholder Text',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Search team members...',
                'condition' => [
                    'show_search' => 'yes',
                ],
            ]
        );
        
        $this->end_controls_section();
        
        // STYLE TAB
        $this->start_controls_section(
            'style_section',
            [
                'label' => 'Style',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_control(
            'card_bg',
            [
                'label' => 'Card Background',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .etndi-card' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_control(
            'border_radius',
            [
                'label' => 'Border Radius',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'default' => [
                    'size' => 8,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 30,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .etndi-card' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_shadow',
                'label' => 'Card Shadow',
                'selector' => '{{WRAPPER}} .etndi-card',
                'fields_options' => [
                    'box_shadow_type' => [
                        'default' => 'yes',
                    ],
                    'box_shadow' => [
                        'default' => [
                            'horizontal' => 0,
                            'vertical' => 2,
                            'blur' => 8,
                            'spread' => 0,
                            'color' => 'rgba(0,0,0,0.08)',
                        ],
                    ],
                ],
            ]
        );
        
        $this->add_control(
            'hover_effect',
            [
                'label' => 'Hover Effect',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'zoom',
                'options' => [
                    'none' => 'None',
                    'zoom' => 'Zoom Photo',
                    'lift' => 'Lift Card',
                    'zoom-lift' => 'Zoom Photo + Lift Card',
                ],
            ]
        );
        
        $this->add_control(
            'hover_shadow',
            [
                'label' => 'Hover Shadow Intensity',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'medium',
                'options' => [
                    'none' => 'None',
                    'light' => 'Light',
                    'medium' => 'Medium',
                    'strong' => 'Strong',
                ],
                'condition' => [
                    'hover_effect!' => 'none',
                ],
            ]
        );
        
        $this->end_controls_section();
    }
    
    /**
     * Helper function to get photo URL from ACF field
     * Handles both array and ID return formats
     */
    private function get_photo_url($photo_field) {
        if (empty($photo_field)) {
            return '';
        }
        
        // If it's an array (ACF set to return array/object)
        if (is_array($photo_field)) {
            if (isset($photo_field['sizes']['medium'])) {
                return $photo_field['sizes']['medium'];
            }
            if (isset($photo_field['url'])) {
                return $photo_field['url'];
            }
            if (isset($photo_field['ID'])) {
                return wp_get_attachment_image_url($photo_field['ID'], 'medium');
            }
        }
        
        // If it's a numeric ID (ACF set to return ID)
        if (is_numeric($photo_field)) {
            return wp_get_attachment_image_url($photo_field, 'medium');
        }
        
        // If it's already a URL string
        if (is_string($photo_field) && filter_var($photo_field, FILTER_VALIDATE_URL)) {
            return $photo_field;
        }
        
        return '';
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $unique_id = 'etndi-' . $this->get_id();
        
        // Ensure Font Awesome is loaded
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
        
        // Load Jost font for brand consistency
        wp_enqueue_style('jost-font', 'https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap');
        
        // Build query - include all posts, even without priority
        // Add unique filter for this specific query
        $filter_key = 'etndi_orderby_' . $unique_id;
        add_filter('posts_clauses', function($clauses, $query) use ($filter_key) {
            if (!isset($query->query_vars[$filter_key])) {
                return $clauses;
            }
            
            global $wpdb;
            // Modify the JOIN to use LEFT JOIN so posts without meta are included
            $clauses['join'] .= " LEFT JOIN {$wpdb->postmeta} AS mt_priority ON ({$wpdb->posts}.ID = mt_priority.post_id AND mt_priority.meta_key = 'display_priority')";
            
            // Modify ORDER BY to treat NULL as 999
            $clauses['orderby'] = "CAST(COALESCE(mt_priority.meta_value, '999') AS SIGNED) ASC, {$wpdb->posts}.post_title ASC";
            
            return $clauses;
        }, 10, 2);
        
        $args = [
            'post_type' => 'team-member',
            'posts_per_page' => -1,
            $filter_key => true, // Flag for our filter
        ];
        
        
        // Only add tax_query if a specific committee is selected (not "everyone" or empty)
        if (!empty($settings['committee']) && $settings['committee'] !== 'everyone') {
            $args['tax_query'] = [[
                'taxonomy' => 'committee',
                'field' => 'slug',
                'terms' => $settings['committee'],
            ]];
        }
        
        $query = new WP_Query($args);
        
        // Remove our custom filter
        remove_all_filters('posts_clauses', 10);
                
        if (!$query->have_posts()) {
            echo '<p>No team members found.</p>';
            return;
        }
        
        // Get responsive columns
        $columns_desktop = $settings['columns'];
        $columns_tablet = isset($settings['columns_tablet']) ? $settings['columns_tablet'] : '2';
        $columns_mobile = isset($settings['columns_mobile']) ? $settings['columns_mobile'] : '1';
        $gap = $settings['gap']['size'] . 'px';
        
        // Get hover effect settings
        $hover_effect = isset($settings['hover_effect']) ? $settings['hover_effect'] : 'zoom';
        $hover_shadow = isset($settings['hover_shadow']) ? $settings['hover_shadow'] : 'medium';
        
        // Define shadow intensities
        $shadow_values = [
            'none' => 'none',
            'light' => '0 4px 12px rgba(0, 0, 0, 0.08)',
            'medium' => '0 8px 24px rgba(0, 0, 0, 0.12)',
            'strong' => '0 12px 32px rgba(0, 0, 0, 0.18)',
        ];
        
        ?>
        <style>
        .elementor-widget-etndi_team {
            display: block !important;
            clear: both !important;
            margin-bottom: 60px !important;
        }
        
        #<?php echo $unique_id; ?> {
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            overflow: visible; /* Changed from hidden to visible */
            margin-bottom: 60px; /* Increased spacing between widget instances */
            position: relative;
            z-index: 1;
            display: block;
            clear: both;
        }
        
        #<?php echo $unique_id; ?> * {
            box-sizing: border-box;
        }
        
        #<?php echo $unique_id; ?> .etndi-widget-wrapper {
            width: 100%;
            max-width: 100%;
            overflow: visible; /* Allow cards to show */
            position: relative;
            display: block;
            clear: both;
        }
        
        #<?php echo $unique_id; ?> h2 {
            position: relative;
            z-index: 2;
            background: #fff;
            padding-bottom: 10px;
            clear: both;
            display: block;
        }
        
        #<?php echo $unique_id; ?> .etndi-grid {
            display: grid;
            grid-template-columns: repeat(<?php echo $columns_desktop; ?>, 1fr);
            gap: <?php echo $gap; ?>;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            position: relative;
            clear: both;
        }
        
        #<?php echo $unique_id; ?> .etndi-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            min-width: 0; /* Prevents grid blowout */
            position: relative;
            transition: all 0.3s ease;
        }
        
        <?php if ($hover_effect !== 'none'): ?>
        /* Hover Effects */
        <?php if ($hover_effect === 'lift' || $hover_effect === 'zoom-lift'): ?>
        #<?php echo $unique_id; ?> .etndi-card:hover {
            transform: translateY(-8px);
            box-shadow: <?php echo $shadow_values[$hover_shadow]; ?>;
        }
        <?php endif; ?>
        
        <?php if ($hover_effect === 'zoom' || $hover_effect === 'zoom-lift'): ?>
        #<?php echo $unique_id; ?> .etndi-photo {
            transition: transform 0.5s ease;
        }
        
        #<?php echo $unique_id; ?> .etndi-card:hover .etndi-photo {
            transform: scale(1.08);
        }
        <?php endif; ?>
        
        <?php if ($hover_effect === 'zoom' && $hover_shadow !== 'none'): ?>
        #<?php echo $unique_id; ?> .etndi-card:hover {
            box-shadow: <?php echo $shadow_values[$hover_shadow]; ?>;
        }
        <?php endif; ?>
        <?php endif; ?>
        
        #<?php echo $unique_id; ?> .etndi-photo-container {
            width: 100%;
            padding-bottom: 100%; /* Creates 1:1 aspect ratio */
            position: relative;
            overflow: hidden;
        }
        
        #<?php echo $unique_id; ?> .etndi-photo {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
        }
        
        #<?php echo $unique_id; ?> .etndi-info {
            padding: 15px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            min-width: 0;
        }
        
        #<?php echo $unique_id; ?> .etndi-name {
            font-family: 'Jost', sans-serif;
            font-size: 1.3em;
            font-weight: 600;
            margin: 0 0 8px 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
            line-height: 1.3;
        }
        
        #<?php echo $unique_id; ?> .etndi-role {
            color: #666;
            font-style: italic;
            margin: 5px 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        #<?php echo $unique_id; ?> .etndi-year {
            color: #999;
            font-size: 0.9em;
            margin: 5px 0;
        }
        
        #<?php echo $unique_id; ?> .etndi-committee-labels {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin: 10px 0 5px 0;
        }
        
        #<?php echo $unique_id; ?> .etndi-committee-label {
            background: #0073aa;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75em;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            line-height: 1.4;
        }
        
        #<?php echo $unique_id; ?> .etndi-contact {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #f0f0f0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        #<?php echo $unique_id; ?> .etndi-contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        #<?php echo $unique_id; ?> .etndi-contact a {
            text-decoration: none;
            font-size: 0.9em;
            transition: all 0.2s ease;
        }
        
        /* Icon buttons */
        #<?php echo $unique_id; ?> .etndi-contact-icon {
            background: #3498db;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        /* Email icon - Teal */
        #<?php echo $unique_id; ?> .etndi-contact-item:first-child .etndi-contact-icon {
            background: #16a085;
        }
        
        #<?php echo $unique_id; ?> .etndi-contact-item:first-child .etndi-contact-icon:hover {
            background: #138871;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(22, 160, 133, 0.3);
        }
        
        /* Phone icon - Blue */
        #<?php echo $unique_id; ?> .etndi-contact-item:last-child .etndi-contact-icon {
            background: #3498db;
        }
        
        #<?php echo $unique_id; ?> .etndi-contact-item:last-child .etndi-contact-icon:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }
        
        /* Text links next to icons */
        #<?php echo $unique_id; ?> .etndi-contact-text {
            color: #3498db;
            word-break: break-word;
            flex: 1;
            font-size: 0.85em;
        }
        
        #<?php echo $unique_id; ?> .etndi-contact-text:hover {
            color: #2980b9;
            text-decoration: underline;
        }
        
        /* Text style (no icons) */
        #<?php echo $unique_id; ?> .etndi-contact.style-text a {
            display: block;
            color: #3498db;
            margin: 5px 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        #<?php echo $unique_id; ?> .etndi-contact.style-text a:hover {
            color: #2980b9;
            text-decoration: underline;
        }
        
        #<?php echo $unique_id; ?> .etndi-search-box {
            margin-bottom: 20px;
        }
        
        #<?php echo $unique_id; ?> .etndi-search-input {
            width: 100%;
            padding: 12px 15px;
            font-size: 1em;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            transition: border-color 0.3s;
        }
        
        #<?php echo $unique_id; ?> .etndi-search-input:focus {
            outline: none;
            border-color: #3498db;
        }
        
        #<?php echo $unique_id; ?> .etndi-card.hidden {
            display: none;
        }
        
        /* Tablet */
        @media (max-width: 1024px) {
            #<?php echo $unique_id; ?> .etndi-grid {
                grid-template-columns: repeat(<?php echo $columns_tablet; ?>, 1fr);
            }
        }
        
        /* Mobile */
        @media (max-width: 767px) {
            /* Force the Elementor widget wrapper itself to behave */
            .elementor-widget-etndi_team {
                width: 100% !important;
                max-width: 100% !important;
                min-height: fit-content !important;
            }
            
            #<?php echo $unique_id; ?> {
                overflow: visible !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                min-height: fit-content !important;
            }
            
            #<?php echo $unique_id; ?> .etndi-widget-wrapper {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
                min-height: fit-content !important;
                display: block !important;
            }
            
            #<?php echo $unique_id; ?> .etndi-grid {
                display: flex !important;
                flex-direction: column !important;
                grid-template-columns: none !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
                gap: 30px !important;
                min-height: fit-content !important;
            }
            
            #<?php echo $unique_id; ?> .etndi-card {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                display: block !important;
                float: none !important;
                clear: both !important;
                position: relative !important;
                min-height: fit-content !important;
            }
            
            /* Ensure photo container doesn't cause issues */
            #<?php echo $unique_id; ?> .etndi-photo-container {
                width: 100% !important;
                max-width: 100% !important;
            }
            
            #<?php echo $unique_id; ?> .etndi-info {
                width: 100% !important;
                max-width: 100% !important;
            }
            
            /* Mobile: Icon-only buttons, hide text */
            #<?php echo $unique_id; ?> .etndi-contact {
                flex-direction: row !important;
                justify-content: center !important;
                gap: 12px !important;
            }
            
            #<?php echo $unique_id; ?> .etndi-contact-item {
                flex-direction: column !important;
                gap: 0 !important;
            }
            
            #<?php echo $unique_id; ?> .etndi-contact-icon {
                width: 56px !important;
                height: 56px !important;
                border-radius: 8px !important;
            }
            
            #<?php echo $unique_id; ?> .etndi-contact-icon i {
                font-size: 1.4em !important;
            }
            
            #<?php echo $unique_id; ?> .etndi-contact-text {
                display: none !important;
            }
        }
        </style>
        
        <div id="<?php echo $unique_id; ?>" class="etndi-widget-wrapper">
            <?php if ($settings['show_title'] == 'yes' && !empty($settings['committee']) && $settings['committee'] !== 'everyone'): 
                $term = get_term_by('slug', $settings['committee'], 'committee');
                $title_spacing = isset($settings['title_spacing']['size']) ? $settings['title_spacing']['size'] : 20;
                if ($term): ?>
                    <h2 style="margin: 0 0 <?php echo $title_spacing; ?>px 0;"><?php echo esc_html($term->name); ?></h2>
                <?php endif;
            endif; ?>
            
            <?php if ($settings['show_search'] == 'yes'): ?>
                <div class="etndi-search-box">
                    <input 
                        type="text" 
                        class="etndi-search-input" 
                        placeholder="<?php echo esc_attr($settings['search_placeholder']); ?>"
                        id="<?php echo $unique_id; ?>-search"
                    >
                </div>
                
                <script>
                (function() {
                    const searchInput = document.getElementById('<?php echo $unique_id; ?>-search');
                    const cards = document.querySelectorAll('#<?php echo $unique_id; ?> .etndi-card');
                    
                    searchInput.addEventListener('input', function(e) {
                        const searchTerm = e.target.value.toLowerCase();
                        
                        cards.forEach(card => {
                            const name = card.querySelector('.etndi-name').textContent.toLowerCase();
                            const role = card.querySelector('.etndi-role');
                            const roleText = role ? role.textContent.toLowerCase() : '';
                            
                            if (name.includes(searchTerm) || roleText.includes(searchTerm)) {
                                card.classList.remove('hidden');
                            } else {
                                card.classList.add('hidden');
                            }
                        });
                    });
                })();
                </script>
            <?php endif; ?>
            
            <script>
            // Anti-spam email and phone protection
            (function() {
                // Email links
                document.querySelectorAll('.etndi-email-link').forEach(function(link) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        var reversedEmail = this.getAttribute('data-email');
                        var email = reversedEmail.split('').reverse().join('');
                        window.location.href = 'mailto:' + email;
                    });
                });
                
                // Phone links
                document.querySelectorAll('.etndi-phone-link').forEach(function(link) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        var reversedPhone = this.getAttribute('data-phone');
                        var phone = reversedPhone.split('').reverse().join('');
                        window.location.href = 'tel:' + phone;
                    });
                });
            })();
            </script>
            
            <div class="etndi-grid">
                <?php while ($query->have_posts()): $query->the_post();
                    
                    // Get photo using our helper function
                    $photo_field = get_field('photo');
                    $photo_url = $this->get_photo_url($photo_field);
                    
                    // Fallback to ETNDI placeholder if no photo found
                    if (empty($photo_url)) {
                        $photo_url = 'https://etndi.org/wp-content/uploads/2025/10/no-photo-available-1.png';
                    }
                    
                    $role = get_field('role');
                    $year = get_field('year');
                    $email = get_field('email');
                    $phone = get_field('phone');
                    ?>
                    
                    <div class="etndi-card">
                        <?php if ($settings['show_photo'] == 'yes'): ?>
                            <div class="etndi-photo-container">
                                <img src="<?php echo esc_url($photo_url); ?>" alt="<?php the_title(); ?>" class="etndi-photo">
                            </div>
                        <?php endif; ?>
                        
                        <div class="etndi-info">
                            <h3 class="etndi-name"><?php the_title(); ?></h3>
                            
                            <?php if ($settings['show_role'] == 'yes' && $role): ?>
                                <p class="etndi-role"><?php echo esc_html($role); ?></p>
                            <?php endif; ?>
                            
                            <?php if ($settings['show_committee_labels'] == 'yes'): 
                                $committees = get_the_terms(get_the_ID(), 'committee');
                                if ($committees && !is_wp_error($committees) && count($committees) > 0):
                            ?>
                                <div class="etndi-committee-labels">
                                    <?php foreach ($committees as $committee): ?>
                                        <span class="etndi-committee-label"><?php echo esc_html($committee->name); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php 
                                endif; 
                            endif; ?>
                            
                            <?php if ($settings['show_year'] == 'yes' && $year): ?>
                                <p class="etndi-year">Term Through: <?php echo esc_html($year); ?></p>
                            <?php endif; ?>
                            
                            <?php if ($settings['show_contact'] == 'yes' && ($email || $phone)): 
                                $contact_style = isset($settings['contact_style']) ? $settings['contact_style'] : 'buttons';
                                ?>
                                <div class="etndi-contact style-<?php echo esc_attr($contact_style); ?>">
                                    <?php if ($email): 
                                        // Encode email in reverse and use data attribute
                                        $email_reversed = strrev($email);
                                    ?>
                                        <div class="etndi-contact-item">
                                            <a href="#" class="etndi-contact-icon etndi-email-link" data-email="<?php echo esc_attr($email_reversed); ?>" title="Email <?php the_title(); ?>">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                            <a href="#" class="etndi-contact-text etndi-email-link" data-email="<?php echo esc_attr($email_reversed); ?>">
                                                <span class="etndi-email-display"><?php echo antispambot($email); ?></span>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($phone): 
                                        $phone_clean = preg_replace('/[^0-9+]/', '', $phone);
                                        // Reverse phone for anti-spam
                                        $phone_reversed = strrev($phone_clean);
                                    ?>
                                        <div class="etndi-contact-item">
                                            <a href="#" class="etndi-contact-icon etndi-phone-link" data-phone="<?php echo esc_attr($phone_reversed); ?>" title="Call <?php the_title(); ?>">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                            <a href="#" class="etndi-contact-text etndi-phone-link" data-phone="<?php echo esc_attr($phone_reversed); ?>">
                                                <?php echo esc_html($phone); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
        <?php
    }
    
    protected function content_template() {
        ?>
        <# 
        var unique_id = 'etndi-preview-' + Math.random().toString(36).substr(2, 9);
        #>
        <div id="{{ unique_id }}" class="etndi-widget-wrapper">
            <div class="etndi-grid">
                <div class="etndi-card">
                    <div class="etndi-info">
                        <h3 class="etndi-name">Preview Mode</h3>
                        <p class="etndi-role">Team members will appear here</p>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}