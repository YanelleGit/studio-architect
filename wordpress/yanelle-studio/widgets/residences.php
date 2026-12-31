<?php
if ( ! defined( 'ABSPATH' ) ) exit;
class YS_Residences extends YS_Base {
	public function get_title() { return 'Yanelle Residences'; }
	public function get_icon() { return 'eicon-image-box'; }
	protected function schema() {
		return [ 'Content' => [ 'title' => [ 'text', 'Heading', 'The site decides the house' ], 'image' => [ 'image', 'Picture', 'stone.webp' ], 'alt' => [ 'text', 'Picture description', 'Stone and brick house with dark timber panels, lit from inside at sunset' ],
			'items' => [ 'list', 'Points (four fit best)', [
				[ 'title' => 'Open land', 'text' => 'Stone and brick take the weather, and tall windows look out over the fields.' ], [ 'title' => 'Hillside', 'text' => 'Living rooms move to the edge, and the glass slides away so the view comes in.' ],
				[ 'title' => 'Waterside', 'text' => 'We lift the floor clear of the bank and leave the stream to run underneath.' ], [ 'title' => 'City', 'text' => 'Screens and curtains filter the street, and the light still reaches the back wall.' ],
			], [ 'title' => [ 'text', 'Title', '' ], 'text' => [ 'area', 'Text', '' ] ] ] ] ];
	}
	protected function render() {
		$s = $this->get_settings_for_display(); ?>
<div class="ys">
<section id="residences">
  <img src="<?php echo $this->img( $s['image'] ); ?>" alt="<?php echo esc_attr( $s['alt'] ); ?>" loading="lazy">
  <div class="wrap"><h2><?php echo $this->t( $s['title'] ); ?></h2>
  <dl><?php foreach ( $s['items'] as $l ) echo '<div><dt>' . $this->t( $l['title'] ) . '</dt><dd>' . $this->t( $l['text'] ) . '</dd></div>'; ?></dl></div>
</section>
</div>
<?php }
}
