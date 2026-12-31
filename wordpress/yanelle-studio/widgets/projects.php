<?php
if ( ! defined( 'ABSPATH' ) ) exit;
class YS_Projects extends YS_Base {
	public function get_title() { return 'Yanelle Projects'; }
	public function get_icon() { return 'eicon-gallery-grid'; }
	protected function schema() {
		return [ 'Heading' => [ 'title' => [ 'text', 'Heading', 'Selected projects' ], 'text' => [ 'area', 'Text', 'Sample projects for this concept: a house in the hills, a home above a canyon, a pavilion over a creek and a city apartment.' ] ],
			'Projects' => [ 'items' => [ 'list', 'Projects', [
				[ 'image' => 'photo-p.webp', 'alt' => 'The Pavilion, a two-storey cedar and concrete house, seen across its pool terrace', 'title' => 'The Pavilion', 'text' => 'Private house, Austin TX. Two cedar wings meet around a pool.', 'year' => 'current' ],
				[ 'image' => 'canyon.webp', 'alt' => 'Double-height white living room with a travertine wall and sliding glass open to a canyon', 'title' => 'Canyon House', 'text' => 'A double-height living room that opens fully to the hillside.', 'year' => '' ],
				[ 'image' => 'creek.webp', 'alt' => 'Open timber pavilion with slender columns spanning a rocky creek', 'title' => 'Creek Pavilion', 'text' => 'A timber room for sitting out, built across the water.', 'year' => '' ],
				[ 'image' => 'screen.webp', 'alt' => 'Low room with wooden lattice screens, a paper lantern, lounge chairs and a deep wool rug', 'title' => 'Screen Apartment', 'text' => 'Lattice screens and one deep rug turn a city flat into a retreat.', 'year' => '' ],
			], [ 'image' => [ 'image', 'Picture', 'photo-p.webp' ], 'alt' => [ 'text', 'Picture description', '', 'Say what the picture shows, for people who cannot see it.' ], 'title' => [ 'text', 'Name', 'New project' ], 'text' => [ 'area', 'Text', '' ], 'year' => [ 'text', 'Year', '', 'Type "current" to always show this year.' ] ] ] ] ];
	}
	protected function render() {
		$s = $this->get_settings_for_display(); $n = count( $s['items'] ); ?>
<div class="ys">
<section id="projects">
  <div class="wrap head"><h2><?php echo $this->t( $s['title'] ); ?></h2><p><?php echo $this->t( $s['text'] ); ?></p></div>
  <div class="wrap work"><?php foreach ( $s['items'] as $i => $f ) :
	$class = $i === 0 ? 'wide' : ( $i === 1 && $n === 4 ? 'tall' : '' ); // the tall picture only fits when there are four
	$year  = $f['year'] === 'current' ? '<em data-year>' . esc_html( wp_date( 'Y' ) ) . '</em>' : ( $f['year'] ? '<em>' . esc_html( $f['year'] ) . '</em>' : '' ); ?>
    <figure class="<?php echo esc_attr( $class ); ?>"><img src="<?php echo $this->img( $f['image'] ); ?>" alt="<?php echo esc_attr( $f['alt'] ); ?>" loading="lazy"><figcaption><b><?php echo $this->t( $f['title'] ); ?></b><span><?php echo $this->t( $f['text'] ); ?></span><?php echo $year; ?></figcaption></figure>
  <?php endforeach; ?></div>
</section>
</div>
<?php }
}
