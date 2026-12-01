<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutPageTest extends TestCase
{
    public function test_about_section_contains_the_exact_somali_text_and_english_translation(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('shaqo-yar waxay xubnaha ka caawisaa inay kasbadaan abaal-marinno yaryar oo hufan iyagoo dhammaystiraya hawlaha yaryar ee xaqiijinta leh ee baraha bulshada sida Instagram, Facebook, iyo Telegram. Soo-gudbin kasta waxaa dib u eegis ku sameeya admin, lacag-bixin kasta waxay martaa Zaad, Edahab, ama EVC Plus, lacag-bixinnadana waxaa lagu xaddiday $1.00 oo keliya codsi kasta.')
            ->assertSee('Waxaan hawsha u haynaa mid cad: soo gudbi caddayntaada (oo ay ku jirto sawir marka loo baahdo), la soco heerka dib-u-eegista maalin iyo waqti ahaan, kadibna ka qaado lacagtaada la ansixiyay.')
            ->assertSee('shaqo-yar helps members earn small, transparent rewards by completing verified micro-tasks on social media platforms such as Instagram, Facebook, and Telegram.')
            ->assertSee('We keep the process clear: submit your proof (including an image when needed), follow the review status by day and time, and then collect your approved money.');
    }
}
