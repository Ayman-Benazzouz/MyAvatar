<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\ProfilEditType;
use App\Service\UtilisateurManagerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/profil')]
#[IsGranted('ROLE_USER')]
class ProfilController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher,
        private UtilisateurManagerInterface $utilisateurManager
    ) {}

    #[Route('/modifier', name: 'modifier_profil', methods: ['GET', 'POST'])]
    public function modifier(Request $request): Response
    {
        /** @var Utilisateur $user */
        $user = $this->getUser();
        
        $form = $this->createForm(ProfilEditType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // vérifier le mot de passe actuel
            $currentPassword = $form->get('currentPassword')->getData();
            if (!$this->passwordHasher->isPasswordValid($user, $currentPassword)) {
                $this->addFlash('error', 'Le mot de passe actuel est incorrect.');
                return $this->render('profil/modifier.html.twig', [
                    'form' => $form
                ]);
            }

            // si un nouveau mot de passe est fourni, le hasher
            $newPassword = $form->get('newPassword')->getData();
            if ($newPassword) {
                $hashedPassword = $this->passwordHasher->hashPassword($user, $newPassword);
                $user->setPassword($hashedPassword);
            }

            // photo de profil
            $fichierPhotoProfil = $form->get('fichierPhotoProfil')->getData();
            if ($fichierPhotoProfil instanceof UploadedFile) {
                // supprimer l'ancienne photo si elle existe
                $this->utilisateurManager->supprimerPhotoProfil($user);
                
                // sauvegarder la nouvelle photo
                $fileName = uniqid($user->getLogin()) . '.' . $fichierPhotoProfil->guessExtension();
                $fichierPhotoProfil->move($this->getParameter('dossier_photo_profil'), $fileName);
                $user->setNomPhotoProfil($fileName);
                
                // forcer le rafraîchissement de l'avatar en ajoutant un timestamp au hash
                $newEmail = $user->getAdresseEmail();
                $newHashedEmail = hash('sha256', $newEmail . time());
                $user->setHashedEmail($newHashedEmail);
            } else {
                // mettre à jour le hash de l'email seulement si l'email a changé
                $newEmail = $user->getAdresseEmail();
                $newHashedEmail = hash('sha256', $newEmail);
                $user->setHashedEmail($newHashedEmail);
            }

            $this->entityManager->flush();
            $this->addFlash('success', 'Votre profil a été modifié avec succès.');

            return $this->redirectToRoute('pagePerso', ['login' => $user->getLogin()]);
        }

        return $this->render('profil/modifier.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/verif-email', name: 'verif_email_profil', methods: ['GET'])]
    public function verifEmail(Request $request, EntityManagerInterface $em): \Symfony\Component\HttpFoundation\JsonResponse
    {
        $email = $request->query->get('email');
        $currentUser = $this->getUser();
        
        // Vérifier si l'email existe ET n'appartient pas à l'utilisateur actuel
        $existingUser = $em->getRepository(Utilisateur::class)->findOneBy(['adresseEmail' => $email]);
        $exists = $existingUser !== null && $existingUser->getAdresseEmail() !== $currentUser->getAdresseEmail();
        
        return $this->json(['exists' => $exists]);
    }
}
