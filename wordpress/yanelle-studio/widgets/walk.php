<?php
if ( ! defined( 'ABSPATH' ) ) exit;
class YS_Walk extends YS_Base {
	public function get_title() { return 'Yanelle House Walk'; }
	public function get_icon() { return 'eicon-parallax'; }
	private function room( $name, $label, $title, $text ) {
		return [ 'name' => [ 'text', 'Name on the Next button', $name ], 'label' => [ 'text', 'Small label', $label ], 'title' => [ 'text', 'Heading', $title ], 'text' => [ 'area', 'Text', $text ] ];
	}
	protected function schema() {
		$pair  = [ 'title' => [ 'text', 'Title', '' ], 'text' => [ 'text', 'Text', '' ] ];
		$rooms = [
			'r1' => $this->room( 'Left wing', 'The studio', 'Every house starts as a drawing', 'We sketch on the site before we open a computer. This is the first drawing of The Pavilion, and the house that came from it.' ),
			'r2' => $this->room( 'Right wing', 'Materials', 'Built from four materials', 'Concrete, cedar, stone and glass, inside and out. None of them needs paint, and all of them look better with age.' )
				+ [ 'list' => [ 'list', 'Materials', [
					[ 'title' => 'Concrete', 'text' => 'Walls, terraces and the pool edge', 'color' => '#a9a6a0' ], [ 'title' => 'Timber', 'text' => 'Cedar walls and ceilings, oak furniture', 'color' => '#9a5a30' ],
					[ 'title' => 'Stone', 'text' => 'Travertine floors that run outdoors', 'color' => '#d9cdb8' ], [ 'title' => 'Glass', 'text' => 'Floor to ceiling, shaded by the roof', 'color' => '#7fa9ab' ] ], $pair + [ 'color' => [ 'color', 'Color', '#a9a6a0' ] ] ] ],
			'r3' => $this->room( 'Living Room', 'In the living room', 'One studio, inside and out', 'The same architects design the building, the rooms and the garden, so nothing is left to match up later.' )
				+ [ 'list' => [ 'list', 'Services', [
					[ 'title' => 'Architecture', 'text' => 'New private houses, from first sketch to handover' ], [ 'title' => 'Interiors', 'text' => 'Joinery, lighting and furniture' ],
					[ 'title' => 'Landscape', 'text' => 'Pools, terraces and planting' ], [ 'title' => 'Renewal', 'text' => 'Additions to houses worth keeping' ] ], $pair ] ],
			'r4' => $this->room( 'Dining Room', 'At the dining table', 'How we work with you', 'Four stages. You approve each one before the next begins.' )
				+ [ 'list' => [ 'list', 'Stages', [
					[ 'title' => 'Visit', 'text' => 'We walk the site with you and sketch' ], [ 'title' => 'Design', 'text' => 'Plans, a model and a budget' ],
					[ 'title' => 'Detail', 'text' => 'Materials, joinery and lighting' ], [ 'title' => 'Build', 'text' => 'Site visits through to handover' ] ], $pair ] ],
			'r5' => $this->room( 'Primary Suite', 'Upstairs, in the bedroom', 'When are you home the most?', 'Sunlight decides where each room should go. Pick a time of day.' ),
			'r6' => $this->room( 'The whole house', 'End of the walk', 'Like how this works?', 'This house and studio are a design concept. I can build a website like it for your business.' )
				+ [ 'btn1' => [ 'text', 'Main button', 'Contact me' ], 'url1' => [ 'text', 'Main button link', '#contact' ], 'btn2' => [ 'text', 'Second button', 'Keep looking' ], 'url2' => [ 'text', 'Second button link', '#projects' ] ],
		];
		foreach ( [ 1 => [ 'Morning', 'Face the bedrooms and kitchen east', 'You wake with the sun and eat breakfast in it. Living rooms sit west and stay cool until late.' ],
			2 => [ 'Midday', 'Open the main rooms south', 'Winter sun reaches the back wall, and a deep roof keeps the high summer sun off the glass.' ],
			3 => [ 'Evening', 'Turn the living rooms west', 'Low light crosses the whole room at the end of the day. Trees and long eaves take off the heat.' ] ] as $i => $d )
			$rooms['r5'] += [ "time$i" => [ 'text', "Button $i", $d[0] ], "sky$i" => [ 'text', "Answer $i", $d[1] ], "skytext$i" => [ 'area', "Answer $i text", $d[2] ] ];

		$out = [ 'First screen' => [
			'label' => [ 'text', 'Small label', 'Design concept' ], 'line1' => [ 'text', 'Headline, line 1', 'From Drafting' ], 'line2' => [ 'text', 'Headline, line 2', 'To Building' ],
			'text' => [ 'area', 'Text', 'A concept website for an architecture studio. Scroll to walk through the house.' ],
			'card' => [ 'text', 'Card title', 'The Pavilion Pool' ], 'cardtext' => [ 'text', 'Card text', '6,400 sq ft, Austin TX' ],
			'count' => [ 'text', 'Year card, small text', '01 / 04' ], 'done' => [ 'text', 'Year card, bottom text', 'completed' ] ] ];
		foreach ( [ 'r1' => 'Stop 1: left wing', 'r2' => 'Stop 2: right wing', 'r3' => 'Stop 3: living room', 'r4' => 'Stop 4: dining room', 'r5' => 'Stop 5: bedroom', 'r6' => 'Stop 6: end' ] as $r => $title )
			foreach ( $rooms[ $r ] as $k => $f ) $out[ $title ][ "{$r}_$k" ] = $f;

		$out['Pictures'] = [
			'photo'    => [ 'image', 'House photo', 'photo.webp', 'Landscape, 16:9. The walk enters through the glass doors in the middle of this picture, so a new house needs its doors in the same place.' ],
			'sketch'   => [ 'image', 'House sketch', 'sketch.webp', 'Must line up exactly with the house photo.' ],
			'living'   => [ 'image', 'Living room', 'rooms/living.webp', 'Landscape, 16:9.' ],
			'dining'   => [ 'image', 'Dining room', 'rooms/dining.webp', 'Landscape, 16:9.' ],
			'suite'    => [ 'image', 'Bedroom', 'rooms/suite.webp', 'Landscape, 16:9.' ],
			'cedar'    => [ 'image', 'Wall between living and dining', 'rooms/cedar.webp' ],
			'concrete' => [ 'image', 'Other walls and floors', 'rooms/concrete.webp' ],
			'alt'      => [ 'area', 'Picture description for screen readers', 'The Pavilion, a two-storey house in cedar, concrete and glass beside a pool, shown as an ink sketch and as a photograph' ],
		];
		return $out;
	}
	/** Each picture as [ first light copy, large, phone ]. A picture the client uploads has one size. */
	private function pics( $s ) {
		$own  = [ 'photo' => [ 'photo-m', 'photo', 'photo-p' ], 'sketch' => [ 'sketch-m', 'sketch', 'sketch-p' ], 'living' => [ '', 'rooms/living', 'rooms/living-m' ], 'dining' => [ '', 'rooms/dining', 'rooms/dining-m' ],
			'suite' => [ '', 'rooms/suite', 'rooms/suite-m' ], 'cedar' => [ '', 'rooms/cedar', 'rooms/cedar' ], 'concrete' => [ '', 'rooms/concrete', 'rooms/concrete' ] ];
		$base = YS_URL . 'assets/'; $out = [];
		foreach ( $own as $k => $files ) {
			$url = $s[ $k ]['url'] ?? '';
			$bundled = ! $url || substr( $url, -strlen( "/assets/{$files[1]}.webp" ) ) === "/assets/{$files[1]}.webp";
			$out[ $k ] = $bundled ? array_map( function ( $f ) use ( $base ) { return $f ? "$base$f.webp" : ''; }, $files ) : [ '', $url, $url ];
		}
		return $out;
	}
	private function open( $s, $r, $id = '' ) {
		echo '<article class="panel room" data-name="' . esc_attr( $s[ $r . '_name' ] ) . '"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '><div class="say"><p class="label">' . $this->t( $s[ $r . '_label' ] ) . '</p><h2>' . $this->t( $s[ $r . '_title' ] ) . '</h2><p>' . $this->t( $s[ $r . '_text' ] ) . '</p>';
	}
	private function rows( $rows, $tag, $class ) {
		echo "<$tag class=\"card list $class\">";
		foreach ( $rows as $l ) {
			$in = '<b>' . $this->t( $l['title'] ) . '</b>' . $this->t( $l['text'] );
			echo '<li>' . ( $class === 'swatch' ? '<i style="background:' . esc_attr( $l['color'] ) . '"></i><span>' . $in . '</span>' : $in ) . '</li>';
		}
		echo "</$tag>";
	}
	protected function render() {
		$s = $this->get_settings_for_display(); $p = $this->pics( $s ); $thumb = $p['photo'][0] ?: $p['photo'][1]; $map = $p['sketch'][0] ?: $p['sketch'][1]; ?>
<div class="ys">
<section id="dive" aria-label="Walk through the house">
  <div id="stage">
    <canvas id="view" role="img" aria-label="<?php echo esc_attr( $s['alt'] ); ?>" data-pics="<?php echo esc_attr( wp_json_encode( $p ) ); ?>"></canvas>
    <div id="tint" aria-hidden="true"></div>
    <div id="shade" aria-hidden="true"></div>
    <div id="split">
      <button type="button" id="handle" role="slider" aria-label="Reveal sketch or photo" aria-valuemin="0" aria-valuemax="100" aria-valuenow="73">
        <span>SKETCH</span><svg width="24" height="12" viewBox="0 0 24 12" aria-hidden="true"><path d="M8 0v12L1 6zM16 0v12l7-6z" fill="currentColor"/></svg><span>PHOTO</span>
      </button>
    </div>
    <div class="panel" id="intro">
      <div class="say">
        <p class="label"><?php echo $this->t( $s['label'] ); ?></p>
        <h1><span><?php echo $this->t( $s['line1'] ); ?></span> <span><?php echo $this->t( $s['line2'] ); ?></span></h1>
        <p><?php echo $this->t( $s['text'] ); ?></p>
      </div>
      <div class="cards">
        <button type="button" class="card next" data-go="0"><img src="<?php echo esc_url( $thumb ); ?>" alt=""><span><small>NEXT</small><b><?php echo $this->t( $s['card'] ); ?></b><em><?php echo $this->t( $s['cardtext'] ); ?></em></span><i aria-hidden="true"><svg width="8" height="12" viewBox="0 0 8 12"><path d="M1.5 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></i></button>
        <div class="card year"><small><?php echo $this->t( $s['count'] ); ?></small><strong data-year><?php echo esc_html( wp_date( 'Y' ) ); ?></strong><em><?php echo $this->t( $s['done'] ); ?></em></div>
      </div>
      <div class="hint" aria-hidden="true"><i></i><b>SCROLL TO EXPLORE</b><span>DRAG TO REVEAL</span></div>
    </div>
    <?php
	$this->open( $s, 'r1' ); echo '</div></article>';
	$this->open( $s, 'r2' ); echo '</div>'; $this->rows( $s['r2_list'], 'ul', 'swatch' ); echo '</article>';
	$this->open( $s, 'r3' ); echo '</div>'; $this->rows( $s['r3_list'], 'ul', '' ); echo '</article>';
	$this->open( $s, 'r4' ); echo '</div>'; $this->rows( $s['r4_list'], 'ol', 'steps' ); echo '</article>';
	$this->open( $s, 'r5', 'skyroom' ); ?></div>
      <div class="card sky">
        <div class="seg" role="group" aria-label="Time of day"><?php for ( $i = 1; $i < 4; $i++ ) echo '<button type="button" data-sky="' . ( $i - 1 ) . '" data-title="' . esc_attr( $s[ "r5_sky$i" ] ) . '" data-text="' . esc_attr( $s[ "r5_skytext$i" ] ) . '" aria-pressed="' . ( $i === 3 ? 'true' : 'false' ) . '">' . esc_html( $s[ "r5_time$i" ] ) . '</button>'; ?></div>
        <div class="sun"><svg viewBox="0 0 240 92" aria-hidden="true"><path d="M20 80A100 74 0 0 1 220 80" fill="none" stroke="#c9ced3" stroke-width="1.5" stroke-dasharray="3 5"/><path d="M6 80h228" stroke="#14171a" stroke-width="1.5"/><path d="M88 80V58l-8-1v-5l82 0v5l-8 1v22" fill="#14171a"/><circle id="orb" r="10" fill="#e2923a"/></svg></div>
        <div aria-live="polite"><b id="skyT"></b><p id="skyP"></p></div>
      </div>
    </article>
    <?php $this->open( $s, 'r6' ); ?>
      <p class="acts"><?php
		if ( $s['r6_btn1'] ) echo '<a class="btn" href="' . esc_url( ys_link( $s['r6_url1'] ) ) . '">' . esc_html( $s['r6_btn1'] ) . '</a>';
		if ( $s['r6_btn2'] ) echo '<a class="btn ghost" href="' . esc_url( ys_link( $s['r6_url2'] ) ) . '">' . esc_html( $s['r6_btn2'] ) . '</a>'; ?></p></div>
    </article>
    <button type="button" id="pill"><span class="map"><img src="<?php echo esc_url( $map ); ?>" alt=""><i></i></span><small>Next</small><b></b><svg width="12" height="8" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5l5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></button>
  </div>
</section>
</div>
<?php }
}
