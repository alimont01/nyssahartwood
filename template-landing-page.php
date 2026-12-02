<?php
/**
 * Template Name: Free book landing page
 *
 */

get_header(); 
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Rochester&display=swap" rel="stylesheet">

<main class="site-main landing-page">

	<section class="container-fluid cream-bg hero-landing-page position-relative overflow-hidden">
		<div class="container z-top">
			<div class="row flex-column-reverse flex-lg-row align-items-center">
				<div class="col-lg-4 pt-4 text-center">
					<img class="nyssa-landing" src="<?php echo get_template_directory_uri(); ?>/assets/img/Nyssa.png" alt="Nyssa Hartwood">
				</div>
				<div class="col-lg-4 pb-4 pb-lg-5 text-center">
					<p class="mt-0 mb-3 fw-bold text-green fs-4 d-none d-lg-block">FREE MEAL-PREP GUIDE</p>
					<h1 class="mb-0">Healing Meals</h1>
					<h1 class="script mb-4 text-green add-swoosh">Prep to Pain Free</h1>

					<p class="fs-5 mb-4 mt-3">
						Prep once and mix and match your ingredients for a week of varied, anti-inflammatory meals.
					</p>
					<a class="button fw-bold" href="#landing-free-book">Get my free guide</a>
					</div>
				<div class="col-lg-4 py-lg-4 ps-4 position-relative text-center">
					<div class="free-stamp position-absolute z-top">FREE GUIDE</div>
					<img class="leaf position-absolute bottom-0 end-0 z-top" src="<?php echo get_template_directory_uri(); ?>/assets/img/coriander.png" alt="Nyssa Hartwood Free Book">
					<img class="landing-book px-3 px-md-0" src="<?php echo get_template_directory_uri(); ?>/assets/img/book-cover-holding.png" alt="Nyssa Hartwood Free Book">
				</div>
			</div>
		</div>
		<img class="kitchen-bg" src="<?php echo get_template_directory_uri(); ?>/assets/img/kitchen-bg.jpg" alt="Nyssa Hartwood Free Book">
	</section>

	<section class="container-fluid light-green-bg py-4 icon-reveal">
		<div class="container">
			<div class="row text-center">
				<div class="col-6 col-lg-3 mb-4 mb-lg-0 remove-br">
					<img class="icon mb-3" src="<?php echo get_template_directory_uri(); ?>/assets/img/icon-1.png" alt="">
					<p class="fs-5 mb-0">Plan once, <br> eat well all week</p>
				</div>
				<div class="col-6 col-lg-3 mb-4 mb-lg-0 remove-br">
					<img class="icon mb-3" src="<?php echo get_template_directory_uri(); ?>/assets/img/icon-2.png" alt="">
					<p class="fs-5 mb-0">A variety of <br> proteins & carbs</p>
				</div>
				<div class="col-6 col-lg-3 mb-4 mb-lg-0 remove-br">
					<img class="icon mb-3" src="<?php echo get_template_directory_uri(); ?>/assets/img/icon-3.png" alt="">
					<p class="fs-5 mb-0">Simple, practical <br> meal prep steps</p>
				</div>
				<div class="col-6 col-lg-3 mb-4 mb-lg-0 remove-br">
					<img class="icon mb-3" src="<?php echo get_template_directory_uri(); ?>/assets/img/icon-4.png" alt="">
					<p class="fs-5 mb-0">Nourishing, <br> anti-inflammatory recipes</p>
				</div>
			</div>
		</div>
	</section>


	<section class="container-fluid cream-bg pt-5">
		<div class="container position-relative">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<img class="w-100 mb-3 mb-lg-0" src="<?php echo get_template_directory_uri(); ?>/assets/img/food.jpg" alt="Nyssa Hartwood">
				</div>
				<div class="col-lg-6 py-4 py-lg-5">
					<h2 class="">What's Inside?</h2>
					<ul class="tick-list fs-5" role="list">
						<li>
							<i class="bi bi-check-lg" aria-hidden="true"></i>
							A simple weekly meal-prep system
						</li>
						<li>
							<i class="bi bi-check-lg" aria-hidden="true"></i>
							A variety of protein options (e.g. salmon, chicken, lean beef, eggs and plant-based choices)
						</li>
						<li>
							<i class="bi bi-check-lg" aria-hidden="true"></i>
							A simple weekly meal-prep system
						</li>
						<li>
							<i class="bi bi-check-lg" aria-hidden="true"></i>
							A variety of protein options (e.g. salmon, chicken, lean beef, eggs and plant-based choices)
						</li>
						<li>
							<i class="bi bi-check-lg" aria-hidden="true"></i>
							A variety of protein options (e.g. salmon, chicken, lean beef, eggs and plant-based choices)
						</li>
					</ul>
				</div>

			</div>

			<img class="leaf position-absolute top-0 end-0 z-top animate-entry" src="<?php echo get_template_directory_uri(); ?>/assets/img/leafs.png" alt="Nyssa Hartwood Free Book">
		</div>
	</section>


	<section id="landing-free-book" class="container-fluid cream-bg py-5">
		<div class="container position-relative">
			<div class="row">
				<div class="col-12">
					<div class="w-100 light-green-bg p-4 px-lg-5 curves">
						<div class="col text-center">
							<h2 class="mb-4">Get Your FREE Guide Today</h2>
						</div>
						<div class="col mb-4 px-lg-5 text-light-green">
							<?php get_template_part( 'template-parts/mailerlite' ); ?>
						</div>
						<div class="col d-flex flex-column flex-lg-row align-items-center justify-content-center">
							<p class="mb-3 mb-lg-0 me-4"><i class="bi bi-envelope me-2"></i>Instant download</p>
							<p class="mb-3 mb-lg-0 me-4"><i class="bi bi-lock me-2"></i>Your details are private</p>
							<p class="mb-3 mb-lg-0 "><i class="bi bi-ban me-2"></i>No spam</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


	<section class="container-fluid cream-bg">
		<div class="container position-relative d-flex align-items-start justify-content-center">
			<img class="lemon z-top mb-4 animate-entry" src="<?php echo get_template_directory_uri(); ?>/assets/img/lemon-landing-page.png" alt="Nyssa Hartwood Free Book">
			<img class="garlic z-top animate-entry" src="<?php echo get_template_directory_uri(); ?>/assets/img/garlic.png" alt="Nyssa Hartwood Free Book">
		</div>
	</section>


	<section class="container-fluid cream-bg">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-6 text-center text-green">
					<p class="fs-2 script mb-4 text-green paint-highlight">A Simple, Supportive Approach to
Nourishing Your Body and Reducing Inflammation</p>
				</div>
			</div>
		</div>
	</section>



</main>


<?php get_footer(); ?>