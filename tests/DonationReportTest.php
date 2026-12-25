<?php
/**
 * Tests for the donation mode in the generated report and email summary.
 *
 * Compatible with PHP 8.1 and PHPUnit 9.5+
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class DonationReportTest extends TestCase {

	private const IBAN = 'DE89370400440532013000';

	private function report( bool $donate ): string {
		$iban = $donate ? '' : self::IBAN;
		$bic  = $donate ? '' : 'COBADEFFXXX';
		$items = array( array( 'name' => 'Material', 'amount' => 12.5, 'receipt' => null ) );

		return ter_generate_full_report( 'Max', 'Muster', $iban, $bic, 'Camp', 'Stamm', '', $items, array(), array(), 0.0, 0.0, 12.5, $donate );
	}

	private function summary( bool $donate ): string {
		$iban  = $donate ? '' : self::IBAN;
		$bic   = $donate ? '' : 'COBADEFFXXX';
		$items = array( array( 'name' => 'Material', 'amount' => 12.5 ) );

		return ter_generate_email_summary( 'Max', 'Muster', $iban, $bic, 'Camp', 'Stamm', '', $items, 0.0, 0.0, 12.5, $donate );
	}

	public function testFullReportWithoutDonationShowsBankDetails(): void {
		$html = $this->report( false );
		$this->assertStringContainsString( self::IBAN, $html );
		$this->assertStringContainsString( 'COBADEFFXXX', $html );
		$this->assertStringNotContainsString( 'Donation:', $html );
	}

	public function testFullReportWithDonationHidesBankDetailsAndShowsNotice(): void {
		$html = $this->report( true );
		$this->assertStringNotContainsString( self::IBAN, $html );
		$this->assertStringNotContainsString( 'IBAN:', $html );
		$this->assertStringNotContainsString( 'BIC:', $html );
		$this->assertStringContainsString( 'Donation:', $html );
	}

	public function testSummaryWithoutDonationShowsIban(): void {
		$html = $this->summary( false );
		$this->assertStringContainsString( self::IBAN, $html );
		$this->assertStringNotContainsString( 'Donation:', $html );
	}

	public function testSummaryWithDonationHidesIbanAndShowsNotice(): void {
		$html = $this->summary( true );
		$this->assertStringNotContainsString( 'IBAN:', $html );
		$this->assertStringContainsString( 'Donation:', $html );
	}

	public function testDonateDefaultsToFalse(): void {
		$html = ter_generate_email_summary( 'Max', 'Muster', self::IBAN, '', 'Camp', '', '', array(), 0.0, 0.0, 0.0 );
		$this->assertStringContainsString( self::IBAN, $html );
	}

	public function testNoteIsAppendedForDonationWhenTemplateHasNoPlaceholder(): void {
		$out = ter_apply_donation_note( '<p>Hi</p>', true );
		$this->assertStringStartsWith( '<p>Hi</p>', $out );
		$this->assertSame( 1, substr_count( $out, 'Donation:' ) );
	}

	public function testNoteReplacesPlaceholderAtItsPosition(): void {
		$out = ter_apply_donation_note( '<p>A</p>{donation_note}<p>B</p>', true );
		$this->assertStringNotContainsString( '{donation_note}', $out );
		$this->assertSame( 1, substr_count( $out, 'Donation:' ) );
		$this->assertLessThan( strpos( $out, 'Donation:' ), strpos( $out, '<p>A</p>' ) );
		$this->assertGreaterThan( strpos( $out, 'Donation:' ), strpos( $out, '<p>B</p>' ) );
	}

	public function testPlaceholderIsRemovedWithoutDonation(): void {
		$this->assertSame( '<p>A</p><p>B</p>', ter_apply_donation_note( '<p>A</p>{donation_note}<p>B</p>', false ) );
	}

	public function testMessageUnchangedWithoutDonationAndPlaceholder(): void {
		$this->assertSame( '<p>Hi</p>', ter_apply_donation_note( '<p>Hi</p>', false ) );
	}
}
