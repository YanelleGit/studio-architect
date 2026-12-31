<?php
if ( ! defined( 'ABSPATH' ) ) exit;
class YS_Header extends YS_Base {
	public function get_title() { return 'Yanelle Header'; }
	public function get_icon() { return 'eicon-header'; }
	protected function schema() {
		$link = [ 'title' => [ 'text', 'Label', 'Link' ], 'url' => [ 'text', 'Link', '#', '#sky, #projects, #residences, #questions, #contact, or a full address' ] ];
		return [
			'Name' => [ 'name' => [ 'text', 'Name', 'YANELLE' ], 'tag' => [ 'text', 'Second line', 'STUDIO ARCHITECTURE' ], 'compact' => [ 'yes', 'Plain bar with no menu', '' ] ],
			'Menu' => [
				'left'  => [ 'list', 'Left links', [ [ 'title' => 'Find Your Sky', 'url' => '#sky' ], [ 'title' => 'Get in Touch', 'url' => '#contact' ] ], $link ],
				'right' => [ 'list', 'Right links', [ [ 'title' => 'Global Residences', 'url' => '#residences' ], [ 'title' => 'View Projects', 'url' => '#projects' ] ], $link ],
				'first' => [ 'text', 'First link in the phone menu', 'The Pavilion' ],
			],
		];
	}
	private function links( $rows ) {
		foreach ( $rows as $l ) echo '<a href="' . esc_url( ys_link( $l['url'] ) ) . '">' . esc_html( $l['title'] ) . '</a>';
	}
	protected function render() {
		$s = $this->get_settings_for_display(); $plain = $s['compact'] === 'yes';
		$name = '<b>' . esc_html( $s['name'] ) . '</b> <span>' . esc_html( $s['tag'] ) . '</span>'; ?>
<div class="ys<?php echo $plain ? ' plain' : ''; ?>">
<a class="skip" href="<?php echo $plain ? '#main' : '#projects'; ?>"><?php echo $plain ? 'Skip to content' : 'Skip to projects'; ?></a>
<?php if ( $plain ) : ?>
<header class="solid"><a class="mark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo $name; ?></a></header>
<?php else : ?>
<header>
  <nav aria-label="Studio"><?php $this->links( $s['left'] ); ?></nav>
  <a class="mark" href="<?php echo esc_url( ys_link( '#home' ) ); ?>" aria-label="<?php echo esc_attr( $s['name'] . ' ' . $s['tag'] ); ?>, back to top"><?php echo $name; ?></a>
  <nav aria-label="Work"><?php $this->links( $s['right'] ); ?></nav>
  <button type="button" id="burger" aria-expanded="false" aria-controls="menu" aria-label="Menu"><i></i><i></i></button>
</header>
<div id="menu" hidden><?php
	$all = array_merge( $s['left'], $s['right'] );
	usort( $all, function ( $a, $b ) { return ( $a['url'] === '#contact' ) <=> ( $b['url'] === '#contact' ); } ); // contact goes last
	$this->links( array_merge( [ [ 'title' => $s['first'], 'url' => '#home' ] ], $all ) ); ?></div>
<?php endif; ?>
</div>
<?php }
}
