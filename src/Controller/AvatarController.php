<?php

namespace App\Controller;

use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class AvatarController extends AbstractController
{
    #[Route('/avatar/{hash}', name: 'showAvatar', methods: ['GET'])]
    public function showAvatar(UtilisateurRepository $userRepository, #[Autowire('%dossier_photo_profil%')] $avatarDirectory, string $hash): Response
    {
        $user = $userRepository->findOneBy(['hashedEmail' => $hash]);

        if (!isset($user)) {
            $this->addFlash('error', 'Utilisateur inexistant');
            return $this->redirectToRoute('home_page');
        }

        if ($user->isHiddenProfile()) {
            $this->addFlash('error', 'Profil masqué');
            return $this->redirectToRoute('home_page');
        }

        $avatarPath = $user->getNomPhotoProfil() !== null ? $avatarDirectory . "/" . $user->getNomPhotoProfil() : $avatarDirectory . "/default.png";

        if (!file_exists($avatarPath)) {
            $avatarPath = $avatarDirectory . "/default.png";
        }

        return new BinaryFileResponse($avatarPath);
    }
}
