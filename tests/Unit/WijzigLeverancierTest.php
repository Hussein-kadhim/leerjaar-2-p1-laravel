<?php

namespace Tests\Unit;

use App\Models\Leverancier;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class WijzigLeverancierTest extends TestCase
{
    public function test_leverancier_model_heeft_een_belongsto_relatie_met_contact(): void
    {
        $leverancier = new Leverancier();
        $this->assertInstanceOf(BelongsTo::class, $leverancier->contact());
    }

    public function test_leverancier_model_bevat_alle_vereiste_fillable_attributen_voor_wijzigen(): void
    {
        $leverancier = new Leverancier();
        $fillables = $leverancier->getFillable();

        $this->assertContains('Naam', $fillables);
        $this->assertContains('ContactPersoon', $fillables);
        $this->assertContains('LeverancierNummer', $fillables);
        $this->assertContains('Mobiel', $fillables);
        $this->assertContains('ContactId', $fillables);
    }
}
