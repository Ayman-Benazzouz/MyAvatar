<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\SecurityBundle\Security;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private Security $security
    ) {}

    #[Route('/users', name: 'admin_users', methods: ['GET'])]
    public function listUsers(): Response
    {
        $users = $this->entityManager->getRepository(Utilisateur::class)->findAll();
        
        return $this->render('admin/liste_utilisateurs.html.twig', [
            'users' => $users
        ]);
    }

    #[Route('/users/{id}/delete', name: 'admin_delete_user', methods: ['POST'])]
    public function deleteUser(Utilisateur $user): Response
    {
        // Vérifier que l'utilisateur n'est pas un admin
        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            $this->addFlash('error', 'Impossible de supprimer un administrateur.');
            return $this->redirectToRoute('admin_users');
        }

        // Vérifier qu'on ne supprime pas notre propre compte
        $currentUser = $this->security->getUser();
        if ($user->getId() === $currentUser->getId()) {
            $this->addFlash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            return $this->redirectToRoute('admin_users');
        }

        $this->entityManager->remove($user);
        $this->entityManager->flush();

        $this->addFlash('success', "L'utilisateur {$user->getLogin()} a été supprimé avec succès.");
        
        return $this->redirectToRoute('admin_users');
    }
}
