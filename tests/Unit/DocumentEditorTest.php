<?php

namespace Tests\Unit;

use App\Cms\CmsException;
use App\Cms\DefaultContent;
use App\Cms\DocumentEditor;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DocumentEditorTest extends TestCase
{
    private array $doc;

    protected function setUp(): void
    {
        parent::setUp();
        $this->doc = DefaultContent::make();
    }

    private function apply(array $op): array
    {
        $this->doc = DocumentEditor::apply($this->doc, $op)['doc'];

        return $this->doc;
    }

    public function test_indonesian_and_english_text_can_both_be_edited(): void
    {
        // Regression: "id" is the language key and also a locked item key.
        $doc = $this->apply(['op' => 'set', 'path' => 'hero.title.line1.id', 'value' => 'Terapi Uji']);
        $this->assertSame('Terapi Uji', $doc['hero']['title']['line1']['id']);
        $this->assertSame('Balur therapy', $doc['hero']['title']['line1']['en']);

        $doc = $this->apply(['op' => 'set', 'path' => 'hero.title.line1.en', 'value' => 'Test therapy']);
        $this->assertSame('Test therapy', $doc['hero']['title']['line1']['en']);
    }

    public function test_item_id_stays_locked(): void
    {
        $this->expectException(CmsException::class);
        $this->apply(['op' => 'set', 'path' => 'pricing.services.@balur-therapy.id', 'value' => 'hack']);
    }

    public function test_site_settings_are_not_editable_inline(): void
    {
        $this->expectException(CmsException::class);
        $this->apply(['op' => 'set', 'path' => 'site.whatsapp', 'value' => '1']);
    }

    public function test_text_is_stripped_of_markup_and_blank_is_refused(): void
    {
        $doc = $this->apply(['op' => 'set', 'path' => 'hero.description.en', 'value' => 'Hello <script>alert(1)</script><b>there</b>']);
        $this->assertStringNotContainsString('<', $doc['hero']['description']['en']);

        $this->expectException(CmsException::class);
        $this->apply(['op' => 'set', 'path' => 'hero.description.en', 'value' => '   ']);
    }

    public function test_price_accepts_a_whole_rupiah_amount_and_empty_means_ask(): void
    {
        $path = 'pricing.services.@balur-therapy.price';
        $this->assertSame(375000, $this->apply(['op' => 'set', 'path' => $path, 'value' => '375000'])['pricing']['services'][0]['price']);
        $this->assertNull($this->apply(['op' => 'set', 'path' => $path, 'value' => ''])['pricing']['services'][0]['price']);
    }

    #[DataProvider('badPrices')]
    public function test_bad_prices_are_refused(mixed $value): void
    {
        $this->expectException(CmsException::class);
        $this->apply(['op' => 'set', 'path' => 'pricing.services.@balur-therapy.price', 'value' => $value]);
    }

    public static function badPrices(): array
    {
        return [['0'], ['-5'], ['abc'], ['12.5'], ['2000000000']];
    }

    public function test_cards_can_be_added_hidden_moved_and_removed(): void
    {
        $count = count($this->doc['pricing']['services']);

        $doc = $this->apply(['op' => 'insert', 'path' => 'pricing.services']);
        $this->assertCount($count + 1, $doc['pricing']['services']);
        $new = end($doc['pricing']['services']);
        $this->assertNotEmpty($new['id']);
        $this->assertArrayHasKey('en', $new['name']);
        $this->assertArrayHasKey('id', $new['name']);
        $this->assertCount($count + 1, array_unique(array_column($doc['pricing']['services'], 'id')));

        $doc = $this->apply(['op' => 'hide', 'path' => 'pricing.services.@'.$new['id'], 'hidden' => true]);
        $this->assertTrue(end($doc['pricing']['services'])['hidden']);

        $first = $doc['pricing']['services'][0]['id'];
        $second = $doc['pricing']['services'][1]['id'];
        $doc = $this->apply(['op' => 'move', 'path' => 'pricing.services.@'.$first, 'dir' => 1]);
        $this->assertSame([$second, $first], array_slice(array_column($doc['pricing']['services'], 'id'), 0, 2));

        $doc = $this->apply(['op' => 'remove', 'path' => 'pricing.services.@'.$new['id']]);
        $this->assertCount($count, $doc['pricing']['services']);
    }

    public function test_removing_the_intro_question_keeps_a_valid_initial(): void
    {
        $initial = $this->doc['faq']['initial'];
        $doc = $this->apply(['op' => 'remove', 'path' => 'faq.items.@'.$initial]);
        $ids = array_column($doc['faq']['items'], 'id');
        $this->assertTrue($doc['faq']['initial'] === null || in_array($doc['faq']['initial'], $ids, true));
    }

    public function test_removing_unknown_item_fails(): void
    {
        $this->expectException(CmsException::class);
        $this->apply(['op' => 'remove', 'path' => 'pricing.services.@nope']);
    }

    public function test_sections_can_be_hidden(): void
    {
        $doc = $this->apply(['op' => 'hide', 'path' => 'faq', 'hidden' => true]);
        $this->assertTrue($doc['faq']['hidden']);
    }

    public function test_a_card_can_be_created_from_form_fields(): void
    {
        $doc = $this->apply(['op' => 'insert', 'path' => 'pricing.services', 'fields' => [
            'name' => ['id' => 'Paket Keluarga', 'en' => ''],
            'price' => '1250000',
            'unit' => ['id' => '/ paket', 'en' => '/ package'],
            'description' => ['id' => '', 'en' => ''],
            'icon' => 'icons/talk',
            'topic' => 'session',
        ]]);

        $card = end($doc['pricing']['services']);
        $this->assertSame(['en' => 'Paket Keluarga', 'id' => 'Paket Keluarga'], $card['name']); // empty language copies the other
        $this->assertSame(1250000, $card['price']);
        $this->assertSame('/ package', $card['unit']['en']);
        $this->assertSame('icons/talk', $card['icon']);
        $this->assertNotSame('', $card['description']['en']); // default text keeps it publishable
        $this->assertFalse($card['sample']);
    }

    public function test_card_form_without_a_price_asks_for_pricing(): void
    {
        $doc = $this->apply(['op' => 'insert', 'path' => 'pricing.services', 'fields' => ['name' => ['id' => 'Konsultasi', 'en' => ''], 'price' => null]]);
        $this->assertNull(end($doc['pricing']['services'])['price']);
    }

    public function test_card_form_requires_a_name_and_validates_values(): void
    {
        foreach ([
            ['name' => ['id' => '', 'en' => ''], 'price' => 1000],
            ['name' => ['id' => 'X', 'en' => ''], 'price' => 'gratis'],
            ['name' => ['id' => 'X', 'en' => ''], 'price' => 5000, 'icon' => '../../evil'],
            ['name' => ['id' => 'X', 'en' => ''], 'price' => 5000, 'topic' => 'nope'],
        ] as $fields) {
            try {
                DocumentEditor::apply($this->doc, ['op' => 'insert', 'path' => 'pricing.services', 'fields' => $fields]);
                $this->fail('Expected a CmsException for '.json_encode($fields));
            } catch (CmsException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
