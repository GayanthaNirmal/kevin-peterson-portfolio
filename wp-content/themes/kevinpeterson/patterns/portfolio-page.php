<?php
/**
 * Title: Kevin Peterson — One Page Portfolio
 * Slug: kevinpeterson/portfolio-page
 * Categories: featured
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 * Description: Full one-page portfolio layout: video hero, about, works gallery, services and contact form.
 *
 * @package kevinpeterson
 */

$kp_video    = esc_url( get_theme_file_uri( 'assets/video/hero-bg.mp4' ) );
$kp_portrait = esc_url( get_theme_file_uri( 'assets/img/about-portrait.jpg' ) );
$kp_work1    = esc_url( get_theme_file_uri( 'assets/img/work-01.jpg' ) );
$kp_work2    = esc_url( get_theme_file_uri( 'assets/img/work-02.jpg' ) );
$kp_work3    = esc_url( get_theme_file_uri( 'assets/img/work-03.jpg' ) );
$kp_work4    = esc_url( get_theme_file_uri( 'assets/img/work-04.jpg' ) );
$kp_work5    = esc_url( get_theme_file_uri( 'assets/img/work-05.jpg' ) );
$kp_serv1    = esc_url( get_theme_file_uri( 'assets/img/services-01.jpg' ) );
$kp_serv2    = esc_url( get_theme_file_uri( 'assets/img/services-02.jpg' ) );
?>
<!-- wp:cover {"url":"<?php echo $kp_video; ?>","backgroundType":"video","dimRatio":60,"customOverlayColor":"#0c0c0c","minHeight":100,"minHeightUnit":"vh","align":"full","className":"kp-hero"} -->
<div class="wp-block-cover alignfull kp-hero" style="min-height:100vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim" style="background-color:#0c0c0c"></span><video class="wp-block-cover__video-background intrinsic-ignore" autoplay muted loop playsinline src="<?php echo $kp_video; ?>"></video><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"kp-hero-grid","layout":{"type":"default"}} -->
<div class="wp-block-group kp-hero-grid"><!-- wp:heading {"level":1,"className":"kp-hero-title"} -->
<h1 class="wp-block-heading kp-hero-title">KEVIN<br>PETERSON</h1>
<!-- /wp:heading -->

<!-- wp:group {"className":"kp-hero-aside","layout":{"type":"default"}} -->
<div class="wp-block-group kp-hero-aside"><!-- wp:paragraph {"className":"kp-hero-tagline"} -->
<p class="kp-hero-tagline">STYLE IS THE ARMOUR YOU WEAR INTO THE WORLD. I DESIGN IT TO FIT ONLY YOU.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kp-hero-links"} -->
<p class="kp-hero-links"><a href="#works">SEE MY WORK</a> <a href="#contact">CONTACT</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"tagName":"section","anchor":"about","align":"full","className":"kp-section kp-about","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-section kp-about" id="about"><!-- wp:group {"className":"kp-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group kp-section-head"><!-- wp:heading {"className":"kp-section-title"} -->
<h2 class="wp-block-heading kp-section-title">ABOUT</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"kp-about-grid"} -->
<div class="wp-block-columns kp-about-grid"><!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-parallax"} -->
<figure class="wp-block-image size-full kp-parallax"><img src="<?php echo $kp_portrait; ?>" alt="Kevin Peterson — fashion designer portrait"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:columns {"className":"kp-about-cols"} -->
<div class="wp-block-columns kp-about-cols"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small">MY NAME IS KEVIN PETERSON, AND FASHION HAS BEEN MY LANGUAGE FOR OVER 10 YEARS. I WORK ACROSS COUTURE, READY-TO-WEAR AND EDITORIAL STYLING — FROM CLEAN, MINIMAL SILHOUETTES TO BOLD AVANT-GARDE STATEMENTS. MY CLIENTS' TRUST AND CONFIDENCE ARE THE GREATEST COMPLIMENTS TO MY WORK.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small">A GARMENT IS MORE THAN FABRIC AND THREAD. IT'S A STATEMENT — A SECOND SKIN THAT TELLS YOUR STORY BEFORE YOU SPEAK. I CREATE PIECES THAT HONOUR YOUR SHAPE, YOUR CHARACTER AND YOUR AMBITIONS, WITH PRECISE TAILORING AND UNCOMPROMISING QUALITY AS MY PRINCIPLES.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:heading {"level":3,"className":"kp-statement"} -->
<h3 class="wp-block-heading kp-statement">READY TO REDEFINE YOUR STYLE?<br>THEN I'M YOUR DESIGNER.</h3>
<!-- /wp:heading --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"works","align":"full","className":"kp-section kp-works","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-section kp-works" id="works"><!-- wp:group {"className":"kp-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group kp-section-head"><!-- wp:heading {"className":"kp-section-title"} -->
<h2 class="wp-block-heading kp-section-title">WORKS</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kp-works-intro","layout":{"type":"default"}} -->
<div class="wp-block-group kp-works-intro"><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small">IN EVERY SEAM, EVERY SILHOUETTE — CRAFT AND CHARACTER. MY DESIGNS CARRY YOUR IDENTITY IN ITS PUREST FORM.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kp-works-track","layout":{"type":"default"}} -->
<div class="wp-block-group kp-works-track"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $kp_work1; ?>" alt="Streetwear look — washed denim and vintage vest"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $kp_work2; ?>" alt="Editorial look — silk bow blouse and tailored trousers"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $kp_work3; ?>" alt="Oversized streetwear layering in black and blue"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $kp_work4; ?>" alt="Playful kidswear styling — beret and wide denim"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $kp_work5; ?>" alt="Monochrome couture gown with layered skirt"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="kp-works-nav"><button class="kp-arrow kp-prev" aria-label="Previous works">&#8592;</button><button class="kp-arrow kp-next" aria-label="Next works">&#8594;</button></div>
<!-- /wp:html --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"services","align":"full","className":"kp-section kp-services","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-section kp-services" id="services"><!-- wp:group {"className":"kp-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group kp-section-head"><!-- wp:heading {"className":"kp-section-title"} -->
<h2 class="wp-block-heading kp-section-title">SERVICES</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"kp-services-grid"} -->
<div class="wp-block-columns kp-services-grid"><!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-parallax"} -->
<figure class="wp-block-image size-full kp-parallax"><img src="<?php echo $kp_serv1; ?>" alt="Fashion concept moodboard collage"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-parallax"} -->
<figure class="wp-block-image size-full kp-parallax"><img src="<?php echo $kp_serv2; ?>" alt="Runway show in motion"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66%"} -->
<div class="wp-block-column" style="flex-basis:66%"><!-- wp:group {"className":"kp-service","layout":{"type":"default"}} -->
<div class="wp-block-group kp-service"><!-- wp:heading {"level":3,"className":"kp-service-title"} -->
<h3 class="wp-block-heading kp-service-title">01. CUSTOM COUTURE DESIGN</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small">ONE-OF-A-KIND GARMENTS DESIGNED AND TAILORED FROM SCRATCH IN VARIOUS STYLES: MINIMAL, AVANT-GARDE, CLASSIC, STREETWEAR AND MORE — BUILT AROUND YOUR BODY, YOUR STORY AND YOUR OCCASION.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kp-service","layout":{"type":"default"}} -->
<div class="wp-block-group kp-service"><!-- wp:heading {"level":3,"className":"kp-service-title"} -->
<h3 class="wp-block-heading kp-service-title">02. FASHION SKETCH &amp; CONCEPT</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small">A PERSONALISED APPROACH FOR EVERY CLIENT. I CREATE UNIQUE FASHION SKETCHES AND CONCEPT BOARDS THAT HIGHLIGHT YOUR INDIVIDUALITY.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kp-service","layout":{"type":"default"}} -->
<div class="wp-block-group kp-service"><!-- wp:heading {"level":3,"className":"kp-service-title"} -->
<h3 class="wp-block-heading kp-service-title">03. WARDROBE RESTYLING</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small">REFRESHING AND REWORKING YOUR EXISTING WARDROBE WITH MODERN TAILORING TECHNIQUES — OLD FAVOURITES, REIMAGINED.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kp-service","layout":{"type":"default"}} -->
<div class="wp-block-group kp-service"><!-- wp:heading {"level":3,"className":"kp-service-title"} -->
<h3 class="wp-block-heading kp-service-title">04. PERSONAL STYLING CONSULTATION</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small">A DETAILED DISCUSSION OF YOUR IDEAS, ADVICE ON STYLE, FIT AND FABRIC, AND AFTERCARE GUIDANCE FOR YOUR GARMENTS.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"contact","align":"full","className":"kp-section kp-contact","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-section kp-contact" id="contact"><!-- wp:group {"className":"kp-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group kp-section-head"><!-- wp:heading {"className":"kp-section-title"} -->
<h2 class="wp-block-heading kp-section-title">CONTACT</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"kp-contact-grid"} -->
<div class="wp-block-columns kp-contact-grid"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small">1234 MELROSE AVENUE, LOS ANGELES<br>CA 90046, USA<br>+1 (323) 555-7890<br>HELLO@KEVINPETERSON.COM</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kp-small"} -->
<p class="kp-small">MON–FRI: 10:00 AM – 6:00 PM<br>SAT: 11:00 AM – 4:00 PM<br>SUN: CLOSED</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kp-socials"} -->
<p class="kp-socials"><a href="#" rel="noopener">INSTAGRAM</a> <a href="#" rel="noopener">FACEBOOK</a> <a href="#" rel="noopener">PINTEREST</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:heading {"level":3,"className":"kp-form-title"} -->
<h3 class="wp-block-heading kp-form-title">LET'S GET STARTED</h3>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[kp_contact_form]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
