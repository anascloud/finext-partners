<?php
if (!defined('ABSPATH')) {
    exit;
}

// add admin menu
add_action('admin_menu', 'finext_partners_add_seed_menu');

function finext_partners_add_seed_menu() {
    add_submenu_page(
        'edit.php?post_type=partners',
        'Seed Data',
        'Seed Data',
        'manage_options',
        'my-partners-seed',
        'finext_partners_seed_page'
    );
}

// the seed page
function finext_partners_seed_page() {
    ?>
    <div class="wrap">
        <h1>Seed Dummy Partners</h1>
        <p>Creates dummy partners for testing.</p>

        <label>
            Number of partners:
            <input type="number" id="mp-total" value="1000" min="1" max="60000" step="100">
        </label>
        <br><br>
        <button id="seed-start-btn" class="button button-primary">Start Seeding</button>

        <div style="margin-top:20px;max-width:400px;">
            <progress id="mp-progress" value="0" max="100" style="width:100%;"></progress>
            <p id="mp-status">Ready.</p>
        </div>
    </div>

    <script>
    document.getElementById('seed-start-btn').addEventListener('click', function () {
        var total   = parseInt(document.getElementById('mp-total').value) || 1000;
        var done    = 0;
        var batch   = 300;
        var btn     = this;
        var prog    = document.getElementById('mp-progress');
        var status  = document.getElementById('mp-status');

        btn.disabled = true;
        status.textContent = 'Starting...';

        function sendBatch() {
            var remaining = total - done;
            var count = Math.min(batch, remaining);

            if (count <= 0) {
                status.textContent = 'Done! Created ' + done + ' partners.';
                btn.disabled = false;
                return;
            }

            var formData = new FormData();
            formData.append('action', 'finext_partners_do_seed');
            formData.append('count', count);

            fetch(ajaxurl, {
                method: 'POST',
                body: formData
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.success) {
                    done += data.data.inserted;
                    prog.value = Math.round((done / total) * 100);
                    status.textContent = done + ' / ' + total + ' partners created...';
                    sendBatch();
                } else {
                    status.textContent = 'Error: ' + (data.data || 'unknown');
                    btn.disabled = false;
                }
            })
            .catch(function (e) {
                status.textContent = 'Request failed: ' + e.message;
                btn.disabled = false;
            });
        }

        sendBatch();
    });
    </script>
    <?php
}

add_action('wp_ajax_finext_partners_do_seed', function () {

    $count = isset($_POST['count']) ? intval($_POST['count']) : 100;
    if ($count < 1)   $count = 100;
    if ($count > 300) $count = 300;

    $inserted = 0;

    set_time_limit(0);
    wp_raise_memory_limit('admin');
    wp_defer_term_counting(true);
    wp_suspend_cache_invalidation(true);
    remove_all_actions('save_post_partners');
    remove_all_actions('save_post');

    global $wpdb;
    $table_name = $wpdb->prefix . 'partners';


    $service_terms = array('Consulting', 'Development', 'Design', 'Support', 'Training');
    $term_ids = array();
    foreach ($service_terms as $name) {
        $term = term_exists($name, 'partner_service');
        if (!$term) {
            $term = wp_insert_term($name, 'partner_service');
        }
        if (!is_wp_error($term)) {
            $term_ids[] = (int) $term['term_id'];
        }
    }

    $related_pool = $wpdb->get_col(
        "SELECT ID FROM {$wpdb->posts}
         WHERE post_type = 'partners' AND post_status = 'publish'
         ORDER BY ID DESC LIMIT 500"
    );
    $related_pool = array_map('intval', $related_pool);

    $tiers     = array('bronze', 'silver', 'gold', 'platinum');
    $cities    = array('New York', 'London', 'Berlin', 'Tokyo', 'Dubai', 'Sydney', 'Toronto', 'Mumbai');
    $countries = array('USA', 'UK', 'Germany', 'Japan', 'UAE', 'Australia', 'Canada', 'India');

    $field_keys = array(
        'code'                => 'code',
        'tier'                => 'tier',
        'offices'             => 'offices',
        'profile_blocks'      => 'profile_blocks',
        'related_partners'    => 'related_partners',
        'completeness_score'  => 'completeness_score',
    );


    $rows = array();
    for ($i = 0; $i < $count; $i++) {
        $code = 'P' . rand(10000, 99999);
        $tier = $tiers[array_rand($tiers)];
        $score = 30; // code + tier

        $terms = null;
        if (!empty($term_ids) && rand(0, 1)) {
            $chosen = array_rand(array_flip($term_ids), rand(1, min(3, count($term_ids))));
            $terms = is_array($chosen) ? $chosen : array($chosen);
            $score += 15;
        }

        $offices = null;
        if (rand(0, 1)) {
            $offices = array();
            $num_offices = rand(1, 3);
            for ($o = 0; $o < $num_offices; $o++) {
                $offices[] = array(
                    'city'         => $cities[array_rand($cities)],
                    'country'      => $countries[array_rand($countries)],
                    'phone'        => '+1 555-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT),
                    'headquarters' => $o === 0,
                );
            }
            $score += 20;
        }

        $blocks = null;
        if (rand(0, 1)) {
            $blocks = array(
                array(
                    'acf_fc_layout' => 'rich_text',
                    'content'       => '<p>Seeded description for ' . $code . '.</p>',
                ),
            );
            $score += 20;
        }

        $related = null;
        if (!empty($related_pool) && rand(0, 1)) {
            $picks = $related_pool;
            shuffle($picks);
            $related = array_slice($picks, 0, min(3, count($picks)));
            $score += 5;
        }

        $rows[] = compact('code', 'tier', 'score', 'terms', 'offices', 'blocks', 'related');
    }

    $wpdb->query('START TRANSACTION');

    foreach ($rows as $row) {
        $post_id = wp_insert_post(array(
            'post_type'    => 'partners',
            'post_title'   => 'Partner ' . $row['code'],
            'post_content' => 'Seeded partner.',
            'post_status'  => 'publish',
            'post_author'  => 1,
        ));

        if (!$post_id || is_wp_error($post_id)) {
            continue;
        }

        $wpdb->insert($table_name, array(
            'partner_id'          => $post_id,
            'partner_code'        => $row['code'],
            'tier'                => $row['tier'],
            'completeness_score'  => $row['score'],
        ));

        update_field($field_keys['code'], $row['code'], $post_id);
        update_field($field_keys['tier'], $row['tier'], $post_id);
        update_field($field_keys['completeness_score'], $row['score'], $post_id);

        if ($row['terms']) {
            wp_set_object_terms($post_id, $row['terms'], 'partner_service');
        }
        if ($row['offices']) {
            update_field($field_keys['offices'], $row['offices'], $post_id);
        }
        if ($row['blocks']) {
            update_field($field_keys['profile_blocks'], $row['blocks'], $post_id);
        }
        if ($row['related']) {
            update_field($field_keys['related_partners'], $row['related'], $post_id);
        }

        $inserted++;
    }

    $wpdb->query('COMMIT');

    wp_defer_term_counting(false);
    wp_suspend_cache_invalidation(false);

    wp_send_json_success(array('inserted' => $inserted));
});