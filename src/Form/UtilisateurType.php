<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\Regex;

class UtilisateurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('login', TextType::class, [
                'attr' => [
                    'minlength' => 4,
                    'maxlength' => 20,
                    'pattern' => '[a-zA-Z0-9_-]+',
                    'title' => 'Lettres, chiffres, tirets et underscores uniquement'
                ],
                'constraints' => [
                    new Regex(
                        pattern: "/^[a-zA-Z0-9_-]+$/"
                    )
                ]
            ])
            ->add('adresseEmail', EmailType::class)
            ->add('plainPassword', PasswordType::class, [
                "mapped" => false,
                'attr' => [
                    'pattern' => "^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d\w\W]{8,30}$"
                ],
                //Les assertions
                "constraints" => [
                    new NotBlank(),
                    new NotNull(),
                    new Length(min: 8, max: 30, minMessage: "Le mot de passe que vous avez saisi est beaucoup trop court!", maxMessage: "Le mot de passe que vous avez saisi est beaucoup trop long!") ,
                    new Regex("#^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d\w\W]{8,30}$#", message: "Il faut que le mot de passe est au moins une minuscule, une majuscule et un chiffre")
                ]
            ])
            ->add('fichierPhotoProfil', FileType::class, [
                //Les assertions
                'required' => false,
                "mapped" => false,
                "constraints" => [
                    new File(maxSize : '10M', extensions : ['jpg', 'png'], maxSizeMessage: "La taille de ce fichier est beaucoup volumineuse!", extensionsMessage: "Le format de ce fichier n'est pas supporté!")
                ],
                'attr' => [
                    'accept' => 'image/png', 'image/jpeg'
                ],
            ])
            ->add('inscription', SubmitType::class)

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
