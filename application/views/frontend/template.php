<style type="text/css">

a {
color: <?= $web['color'] ?>;
}

a:hover {
color: <?= $web['hover'] ?>;
}


/*--------------------------------------------------------------
# Sections
--------------------------------------------------------------*/

.section-header h2 {
  color: <?= $web['color'] ?>;
}

.section-header p {
  color: <?= $web['hover'] ?>;
}


/*--------------------------------------------------------------
# Breadcrumbs
--------------------------------------------------------------*/

.breadcrumbs {
  background: <?= $web['hover'] ?>;
}

.breadcrumbs ol li + li::before {
  color: <?= $web['color'] ?>;
}


/*--------------------------------------------------------------
# Back to top button
--------------------------------------------------------------*/

.back-to-top {
  background: <?= $web['color'] ?>;
}

.back-to-top:hover {
  background: <?= $web['hover'] ?>;
}

/*--------------------------------------------------------------
# Header
--------------------------------------------------------------*/

.header .logo span {
  color: <?= $web['hover'] ?>;
}


/*--------------------------------------------------------------
# Navigation Menu
--------------------------------------------------------------*/

/**
* Desktop Navigation 
*/

.navbar a:hover,
.navbar .active,
.navbar .active:focus,
.navbar li:hover > a {
  color: <?= $web['color'] ?>;
}

.navbar .getstarted {
  background: <?= $web['color'] ?>;
}

.navbar .getstarted:hover {
  background: <?= $web['hover'] ?>;
}

.navbar .dropdown ul a:hover,
.navbar .dropdown ul .active:hover,
.navbar .dropdown ul li:hover > a {
  color: <?= $web['color'] ?>;
}

/**
* Mobile Navigation 
*/

.mobile-nav-toggle {
  color: <?= $web['hover'] ?>;
}

.navbar-mobile a {
  color: <?= $web['hover'] ?>;
}

.navbar-mobile a:hover,
.navbar-mobile .active,
.navbar-mobile li:hover > a {
  color: <?= $web['color'] ?>;
}

.navbar-mobile .dropdown ul a:hover,
.navbar-mobile .dropdown ul .active:hover,
.navbar-mobile .dropdown ul li:hover > a {
  color: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# Hero Section
--------------------------------------------------------------*/

.hero h1 {
  color: <?= $web['hover'] ?>;
}

.hero .btn-get-started {
  background: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# Index Page
--------------------------------------------------------------*/

/*--------------------------------------------------------------
# About
--------------------------------------------------------------*/

.about h3 {
  color: <?= $web['color'] ?>;
}

.about h2 {
  color: <?= $web['hover'] ?>;
}

.about .btn-read-more {
  background: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# Values
--------------------------------------------------------------*/

.values .box h3 {
  color: <?= $web['hover'] ?>;
}

/*--------------------------------------------------------------
# Counts
--------------------------------------------------------------*/

.counts .count-box span {
  color: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# Features
--------------------------------------------------------------*/

.features .feature-box h3 {
  color: <?= $web['hover'] ?>;
}

.features .feature-box:hover i {
  background: <?= $web['color'] ?>;
}

.features .feture-tabs h3 {
  color: <?= $web['hover'] ?>;
}

.features .feture-tabs .nav-link {
  color: <?= $web['hover'] ?>;
}

.features .feture-tabs .nav-link.active {
  color: <?= $web['color'] ?>;
  border-bottom: 3px solid <?= $web['color'] ?>;
}

.features .feture-tabs .tab-content h4 {
  color: <?= $web['hover'] ?>;
}

.features .feture-tabs .tab-content i {
  color: <?= $web['color'] ?>;
}

.features .feature-icons h3 {
  color: <?= $web['hover'] ?>;
}

.features .feature-icons .content .icon-box h4 {
  color: <?= $web['hover'] ?>;
}

.features .feature-icons .content .icon-box i {
  color: <?= $web['color'] ?>;
}


/*--------------------------------------------------------------
# Services
--------------------------------------------------------------*/


.services .service-box.green .icon {
  color: <?= $web['hover'] ?>;
}

.services .service-box.green .read-more {
  color: <?= $web['hover'] ?>;
}

.services .service-box.green:hover {
  background: <?= $web['hover'] ?>;
}
/*--------------------------------------------------------------
# Pricing
--------------------------------------------------------------*/

.pricing .btn-buy {
  color: <?= $web['color'] ?>;
  border: 1px solid <?= $web['color'] ?>;
}

.pricing .btn-buy:hover {
  background: <?= $web['color'] ?>;
}

.pricing .featured {
  background: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# F.A.Q
--------------------------------------------------------------*/

.faq .accordion-button:not(.collapsed) {
  color: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# Portfolio
--------------------------------------------------------------*/

.portfolio #portfolio-flters li:hover,
.portfolio #portfolio-flters li.filter-active {
  color: <?= $web['color'] ?>;
  border-color: <?= $web['color'] ?>;
}

.portfolio .portfolio-wrap .portfolio-info h4 {
  color: <?= $web['hover'] ?>;
}

.portfolio .portfolio-wrap .portfolio-info p {
  color: <?= $web['hover'] ?>;
}

.portfolio .portfolio-wrap .portfolio-links a {
  background: <?= $web['color'] ?>;
}

.portfolio .portfolio-wrap .portfolio-links a:hover {
  background: <?= $web['hover'] ?>;
}

/*--------------------------------------------------------------
# Portfolio Details
--------------------------------------------------------------*/

.portfolio-details
  .portfolio-details-slider
  .swiper-pagination
  .swiper-pagination-bullet {
  border: 1px solid <?= $web['color'] ?>;
}

.portfolio-details
  .portfolio-details-slider
  .swiper-pagination
  .swiper-pagination-bullet-active {
  background-color: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# Testimonials
--------------------------------------------------------------*/
.testimonials .swiper-pagination .swiper-pagination-bullet {
  border: 1px solid <?= $web['color'] ?>;
}

.testimonials .swiper-pagination .swiper-pagination-bullet-active {
  background-color: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# Team
--------------------------------------------------------------*/

.team .member .social a:hover {
  color: <?= $web['hover'] ?>;
}

.team .member .member-info h4 {
  color: <?= $web['hover'] ?>;
}

/*--------------------------------------------------------------
# Clients
--------------------------------------------------------------*/

.clients .clients-slider .swiper-pagination .swiper-pagination-bullet {
  border: 1px solid <?= $web['color'] ?>;
}

.clients .clients-slider .swiper-pagination .swiper-pagination-bullet-active {
  background-color: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# Recent Blog Posts
--------------------------------------------------------------*/

.recent-blog-posts .post-box .post-title {
  color: <?= $web['hover'] ?>;
}

.recent-blog-posts .post-box:hover .post-title {
  color: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# Contact
--------------------------------------------------------------*/

.contact .info-box i {
  color: <?= $web['color'] ?>;
}

.contact .info-box h3 {
  color: <?= $web['hover'] ?>;
}

.contact .php-email-form .sent-message {
  background: <?= $web['hover'] ?>;
}

.contact .php-email-form .loading:before {
  border: 3px solid <?= $web['hover'] ?>;
}

.contact .php-email-form input:focus,
.contact .php-email-form textarea:focus {
  border-color: <?= $web['color'] ?>;
}

.contact .php-email-form button[type="submit"] {
  background: <?= $web['color'] ?>;
}

.contact .php-email-form button[type="submit"]:hover {
  background: <?= $web['hover'] ?>;
}


/*--------------------------------------------------------------
# Blog
--------------------------------------------------------------*/

.blog .entry .entry-title a {
  color: <?= $web['hover'] ?>;
}

.blog .entry .entry-title a:hover {
  color: <?= $web['color'] ?>;
}

.blog .entry .entry-meta {
  color: <?= $web['hover'] ?>;
}

.blog .entry .entry-content .read-more a {
  background: <?= $web['color'] ?>;
}

.blog .entry .entry-content .read-more a:hover {
  background: <?= $web['hover'] ?>;
}

.blog .entry .entry-content blockquote::after {
  background-color: <?= $web['hover'] ?>;
}

.blog .entry .entry-footer i {
  color: <?= $web['color'] ?>;
}

.blog .entry .entry-footer a:hover {
  color: <?= $web['color'] ?>;
}

.blog .blog-author h4 {
  color: <?= $web['hover'] ?>;
}

.blog .blog-comments .comment h5 a:hover {
  color: <?= $web['color'] ?>;
}

.blog .blog-comments .comment h5 .reply {
  color: <?= $web['hover'] ?>;
}

.blog .blog-comments .comment time {
  color: <?= $web['color'] ?>;
}

.blog .blog-comments .reply-form .btn-primary {
  background-color: <?= $web['hover'] ?>;
}

.blog .blog-pagination {
  color: <?= $web['color'] ?>;
}

.blog .blog-pagination li a {
  color: <?= $web['hover'] ?>;
}

.blog .blog-pagination li.active,
.blog .blog-pagination li:hover {
  background: <?= $web['color'] ?>;
}


.blog .sidebar .sidebar-title {
  color: <?= $web['hover'] ?>;
}

.blog .sidebar .search-form form button {

  background: <?= $web['color'] ?>;
}

.blog .sidebar .search-form form button:hover {
  background: <?= $web['hover'] ?>;
}

.blog .sidebar .categories ul a {
  color: <?= $web['hover'] ?>;
}

.blog .sidebar .categories ul a:hover {
  color: <?= $web['color'] ?>;
}

.blog .sidebar .recent-posts h4 a {
  color: <?= $web['hover'] ?>;
}

.blog .sidebar .recent-posts h4 a:hover {
  color: <?= $web['color'] ?>;
}

.blog .sidebar .tags ul a {
  color: <?= $web['hover'] ?>;
}

.blog .sidebar .tags ul a:hover {
  border: 1px solid <?= $web['color'] ?>;
  background: <?= $web['color'] ?>;
}

/*--------------------------------------------------------------
# Footer
--------------------------------------------------------------*/

.footer .footer-newsletter h4 {
  color: <?= $web['hover'] ?>;
}

.footer .footer-newsletter form input[type="submit"] {
  background: <?= $web['color'] ?>;
}

.footer .footer-newsletter form input[type="submit"]:hover {
  background: <?= $web['hover'] ?>;
}

.footer .footer-top .footer-info .logo span {
  color: <?= $web['hover'] ?>;
}

.footer .footer-top .social-links a:hover {
  color: <?= $web['hover'] ?>;
}

.footer .footer-top h4 {
  color: <?= $web['hover'] ?>;
}

.footer .footer-top .footer-links ul a:hover {
  color: <?= $web['color'] ?>;
}

.footer .copyright {
  color: <?= $web['hover'] ?>;
}

.footer .credits {
  color: <?= $web['hover'] ?>;
}

.portfolio .portfolio-pagination {
  color: <?= $web['color'] ?>;
}

.portfolio .portfolio-pagination li a {
  color: <?= $web['hover'] ?>;
}

.portfolio .portfolio-pagination li.active,
.portfolio .portfolio-pagination li:hover {
  background: <?= $web['color'] ?>;
}

.portfolio .btn-read-more {
  background: <?= $web['color'] ?>;
}

.portfolio .sidebar .sidebar-title {
  color: <?= $web['hover'] ?>;
}

.portfolio .sidebar .search-form form button {
  background: <?= $web['color'] ?>;
}

.portfolio .sidebar .search-form form button:hover {
  background: <?= $web['hover'] ?>;
}

.portfolio .sidebar .categories ul a {
  color: <?= $web['hover'] ?>;
}

.portfolio .sidebar .categories ul a:hover {
  color: <?= $web['color'] ?>;
}

.footer .btn-get-started {
  background: <?= $web['color'] ?>;
}


/*--------------------------------------------------------------
# Tema
--------------------------------------------------------------*/


.btn-custome {
  color: #fff;
  background-color: <?= $web['color'] ?>;
  border-color: <?= $web['color'] ?>;
}

.btn-custome:hover {
  color: #fff;
  background-color: <?= $web['hover'] ?>;
  border-color: <?= $web['hover'] ?>;
}

.text-custome {
            color: <?= $web['color'] ?> !important;
        }

        .text-custome:hover {
            color: <?= $web['hover'] ?> !important;
        }
</style>