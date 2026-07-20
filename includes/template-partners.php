<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('finext_partners_get_results')) :

function finext_partners_get_results($mp_page = 1, $tier = '', $search = '') {
    $args = array(
        'post_type'      => 'partners',
        'posts_per_page' => 10,
        'paged'          => $mp_page,
    );

    if (!empty($tier)) {
        $args['meta_query'] = array(
            array(
                'key'     => 'tier',
                'value'   => $tier,
                'compare' => '=',
            ),
        );
    }

    if (!empty($search)) {
        $args['meta_query'][] = array(
            'key'     => 'code',
            'value'   => $search,
            'compare' => 'LIKE',
        );
        $args['s'] = $search;
    }

    $query = new WP_Query($args);
    ob_start();

    ?>
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Tier</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();
                        $ptier = get_field('tier');
                        $score = (int) get_field('completeness_score');
                    ?>
                        <tr>
                            <td><a href="<?php the_permalink(); ?>" class="text-primary text-decoration-none fw-medium"><?php the_title(); ?></a></td>
                            <td><?php echo esc_html(get_field('code')); ?></td>
                            <td><?php echo esc_html($ptier); ?></td>
                            <td><span class="fw-bold"><?php echo $score; ?>%</span></td>
                        </tr>
                    <?php endwhile;
                else : ?>
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">No partners found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($query->have_posts() && $query->max_num_pages > 1) : ?>
            <nav>
                <ul class="pagination justify-content-center flex-wrap">
                    <?php
                    $range = 2;
                    $total = $query->max_num_pages;

                    $page_link = function($page) use ($tier, $search) {
                        $args = array('mp_page' => $page);
                        if (!empty($tier)) $args['tier'] = $tier;
                        if (!empty($search)) $args['search'] = $search;
                        return add_query_arg($args);
                    };

                    if ($mp_page > 1) : ?>
                        <li class="page-item"><a class="page-link" href="<?php echo esc_url($page_link(1)); ?>">&laquo;</a></li>
                        <li class="page-item"><a class="page-link" href="<?php echo esc_url($page_link($mp_page - 1)); ?>">&lsaquo;</a></li>
                    <?php endif;

                    for ($i = 1; $i <= $total; $i++) {
                        if ($i == 1 || $i == $total || ($i >= $mp_page - $range && $i <= $mp_page + $range)) { ?>
                            <li class="page-item <?php echo ($i == $mp_page) ? 'active' : ''; ?>"><a class="page-link" href="<?php echo esc_url($page_link($i)); ?>"><?php echo $i; ?></a></li>
                        <?php } elseif ($i == $mp_page - $range - 1 || $i == $mp_page + $range + 1) { ?>
                            <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
                        <?php }
                    }

                    if ($mp_page < $total) : ?>
                        <li class="page-item"><a class="page-link" href="<?php echo esc_url($page_link($mp_page + 1)); ?>">&rsaquo;</a></li>
                        <li class="page-item"><a class="page-link" href="<?php echo esc_url($page_link($total)); ?>">&raquo;</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif;

    wp_reset_postdata();
    return ob_get_clean();
}

endif;


if (!function_exists('the_partners_listing')) :

function the_partners_listing() {
    $mp_page = isset($_GET['mp_page']) ? max(1, (int) $_GET['mp_page']) : 1;
    $tier   = isset($_GET['tier']) ? sanitize_text_field($_GET['tier']) : '';
    $search = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';
?>
<div class="container my-4">

    <form method="get" class="row g-3 mb-4">
        <div class="col-md-5 position-relative">
            <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted">&#x1F50D;</span>
            <input type="text" name="search" class="form-control ps-5" placeholder="Search by name or code..." value="<?php echo esc_attr($search); ?>">
        </div>
        <div class="col-md-3">
            <select name="tier" class="form-select">
                <option value="">All Tiers</option>
                <option value="bronze" <?php selected($tier, 'bronze'); ?>>Bronze</option>
                <option value="silver" <?php selected($tier, 'silver'); ?>>Silver</option>
                <option value="gold" <?php selected($tier, 'gold'); ?>>Gold</option>
                <option value="platinum" <?php selected($tier, 'platinum'); ?>>Platinum</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
        <div class="col-md-2">
            <a href="<?php echo esc_url(remove_query_arg(array('tier', 'search', 'mp_page'))); ?>" class="btn btn-outline-secondary w-100" style="text-decoration: none;">Reset</a>
        </div>
    </form>

    <div id="mp-results"><?php echo finext_partners_get_results($mp_page, $tier, $search); ?></div>

</div>
<?php
}

endif;