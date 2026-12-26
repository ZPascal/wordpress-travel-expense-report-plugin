<?php
/**
 * The bundled .mo file must be readable by gettext.
 *
 * Compatible with PHP 8.1 and PHPUnit 9.5+
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class TranslationFileTest extends TestCase {

	/**
	 * Read the German .mo file like gettext does.
	 *
	 * @return array<string,string>
	 */
	private function read_mo(): array {
		$data   = (string) file_get_contents( dirname( __DIR__ ) . '/languages/travel-expense-report-de_DE.mo' );
		$header = unpack( 'Nmagic/Nrev/Ncount/Nids/Nstrs', $data );
		$out    = array();
		for ( $i = 0; $i < $header['count']; $i++ ) {
			$id  = unpack( 'Nlen/Noff', substr( $data, $header['ids'] + 8 * $i, 8 ) );
			$str = unpack( 'Nlen/Noff', substr( $data, $header['strs'] + 8 * $i, 8 ) );
			$out[ substr( $data, $id['off'], $id['len'] ) ] = substr( $data, $str['off'], $str['len'] );
		}
		return $out;
	}

	public function testMoFileMapsEnglishToGerman(): void {
		$mo = $this->read_mo();
		$this->assertSame( 'Vorname', $mo['First name'] );
		$this->assertSame( 'Übersicht', $mo['Overview'] );
		$this->assertSame( 'Bitte die Kostenstellennummer angeben.', $mo['Please enter the cost center number.'] );
	}
}
