<?php
if ( ! defined( 'ABSPATH' ) ) exit;
class YS_Text extends YS_Base {
	public function get_title() { return 'Yanelle Text Page'; }
	public function get_icon() { return 'eicon-text'; }
	protected function schema() {
		return [ 'Content' => [ 'title' => [ 'text', 'Title', 'Page title' ], 'date' => [ 'text', 'Line under the title', '' ], 'content' => [ 'html', 'Text', '<p>Write here.</p>' ] ] ];
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<div class="ys"><div class="doc" id="main" tabindex="-1"><h1>' . $this->t( $s['title'] ) . '</h1>' . ( $s['date'] ? '<p class="date">' . $this->t( $s['date'] ) . '</p>' : '' ) . $this->parse_text_editor( $s['content'] ) . '</div></div>';
	}
}
