<?php

/**
 * Default controller – handles /index/index (and /).
 */
class IndexController extends Yaf\Controller_Abstract
{
    /**
     * GET /
     * Returns a JSON greeting to verify the skeleton is working.
     */
    public function indexAction(): void
    {
        $this->getResponse()->setHeader('Content-Type', 'application/json');
        $this->getResponse()->setBody(
            json_encode([
                'message' => 'Hello from Yaf!',
                'status'  => 'ok',
            ])
        );

        // Disable automatic view rendering
        Yaf\Dispatcher::getInstance()->disableView();
    }
}
