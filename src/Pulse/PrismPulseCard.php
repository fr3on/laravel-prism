<?php

namespace Fr3on\Prism\Pulse;

use Fr3on\Prism\ModelDiscovery;
use Laravel\Pulse\Livewire\Card;
use Livewire\Attributes\Lazy;

#[Lazy]
class PrismPulseCard extends Card
{
    /**
     * Define the data to be used by the card.
     */
    public function render()
    {
        // For demonstration, we use our discovery core
        // In a real v1.0, this would summarize previous runs stored in a stats table
        $discovery = new ModelDiscovery();
        $models = $discovery->discover();
        
        $totalModels = count($models);
        
        // This is a placeholder for actual historical audit results
        // In a real environment, you'd pull this from a cache or database
        $healthScore = 100; // 0-100%
        $criticalIssues = 0;

        return view('prism::livewire.pulse.prism-card', [
            'totalModels' => $totalModels,
            'healthScore' => $healthScore,
            'criticalIssues' => $criticalIssues,
        ]);
    }
}
