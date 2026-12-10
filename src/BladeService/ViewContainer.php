<?php

namespace HelsingborgStad\BladeService;

use Closure;
use Illuminate\Container\Container;

/**
 * A container that can host Laravel's view service provider outside a Laravel application.
 *
 * Since Laravel 11 the view service provider registers callbacks to run when the application
 * terminates. This package has no application lifecycle, so those callbacks are accepted and ignored.
 */
class ViewContainer extends Container
{
    /**
     * Accept a callback to run when the application terminates.
     *
     * @param Closure|string|array $callback The callback, which is never run.
     * @return $this
     */
    public function terminating($callback)
    {
        return $this;
    }
}
