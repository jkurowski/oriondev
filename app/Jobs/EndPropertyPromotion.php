<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

// CMS
use App\Models\Property;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class EndPropertyPromotion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $propertyId;

    public function __construct($propertyId)
    {
        $this->propertyId = $propertyId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $property = Property::find($this->propertyId);

        if (!$property) {
            Log::warning('Property not found with ID: ' . $this->propertyId);
            return;
        }

        // Promocja trwa do końca dnia promotion_end_date - wcześniej nic nie zmieniamy
        // (przy QUEUE_CONNECTION=sync job wykonuje się od razu, bez opóźnienia)
        if (!$property->highlighted || empty($property->promotion_end_date)) {
            return;
        }

        if (Carbon::parse($property->promotion_end_date)->endOfDay()->isFuture()) {
            return;
        }

        $property->highlighted = 0;
        $property->save();
    }
}
