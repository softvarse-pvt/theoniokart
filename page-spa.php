<?php
/*
Template Name: ONIO SPA
*/
get_header();
?>
<main id="onioSpaApp" class="spa-app" data-spa-app>
  <section class="spa-view is-active" data-spa-view="home">
    <?php
    onio_render_hero(true);
    onio_render_home_body(true);
    ?>
  </section>

  <section class="spa-view" data-spa-view="services" hidden>
    <?php onio_render_services(true); ?>
  </section>

  <section class="spa-view" data-spa-view="packages" hidden>
    <?php onio_render_packages(true); ?>
  </section>

  <section class="spa-view" data-spa-view="how-it-works" hidden>
    <?php onio_render_how_it_works(true); ?>
  </section>

  <section class="spa-view" data-spa-view="about" hidden>
    <?php onio_render_about(true); ?>
  </section>

  <section class="spa-view" data-spa-view="resources" hidden>
    <?php onio_render_resources(true); ?>
  </section>

  <section class="spa-view" data-spa-view="faqs" hidden>
    <?php onio_render_faqs(true); ?>
  </section>

  <section class="spa-view" data-spa-view="book" hidden>
    <?php onio_render_book(true); ?>
  </section>

  <section class="spa-view" data-spa-view="contact" hidden>
    <?php onio_render_contact(true); ?>
  </section>
</main>
<?php
get_footer();
