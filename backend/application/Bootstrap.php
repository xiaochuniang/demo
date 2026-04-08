<?php

/**
 * Bootstrap is run before the application dispatches any actions.
 * Methods prefixed with "_init" are executed in order.
 */
class Bootstrap extends Yaf\Bootstrap_Abstract
{
    /**
     * Register application-level plugins and settings here.
     */
    public function _initConfig(): void
    {
        // You can access config via Yaf\Application::app()->getConfig()
    }
}
