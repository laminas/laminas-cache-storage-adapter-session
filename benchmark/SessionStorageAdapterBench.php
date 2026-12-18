<?php

declare(strict_types=1);

namespace LaminasBench\Cache;

use Laminas\Cache\Storage\Adapter\Benchmark\AbstractStorageAdapterBenchmark;
use Laminas\Cache\Storage\Adapter\Session;
use Laminas\Cache\Storage\Adapter\SessionOptions;
use Laminas\Session\Container as SessionContainer;
use PhpBench\Attributes\Iterations;
use PhpBench\Attributes\Revs;
use PhpBench\Attributes\Warmup;

/**
 * @template-extends AbstractStorageAdapterBenchmark<SessionOptions>
 */

#[Revs(100)]
#[Iterations(10)]
#[Warmup(1)]
final class SessionStorageAdapterBench extends AbstractStorageAdapterBenchmark
{
    public function __construct()
    {
        SessionContainer::setDefaultManager(null);
        $sessionContainer = new SessionContainer('Default');

        parent::__construct(new Session(new SessionOptions([
            'session_container' => $sessionContainer,
        ])));
    }
}
