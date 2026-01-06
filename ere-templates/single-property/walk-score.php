<?php
/**
 * @var $property_id
 */
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
$walkscore_api_key = ere_get_option('walk_score_api_key', '');
if ($walkscore_api_key != '') {
    $location = get_post_meta($property_id, ERE_METABOX_PREFIX . 'property_location', true);
    $lat = $lng = $address = '';
    if (!empty($location) && !empty($location['location'])) {
        list($lat, $lng) = explode(',', $location['location']);
        $address = $location['address'];
        $address = urlencode($address);
    } else {
        return;
    }
    $key = sanitize_title($address . $lat . $lng);
    $response = wp_remote_get("http://api.walkscore.com/score?format=json&transit=1&bike=1&address=$address&lat=$lat&lon=$lng&wsapikey=$walkscore_api_key");
    if (is_array($response)) {
        $response = json_decode($response['body'], true);
        ?>
        <div class="single-property-element property-walkscore walkscore-wrap property-score bg-white shadow4 border-20 p-40 mb-50">
            <h4 class="mb-40"><?php esc_html_e('Walk Score', 'homy'); ?></h4>
            
            <div class="ere-property-element">
                <div class="walkscore-logo">
                    <a href="https://www.walkscore.com" target="_blank">
                        <img src="<?php esc_url(ERE_PLUGIN_URL . 'public/assets/images/walk-core-logo.png') ?>"
                             alt="<?php esc_attr_e('Walk Scores', 'homy'); ?>">
                    </a>
                </div>
                <ul class="walkscore-list">
                    <?php if (isset($response['status']) && $response['status'] == 1) : ?>
                        <?php if (isset($response['walkscore'])) : ?>
                            <li>
                            <span
                                class="walkscore-score"><?php echo wp_kses_post($response['walkscore']); ?></span>

                                <div class="walkscore-info">
                                    <a href="<?php echo esc_url($response['ws_link']); ?>"><strong><?php esc_html_e('Walk Scores', 'homy'); ?></strong></a>
                                    <address>
                                        <?php echo wp_kses_post($response['description']); ?>
                                    </address>
                                    <a href="<?php echo esc_url($response['ws_link']); ?>"
                                       class="walk-score-more-detail"><?php esc_html_e('View more', 'homy'); ?></a>
                                </div>
                            </li>
                        <?php endif; ?>
                        <?php if (isset($response['transit']) && !empty($response['transit']['score'])) : ?>
                            <li class="walkscore-transit">
                            <span
                                class="walkscore-score"><?php echo wp_kses_post($response['transit']['score']); ?></span>

                                <div class="walkscore-info">
                                    <a href="<?php echo esc_url($response['ws_link']); ?>"><strong><?php esc_html_e('Transit Score', 'homy'); ?></strong></a>
                                    <address>
                                        <?php echo wp_kses_post($response['transit']['description']); ?>
                                    </address>
                                    <a href="<?php echo esc_url($response['ws_link']); ?>"
                                       class="walk-score-more-detail"><?php esc_html_e('View more', 'homy'); ?></a>
                                </div>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($response['bike']) && !empty($response['bike']['score'])) : ?>
                            <li class="walkscore-bike">
                            <span
                                class="walkscore-score"><?php echo wp_kses_post($response['bike']['score']); ?></span>

                                <div class="walkscore-info">
                                    <a href="<?php echo esc_url($response['ws_link']); ?>"><strong><?php esc_html_e('Bike Score', 'homy'); ?></strong></a>
                                    <address>
                                        <?php echo wp_kses_post($response['bike']['description']); ?>
                                    </address>
                                    <a href="<?php echo esc_url($response['ws_link']); ?>"
                                       class="walk-score-more-detail"><?php esc_html_e('View more', 'homy'); ?></a>
                                </div>
                            </li>
                        <?php endif; ?>

                    <?php else: ?>
                        <li>
                            <?php esc_html_e('An error occurred while fetching walk scores.', 'homy'); ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <?php
    }
}