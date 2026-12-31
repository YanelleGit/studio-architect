<?php
if ( ! defined( 'ABSPATH' ) ) exit;
class YS_Questions extends YS_Base {
	public function get_title() { return 'Yanelle Questions'; }
	public function get_icon() { return 'eicon-help-o'; }
	protected function schema() {
		return [ 'Content' => [ 'title' => [ 'text', 'Heading', 'Common questions' ], 'items' => [ 'list', 'Questions', [
			[ 'title' => 'Do I need to own land first?', 'text' => 'No. If you are still looking, send us the sites you are considering and we can talk through what each would allow.' ],
			[ 'title' => 'Do you work on existing houses?', 'text' => 'Yes. We look at the building first, then tell you whether an addition, a renovation or a new house makes more sense.' ],
			[ 'title' => 'Can you design the interiors as well?', 'text' => 'Yes. Joinery, lighting and furniture can be part of the same commission.' ],
			[ 'title' => 'What should I send you?', 'text' => 'The site address if you have one, a rough budget, when you hope to move in, and any photos of the place.' ],
		], [ 'title' => [ 'text', 'Question', '' ], 'text' => [ 'area', 'Answer', '' ] ] ] ] ];
	}
	protected function render() {
		$s = $this->get_settings_for_display(); ?>
<div class="ys">
<section id="questions">
  <div class="wrap"><h2><?php echo $this->t( $s['title'] ); ?></h2><div>
    <?php foreach ( $s['items'] as $i => $q ) echo '<details' . ( $i ? '' : ' open' ) . '><summary>' . $this->t( $q['title'] ) . '</summary><p>' . $this->t( $q['text'] ) . '</p></details>'; ?>
  </div></div>
</section>
</div>
<?php }
}
