<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Http\Event\LoginFailureEvent;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;
use Symfony\Component\Security\Http\Event\LogoutEvent;


class AuthenticationEventListener
{
    public function __construct(private RequestStack $requestStack){}

    #[AsEventListener]
    public function onLoginSuccessEvent(LoginSuccessEvent $event) {
        $flashBag = $this->requestStack->getSession()->getFlashBag();
        $flashBag->add('success', 'Connexion réussi !');
    }

    #[AsEventListener]
    public function onLoginFailureEvent(LoginFailureEvent $event) {
        $flashBag = $this->requestStack->getSession()->getFlashBag();
        $flashBag->add('error', 'Login et/ou mot de passe incorrect !');
    }

    #[AsEventListener]
    public function onLogoutEvent(LogoutEvent $event) {
        $flashBag = $this->requestStack->getSession()->getFlashBag();
        $flashBag->add('success', 'Déconnexion réussi !');
    }

}