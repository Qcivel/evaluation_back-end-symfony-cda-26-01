<?php

namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\UserRepository;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Service\UploadFileService;
use Doctrine\ORM\Exception\ORMException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserRepository $userRepository,
        private readonly ValidatorInterface $validator,
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {}

    public function hashPassword(User $user, string $password): string
    {
        return $this->passwordHasher->hashpassword($user,$password);
    }

    public function create(User $user, string $password): array
    {
        //Setter le nom de l'image
        $user->setPassword($this->hashPassword($user, $password));

        //Vérifier si le compte n'existe pas déja
        if ($this->userRepository->findOneBy(["email" => $user->getEmail()])) {

            return ["type" => "danger", "message" => "Le compte " . $user->getEmail() . " existe déja"];
        }

        //Erreur de validations
        $errors = $this->validator->validate($user);

        //Test si on a des erreurs de validation
        if (count($errors) > 0) {
            //récupération du premier message d'erreur
            return ["type" => "warning", "message" => $errors[0]->getMessage()];
        }

        try {
            //persister
            $this->em->persist($user);
            //flush
            $this->em->flush();
        } catch (ORMException $or) {

            return ["type" => "danger", "message" => "Enregistrement impossible"];
        }

        return ["type" => "success", "message" => "Le compte " . $user->getEmail() . " a été ajouté"];
    }

}