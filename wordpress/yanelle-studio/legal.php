<?php
/* First text for the legal pages. After setup, edit them in Elementor. */
if ( ! defined( 'ABSPATH' ) ) exit;
$mail = '[ys_email]'; // always the address in Settings > Yanelle Studio
$date = 'Last updated ' . wp_date( 'j F Y' );
$who  = '<h2>Who runs this site</h2><p>This site is a design concept by Mianelle Tan, a web designer. “Yanelle Studio Architecture” is not a real business. Email ' . $mail . ' or visit <a href="https://yanellegit.github.io/personal_portfolio_yanelle/">my personal portfolio</a>.</p>';
return [
	'privacy' => [ 'title' => 'Privacy policy', 'date' => $date, 'content' => $who
		. '<h2>The contact form</h2><p>[ys_form_policy]</p>'
		. '<h2>Hosting</h2><p>This site runs on WordPress. The company that hosts it may log technical details such as your IP address when you visit.</p>'
		. '<h2>Trackers and other services</h2><p>This site has no analytics, advertising or trackers. The fonts are stored on this site, so your browser does not contact a font service.</p>'
		. '<h2>Emails you send</h2><p>If you email me, I receive your address and whatever you write. I use them to reply and to do any work we agree on, and I do not sell them. My email is provided by Google (Gmail).</p>'
		. '<h2>See, correct or delete your data</h2><p>Email ' . $mail . ' from the address you used and ask for a copy, a correction or deletion. I will delete your messages unless the law requires me to keep them.</p>'
		. '<h2>Children</h2><p>This site is for a general audience and is not aimed at children. If a child has sent me personal details, a parent or guardian can email me to have them deleted.</p>' ],
	'terms' => [ 'title' => 'Terms of use', 'date' => $date, 'content' => $who
		. '<h2>A concept, not a business</h2><p>Yanelle Studio Architecture is not a working architecture practice. The projects, services and answers are made-up examples and are not architectural advice.</p>'
		. '<h2>Prices, payments and refunds</h2><p>Nothing is sold on this site and no payment is taken, so there is nothing to refund. If you hire me to build a website, we will agree the price and refund terms in writing before you pay.</p>'
		. '<h2>Content and names</h2><p>Some of the room pictures are generated and do not show real buildings. The fonts are used under the SIL Open Font License.</p>'
		. '<h2>Using this site</h2><p>You may view this site and share links to it. Please do not copy it or present it as your own work without my permission. I try to keep it working, but it may change or go offline at any time.</p>' ],
	'cookies' => [ 'title' => 'Cookie policy', 'date' => $date, 'content' =>
		'<h2>Cookies</h2><p>This site does not set cookies for visitors, and it does not save anything in your browser’s storage, so there is no cookie banner to accept or reject. People who sign in to edit the site get the cookies WordPress needs to keep them signed in.</p>'
		. '<h2>Links to other sites</h2><p>Links on this site lead to my portfolio, which has its own cookie rules.</p>'
		. '<h2>If this changes</h2><p>If I add cookies that are not essential, I will update this page and ask for your choice first.</p>'
		. '<h2>Questions</h2><p>Email ' . $mail . '.</p>' ],
];
