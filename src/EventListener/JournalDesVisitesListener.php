<?php

namespace App\EventListener;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;

final class JournalDesVisitesListener
{
    public function __construct(private LoggerInterface $logger) {}

    #[AsEventListener]
    public function onRequestEvent(RequestEvent $event): void
    {
        if ($event->isMainRequest() && $this->concerne($event->getRequest())) {
            $this->logger->info('Visite de ' . $event->getRequest()->getPathInfo());
        }
    }

    #[AsEventListener]
    public function onResponseEvent(ResponseEvent $event): void
    {
        if ($event->isMainRequest() && $this->concerne($event->getRequest())) {
            $event->getResponse()->headers->set('X-Atelier', 'Solidaire');
        }
    }

    private function concerne(Request $request): bool
    {
        $route = $request->attributes->getString('_route');

        return str_starts_with($route, 'machines_') || str_starts_with($route, 'pieces_');
    }
}
