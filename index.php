<?php
get_header();
$slug = get_query_var('neon_page', '');
if ($slug === '') {
    if (is_singular()) {
        $slug = get_post_field('post_name', get_queried_object_id());
    }
    if (is_front_page() || (!$slug && is_home())) {
        $slug = 'home';
    }
}
?>
<main>
<?php
if ($slug === 'marketplace' || $slug === 'packages') {
    onio_render_packages(false);
} elseif ($slug === 'services') {
    onio_render_services(false);
} elseif ($slug === 'resources') {
    onio_render_resources(false);
} elseif ($slug === 'about') {
    onio_render_about(false);
} elseif ($slug === 'how-it-works') {
    onio_render_how_it_works(false);
} elseif ($slug === 'faqs') {
    onio_render_faqs(false);
} elseif ($slug === 'book') {
    onio_render_book(false);
} elseif ($slug === 'contact') {
    onio_render_contact(false);
} else {
    onio_render_hero(false);
    onio_render_home_body(false);
}
?>
</main>
<?php
get_footer();
