<?php

namespace App\Command;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use App\Service\UtilisateurManager;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Question\Question;

#[AsCommand(
    name: 'app:create-utilisateur',
    description: 'Crée un utilisateur (normal ou administrateur) depuis la ligne de commande',
)]
class CreateUserCommand extends Command
{
    public function __construct(private EntityManagerInterface $em,
                                private UtilisateurManager $utilisateurManager,
                                private UtilisateurRepository $utilisateurRepository)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('login', InputArgument::OPTIONAL, 'Login de l’utilisateur')
            ->addArgument('email', InputArgument::OPTIONAL, 'Adresse e-mail (sera hachée)')
            ->addArgument('password', InputArgument::OPTIONAL, 'Mot de passe')
            ->addArgument('isAdmin', InputArgument::OPTIONAL, 'Mettre "yes" si l’utilisateur est administrateur');
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $helper = $this->getHelper('question');



        $login = $input->getArgument('login') ?? $helper->ask($input, $output, new Question('Login : '));

        if (strlen($login) < 4 || strlen($login) > 20) {
            $output->writeln("<error>Le login doit contenir entre 4 et 20 caractères.</error>");
            return Command::FAILURE;
        }

        $existingUser = $this->utilisateurRepository->findOneBy(['login' => $login]);
        if ($existingUser) {
            $output->writeln("<error>Le login '$login' existe déjà.</error>");
            return Command::FAILURE;
        }

        $email = $input->getArgument('email') ?? $helper->ask($input, $output, new Question('Adresse email : '));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $output->writeln("<error>L’adresse email '$email' n’est pas valide.</error>");
            return Command::FAILURE;
        }

        $existingMail = $this->utilisateurRepository->findOneBy(['adresseEmail' => $email]);
        if ($existingMail) {
            $output->writeln("<error>Cette '$email' existe déjà.</error>");
            return Command::FAILURE;
        }


        $passwordArg = $input->getArgument('password');
        if ($passwordArg) {
            $password = $passwordArg;
        } else {
            $pwdQuestion = new Question('Mot de passe : ');
            $pwdQuestion->setHidden(true);
            $pwdQuestion->setHiddenFallback(false);

            $pwdQuestion->setValidator(function ($answer) {
                if (empty($answer)) {
                    throw new RuntimeException('Le mot de passe ne peut pas être vide.');
                }

                if (strlen($answer) < 8 || strlen($answer) > 30) {
                    throw new RuntimeException('Le mot de passe doit contenir entre 8 et 30 caractères.');
                }

                if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $answer)) {
                    throw new RuntimeException('Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.');
                }

                return $answer;
            });

            $password = $helper->ask($input, $output, $pwdQuestion);
        }


        $isAdmin = $input->getArgument('isAdmin') ?? $helper->ask($input, $output, new Question('Admin ? (yes/no) : '));



        $user = new Utilisateur();
        $user->setLogin($login);
        $user->setAdresseEmail($email);

        $this->utilisateurManager->processNewUtilisateur($user, $password, $email, null);

        if (in_array(strtolower($isAdmin), ['yes', 'y', 'true', '1'])) {
            $user->addRole('ROLE_ADMIN');
        }



        $this->em->persist($user);
        $this->em->flush();

        $output->writeln('<info>Utilisateur créé avec succès !</info>');
        $output->writeln("Login : $login");
        $output->writeln("Email : $email");
        $output->writeln("Email hashé : {$user->getHashedEmail()}");
        $output->writeln("Rôles : " . implode(', ', $user->getRoles()));

        return Command::SUCCESS;


    }
}
