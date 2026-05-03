<?php

namespace INTCore\OneARTFoundation;

use Illuminate\Support\Collection;
use INTCore\OneARTFoundation\Support\JobRunner;

trait ServesFeaturesTrait
{
    use MarshalTrait;

    /**
     * Serve the given feature with the given arguments.
     *
     * @param string $feature
     * @param array  $arguments
     *
     * @return mixed
     */

    public function serve($feature, $arguments = [])
    {
        $featureInstance = $this->marshal(
            $feature,
            new Collection(),
            $arguments
        );

        return app(JobRunner::class)->run($featureInstance);
    }
}
