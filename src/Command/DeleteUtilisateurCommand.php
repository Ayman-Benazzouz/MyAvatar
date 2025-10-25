<?php

namespace App\Command;

use App\Repository\UtilisateurRepository;
use App\Service\UtilisateurManagerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:delete-utilisateur',
    description: 'Supprime un utilisateur à partir de son login',
)]
class DeleteUtilisateurCommand extends Command
{
    public function __construct( private EntityManagerInterface $em,
                                 private UtilisateurRepository $utilisateurRepository,
                                 private UtilisateurManagerInterface $utilisateurManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('login', InputArgument::OPTIONAL, 'Login de l’utilisateur à supprimer');
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $helper = $this->getHelper('question');
        $login = $input->getArgument('login') ?? $helper->ask($input, $output, new Question('Login de l’utilisateur à supprimer : '));
        $user = $this->utilisateurRepository->findOneBy(['login' => $login]);
        if (!$user) {
            $output->writeln("<error>Aucun utilisateur trouvé avec le login '$login'.</error>");
            return Command::FAILURE;
        }
        $question = new ConfirmationQuestion(
            "Êtes-vous sûr de vouloir supprimer l’utilisateur '$login' ? (yes/no) : ",
            false
        );

        if (!$helper->ask($input, $output, $question)) {
            $output->writeln('<comment>Suppression annulée.</comment>');
            return Command::SUCCESS;
        }

        $this->utilisateurManager->supprimerPhotoProfil($user);


        $this->em->remove($user);
        $this->em->flush();

        $output->writeln("<info>L’utilisateur '$login' a été supprimé avec succès.</info>");

        return Command::SUCCESS;

    }
}
