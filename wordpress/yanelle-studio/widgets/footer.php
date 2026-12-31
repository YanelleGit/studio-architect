<?php
if ( ! defined( 'ABSPATH' ) ) exit;
class YS_Footer extends YS_Base {
	public function get_title() { return 'Yanelle Footer'; }
	public function get_icon() { return 'eicon-footer'; }
	protected function schema() {
		return [ 'Content' => [
			'compact' => [ 'yes', 'Legal links only', '' ],
			'lead' => [ 'text', 'Heading', 'Like this design?' ], 'ask' => [ 'area', 'Text', 'Contact me to have a website like this built for you.' ], 'btn' => [ 'text', 'Button', 'Email me' ], 'subject' => [ 'text', 'Subject of that email', 'I like your architecture website' ],
			'links' => [ 'list', 'Links', [ [ 'title' => 'Find Your Sky', 'url' => '#sky' ], [ 'title' => 'View Projects', 'url' => '#projects' ], [ 'title' => 'Global Residences', 'url' => '#residences' ], [ 'title' => 'Questions', 'url' => '#questions' ] ], [ 'title' => [ 'text', 'Label', 'Link' ], 'url' => [ 'text', 'Link', '#' ] ] ],
			'site' => [ 'text', 'Portfolio link', 'https://yanellegit.github.io/personal_portfolio_yanelle/' ], 'sitelabel' => [ 'text', 'Portfolio link text', 'My portfolio' ],
			'big' => [ 'text', 'Large name', 'YANELLE' ], 'tag' => [ 'text', 'Bottom label', 'DESIGN CONCEPT' ],
			'note' => [ 'area', 'Bottom text', 'Yanelle Studio Architecture is a concept, not a working architecture practice. The projects, services and answers are made-up examples, and some of the room pictures are generated.' ],
		] ];
	}
	protected function render() {
		$s = $this->get_settings_for_display(); $mail = ys_email();
		if ( $s['compact'] === 'yes' ) { echo '<div class="ys plain"><footer><div class="wrap">' . ys_legal_nav() . '</div></footer></div>'; return; } ?>
<div class="ys">
<footer><div class="wrap">
  <div class="top">
    <div><p class="lead"><?php echo $this->t( $s['lead'] ); ?></p><p class="ask"><?php echo $this->t( $s['ask'] ); ?></p><a class="btn" href="<?php echo esc_url( 'mailto:' . $mail . '?subject=' . rawurlencode( $s['subject'] ) ); ?>"><?php echo esc_html( $s['btn'] ); ?></a></div>
    <nav aria-label="Footer"><?php foreach ( $s['links'] as $l ) echo '<a href="' . esc_url( ys_link( $l['url'] ) ) . '">' . esc_html( $l['title'] ) . '</a>'; ?></nav>
    <div class="reach"><a href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo esc_html( $mail ); ?></a><?php if ( $s['site'] ) echo '<a href="' . esc_url( $s['site'] ) . '">' . esc_html( $s['sitelabel'] ) . '</a>'; ?><a href="<?php echo esc_url( ys_link( '#contact' ) ); ?>">Get in Touch</a></div>
  </div>
  <a class="big" href="<?php echo esc_url( ys_link( '#home' ) ); ?>" aria-label="Back to top"><svg viewBox="0 0 1000 168" aria-hidden="true"><text x="500" y="158" text-anchor="middle" textLength="992" lengthAdjust="spacing"><?php echo esc_html( $s['big'] ); ?></text></svg></a>
  <div class="base"><span><?php echo esc_html( $s['tag'] ); ?></span><p><?php echo $this->t( $s['note'] ); ?></p></div>
  <?php echo ys_legal_nav(); ?>
</div></footer>
</div>
<?php }
}
