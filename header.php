<!doctype html>
<html <?php language_attributes(); ?> class="no-js stop-scroll">
<head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-Q99SEYT2T7"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-Q99SEYT2T7');
</script>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-N6SV4PS4');</script>
<!-- End Google Tag Manager -->

    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width">
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
    <?php
    $favicon = cs_get_option('logo_favicon');
    $favicon_id = is_array($favicon) ? $favicon['id'] : $favicon;
    ?>
    <link rel="icon"
          href="<?php echo wp_get_attachment_image_url($favicon_id, 'favicon-small') ?>"
          sizes="32x32">
    <link rel="icon"
          href="<?php echo wp_get_attachment_image_url($favicon_id, 'favicon-lager') ?>"
          sizes="192x192">
    <link rel="apple-touch-icon-precomposed"
          href="<?php echo wp_get_attachment_image_url($favicon_id, 'favicon-lager') ?>">
    <meta name="msapplication-TileImage"
          content="<?php echo wp_get_attachment_image_url($favicon_id, 'favicon-lager') ?>">
    <script>history.scrollRestoration = "manual"</script>

    <?php wp_head(); ?>


</head>
<body <?php body_class('is-loading'); ?> data-barba="wrapper" style="overflow: hidden">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N6SV4PS4"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<?php do_action('after_body'); ?>
<?php get_template_part('/partials/header'); ?>
<main class="viewPointer">
    <div class="main" data-scroll-container>
        <div class="pageContent js-pageContent" data-barba="container"
             data-barba-namespace="<?php echo 'product' == get_post_type() ? 'product' : 'default' ?>">