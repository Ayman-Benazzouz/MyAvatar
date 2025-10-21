<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Service\FlashMessageHelperInterface;
use App\Service\UtilisateurManagerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\JsonResponse;

final class UtilisateurController extends AbstractController
{



    #[Route('/', name: 'home_page')]
    public function index(): Response
    {
        return $this->render('accueil.html.twig',);
    }


    #[Route('/inscription', name: 'inscription', methods: ["GET", "POST"])]
    public function inscription(Request $request, EntityManagerInterface $entityManager, FlashMessageHelperInterface $flashMessageHelper, UtilisateurManagerInterface $utilisateurManager): Response
    {

        //Déjà connecté...
        if ($this->isGranted('ROLE_USER')) {
            return $this->redirectToRoute('home_page');
        }

        $utilisateur = new Utilisateur();
        $form = $this->createForm(UtilisateurType::class, $utilisateur, [
            'method' => 'POST',
            'action' => $this->generateURL('inscription')
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // À ce stade, le formulaire et ses données sont valides
            $mdpUtilisateur = $form["plainPassword"]->getData();
            $userEmail = $form["adresseEmail"]->getData();
            $photoProfilUtilisateur = $form["fichierPhotoProfil"]->getData();
            $utilisateurManager->processNewUtilisateur($utilisateur, $mdpUtilisateur, $userEmail, $photoProfilUtilisateur);
            // L'objet "Exemple" a été mis à jour avec les données, il ne reste plus qu'à le sauvegarder
            $entityManager->persist($utilisateur);
            $entityManager->flush();

            $this->addFlash('success', 'Inscription réussie !');


            //On redirige vers la page suivante
            return $this->redirectToRoute('home_page');
        }

        $flashMessageHelper->addFormErrorsAsFlash($form);

        return $this->render('utilisateur/inscription.html.twig', [
            'formualaireUtilisateur' => $form
        ]);
    }

    #[Route('/verif-login', name: 'verif_login', methods: ['GET'])]
    public function verifLogin(Request $request, EntityManagerInterface $em): \Symfony\Component\HttpFoundation\JsonResponse
    {
        $login = $request->query->get('login');
        $exists = $em->getRepository(Utilisateur::class)->findOneBy(['login' => $login]);
        return $this->json(['exists' => $exists !== null]);
    }

    #[Route('/verif-email', name: 'verif_email', methods: ['GET'])]
    public function verifEmail(Request $request, EntityManagerInterface $em): \Symfony\Component\HttpFoundation\JsonResponse
    {
        $email = $request->query->get('email');
        $exists = $em->getRepository(Utilisateur::class)->findOneBy(['adresseEmail' => $email]);
        return $this->json(['exists' => $exists !== null]);
    }

    #[Route('/connexion', name: 'connexion', methods: ['GET', 'POST'])]
    public function connexion(AuthenticationUtils $authenticationUtils) : Response {
        //Déjà connecté...
        if ($this->isGranted('ROLE_USER')) {
            return $this->redirectToRoute('home_page');
        }

        $lastUsername = $authenticationUtils->getLastUsername();
        return $this->render('utilisateur/connexion.html.twig', [
            'lastUsername' => $lastUsername
        ]);
    }

    #[IsGranted(attribute: new Expression("is_granted('ROLE_USER') and subject.getLogin() == user.getLogin()"), subject: "utilisateur")]
    #[Route('/utilisateurs/{login}/pagePerso', name: 'pagePerso', methods: ['GET'])]
    public function pagePerso(Utilisateur $utilisateur) : Response {
        return $this->render('utilisateur/page_perso.html.twig', [
            'utilisateur' => $utilisateur
        ]);

    }

    #[IsGranted(attribute: new Expression("is_granted('ROLE_USER') and subject.getLogin() == user.getLogin()"), subject: "utilisateur")]
    #[Route('/utilisateurs/{login}/visibility', name: 'changeProfilVisibility', options: ['expose' => true], methods: ['PATCH'])]
    public function changeProfilVisiblity(Utilisateur $utilisateur, EntityManagerInterface $entityManager) : Response {
        $utilisateur->setHiddenProfile(!$utilisateur->isHiddenProfile());
        $entityManager->flush();

        return new JsonResponse(['hiddenProfile' => $utilisateur->isHiddenProfile()], Response::HTTP_OK);
    }
}
