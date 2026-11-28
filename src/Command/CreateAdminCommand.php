<?php

namespace App\Command;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

// Створює адміна. Пароль питається в консолі і нікуди не записується,
// в БД іде тільки хеш, тому в репозиторій він не потрапить.
#[AsCommand(
    name: 'app:create-admin',
    description: 'Створити адміністратора (або змінити пароль існуючому)',
)]
class CreateAdminCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserRepository $users,
        private readonly UserPasswordHasherInterface $hasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::OPTIONAL, 'Email адміна');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = $input->getArgument('email') ?: $io->ask('Email адміна');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error('Це не схоже на email.');

            return Command::FAILURE;
        }

        // пароль вводиться приховано, як у sudo
        $question = (new Question('Пароль (мін. 6 символів)'))->setHidden(true);
        $password = (string) $io->askQuestion($question);
        if (mb_strlen($password) < 6) {
            $io->error('Пароль закороткий.');

            return Command::FAILURE;
        }

        $repeat = (string) $io->askQuestion((new Question('Повтори пароль'))->setHidden(true));
        if ($repeat !== $password) {
            $io->error('Паролі не збігаються.');

            return Command::FAILURE;
        }

        $user = $this->users->findOneBy(['email' => $email]);
        $isNew = null === $user;
        if ($isNew) {
            $user = (new User())->setEmail($email);
        }

        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword($this->hasher->hashPassword($user, $password));

        $this->em->persist($user);
        $this->em->flush();

        $io->success($isNew ? "Адміна $email створено." : "Пароль для $email оновлено.");

        return Command::SUCCESS;
    }
}
