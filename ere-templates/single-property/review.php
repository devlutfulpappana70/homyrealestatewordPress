<?php
global $wpdb;
wp_enqueue_script('star-rating');
$current_user = wp_get_current_user();
$user_id = $current_user->ID;
$property_id = get_the_ID();
$property_rating = get_post_meta($property_id, ERE_METABOX_PREFIX . 'property_rating', true);
$rating = $total_reviews = $total_stars = 0;

$comments_query = $wpdb->prepare("SELECT * FROM {$wpdb->comments}  as comment INNER JOIN {$wpdb->commentmeta} as meta WHERE  comment.comment_post_ID = %d AND meta.meta_key = 'property_rating' AND  meta.comment_id = comment.comment_ID AND (comment.comment_approved = 1 OR comment.user_id = %d)", $property_id, $user_id);
$get_comments = $wpdb->get_results($comments_query);
$my_review = $wpdb->get_row( $wpdb->prepare("SELECT * FROM {$wpdb->comments} as comment INNER JOIN {$wpdb->commentmeta} as meta WHERE comment.comment_post_ID = %d AND comment.user_id = %d AND meta.meta_key = 'property_rating' AND meta.comment_id = comment.comment_ID ORDER BY comment.comment_ID DESC", $property_id, $user_id));

if (!is_null($get_comments)) {
    foreach ($get_comments as $comment) {
        if ($comment->comment_approved == 1) {
            $total_reviews++;
            $total_stars += $comment->meta_value;
        }
    }
    if ($total_reviews != 0) {
        $rating = ($total_stars / $total_reviews);
    }
}
?>
<div class="review-panel-one bg-white shadow4 border-20 p-40 mb-50">
    <h4 class="mb-40 xs-pb-30"><?php esc_html_e('Ratings & Reviews', 'homy'); ?></h4>
    <div class="ere-property-element">
        <div class="aggregate-rating d-flex align-items-center gap-5" data-score="<?php echo esc_attr(round($rating, 2)) ; ?>" itemscope
             itemtype="<?php echo ere_server_protocol() ; ?>schema.org/AggregateRating">
            <div class="ratings-summary d-flex flex-column gap-1">
                <span class="ratings-average" itemprop="ratingValue"><?php echo wp_kses_post(round($rating, 2)) ; ?></span>
                <input class="rating ere-show-rating-only" name="rating" value="<?php echo esc_attr($rating); ?>"
                       type="text" data-size="sm">
                <span class="ratings-count"
                      itemprop="reviewCount"><?php printf(_n('%s Review', '%s Reviews', $total_reviews, 'homy'), $total_reviews); ?></span>
            </div>
            <div class="overall-rating">
                <ul class="reviews-box">
                    <?php
                    for ($i = 5; $i >= 1; $i--):?>
                        <li>
                            <span class="label"><?php echo esc_html($i); ?></span>
                            <span class="item-list">
                                <?php if ($total_reviews > 0) { ?>
                                    <span
                                        style="width: <?php echo esc_attr($property_rating[$i] > 0 && $total_reviews > 0 ? (round(($property_rating[$i] / $total_reviews) * 100, 2)) : 0) ; ?>%"></span>
                                <?php } else { ?>
                                    <span style="width: 0%"></span>
                                <?php } ?>
                            </span>
                            <span
                                class="label"><?php echo wp_kses_post(isset($property_rating[$i]) && $property_rating[$i] > 0 && $total_reviews > 0 ? (round(($property_rating[$i] / $total_reviews) * 100, 2)) : 0); ?>
                                %</span>
                        </li>
                    <?php endfor; ?>
                </ul>
            </div>
        </div>
        <h4 class="reviews-count mb-0"><?php printf(_n('%s Review', '%s Reviews', $total_reviews, 'homy'), $total_reviews); ?></h4>
        <div class="review-wrapper mb-35">
            <?php if (!is_null($get_comments)) {
                foreach ($get_comments as $comment) {
                    $user_custom_picture = get_the_author_meta(ERE_METABOX_PREFIX . 'author_custom_picture', $comment->user_id);
                    $author_picture_id = get_the_author_meta(ERE_METABOX_PREFIX . 'author_picture_id', $comment->user_id);
                    $no_avatar_src = ERE_PLUGIN_URL . 'public/assets/images/profile-avatar.png';
                    $width = 80;
                    $height = 80;
                    $default_avatar = ere_get_option('default_user_avatar', '');
                    if ($default_avatar != '') {
                        if (is_array($default_avatar) && $default_avatar['url'] != '') {
                            $resize = ere_image_resize_url($default_avatar['url'], $width, $height, true);
                            if ($resize != null && is_array($resize)) {
                                $no_avatar_src = $resize['url'];
                            }
                        }
                    }
                    $user_link = get_author_posts_url($comment->user_id);
                    ?>
                    <div class="review" itemscope itemtype="<?php echo  ere_server_protocol(); ?>schema.org/Review">
                        <div class="media-left" itemprop="author" itemscope
                             itemtype="<?php echo ere_server_protocol(); ?>schema.org/Person">
                            <figure class="m0">
                                <?php
                                if (!empty($author_picture_id)) {
                                    $author_picture_id = intval($author_picture_id);
                                    if ($author_picture_id) {
                                        $avatar_src = ere_image_resize_id($author_picture_id, $width, $height, true);
                                        ?><a href="<?php echo esc_url($user_link); ?>">
                                        <img src="<?php echo esc_url($avatar_src); ?>"
                                             onerror="this.src = '<?php echo esc_url($no_avatar_src) ?>';"
                                             class="rounded-circle avatar"
                                             alt="<?php the_author_meta('display_name', $comment->user_id); ?>"></a>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <a href="<?php echo esc_url($user_link); ?>">
                                        <img src="<?php echo esc_url($user_custom_picture); ?>"
                                             onerror="this.src = '<?php echo esc_url($no_avatar_src) ?>';"
                                             class="rounded-circle avatar"
                                             alt="<?php the_author_meta('display_name', $comment->user_id); ?>"></a>
                                    <?php
                                }
                                ?>
                            </figure>
                        </div>
                        <div class="media-body text" itemprop="reviewBody">
                            
                            <div class="d-sm-flex justify-content-between">
                            	<div>
                                    <h6 class="name"><a href="<?php echo esc_url($user_link); ?>"><?php the_author_meta('display_name', $comment->user_id); ?></a></h6>
                                    <div class="time fs-16"><?php echo ere_get_comment_time($comment->comment_id); ?></div>
                                </div>
                                <span class="rating-wrap">
                                	<input class="rating ere-show-rating-only" value="<?php echo esc_attr($comment->meta_value); ?>" type="text" data-size="xs">
                                </span>
                            </div>
                            
                            <p class="fs-20 mt-20 mb-0"> <?php echo esc_html($comment->comment_content); ?> </p>
                            
							<?php if ($comment->comment_approved == 0) { ?>
                                <span
                                    class="waiting-for-approval"> <?php esc_html_e('Waiting for approval', 'homy'); ?> </span>
                            <?php } ?>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
        <div class="add-new-review">
            <?php
            if (!is_user_logged_in()) {
                echo '<h4 class="review-title"><a class="login-for-review" href="#" data-toggle="modal" data-target="#ere_signin_modal">' . esc_html__('Login for Review', 'homy') . '</a></h4>';
            } else {
                ?>
                <h4 class="review-title"> <?php esc_html_e('Write a Review', 'homy'); ?> </h4>
                <?php
                if (is_null($my_review)) {
                    ?>
                    <form method="post" action="#">
                        <div class="form-group mb-15">
                            <label class="sr-only"
                                   for="property_rating"> <?php esc_html_e('Write a Review', 'homy'); ?> </label>
                            <input id="property_rating" name="rating" value="5" type="text" data-size="md"
                                   class="rating ere-rating">
                        </div>
                        <div class="input-box-two mb-30">
                            <textarea class="form-control" rows="5" name="message"
                                      placeholder="<?php esc_attr_e('Your review', 'homy'); ?>"></textarea>
                        </div>
                        <button type="submit"
                                class="btn-five text-uppercase sm"><?php esc_html_e('Submit Review', 'homy'); ?></button>
                        <?php wp_nonce_field('ere_submit_review_ajax_nonce', 'ere_security_submit_review'); ?>
                        <input type="hidden" name="action" value="ere_property_submit_review_ajax">
                        <input type="hidden" name="property_id" value="<?php the_ID(); ?>">
                    </form>
                    <?php
                } else {
                    ?>
                    <form method="post" action="#">
                        <div class="form-group mb-15">
                            <label class="sr-only"
                                   for="property_rating"> <?php esc_html_e('Rate This Property', 'homy'); ?> </label>
                            <input id="property_rating" name="rating"
                                   value="<?php echo esc_attr($my_review->meta_value); ?>" type="text" data-size="md"
                                   class="rating ere-rating">
                        </div>
                        <div class="input-box-two mb-30">
                            <textarea class="form-control" rows="5" name="message"
                                      placeholder="<?php esc_attr_e('Your review', 'homy'); ?>"><?php echo esc_html($my_review->comment_content); ?></textarea>
                        </div>
                        <button type="submit"
                                class="btn-five text-uppercase sm"><?php esc_html_e('Update Review', 'homy'); ?></button>
                        <?php wp_nonce_field('ere_submit_review_ajax_nonce', 'ere_security_submit_review'); ?>
                        <input type="hidden" name="action" value="ere_property_submit_review_ajax">
                        <input type="hidden" name="property_id" value="<?php the_ID(); ?>">
                    </form>
                    <?php
                }
            }
            ?>
        </div>
    </div>
    <script>
        jQuery(document).ready(function ($) {
            $('.ere-rating').rating({
                step: 1,
                showClear: false,
                showCaption: false
            });
            $('.ere-show-rating-only').rating({disabled: true, showClear: false, showCaption: false});
            $('.ere-submit-property-rating').click(function (e) {
                e.preventDefault();
                var $this = $(this);
                var $form = $this.parents('form');
                $.ajax({
                    type: 'POST',
                    url: '<?php echo ERE_AJAX_URL ?>',
                    data: $form.serialize(),
                    dataType: 'json',
                    beforeSend: function () {
                        $this.children('i').remove();
                        $this.append('<i class="fa-left fa fa-spinner fa-spin"></i>');
                    },
                    success: function () {
                        window.location.reload();
                    },
                    complete: function () {
                        $this.children('i').removeClass('fa fa-spinner fa-spin');
                        $this.children('i').addClass('fa fa-check');
                    }
                });

            });
        });
    </script>
</div>