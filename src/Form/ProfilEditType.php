<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ProfilEditType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('adresseEmail', EmailType::class, [
                'label' => 'Adresse email',
                'attr' => [
                    'class' => 'input',
                    'placeholder' => 'Votre adresse email'
                ]
            ])
            ->add('currentPassword', PasswordType::class, [
                'label' => 'Mot de passe actuel',
                'mapped' => false,
                'attr' => [
                    'class' => 'input',
                    'placeholder' => 'Saisissez votre mot de passe actuel'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Veuillez saisir votre mot de passe actuel.',
                    ]),
                ],
            ])
            ->add('newPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'required' => false,
                'first_options' => [
                    'label' => 'Nouveau mot de passe',
                    'attr' => [
                        'class' => 'input',
                        'placeholder' => 'Laissez vide pour ne pas changer'
                    ]
                ],
                'second_options' => [
                    'label' => 'Confirmer le nouveau mot de passe',
                    'attr' => [
                        'class' => 'input',
                        'placeholder' => 'Confirmez le nouveau mot de passe'
                    ]
                ],
                'constraints' => [
                    new Length([
                        'min' => 6,
                        'minMessage' => 'Votre mot de passe doit contenir au moins {{ limit }} caractères.',
                        'max' => 4096,
                    ]),
                ],
            ])
            ->add('fichierPhotoProfil', FileType::class, [
                'label' => 'Photo de profil',
                'required' => false,
                'mapped' => false,
                'attr' => [
                    'class' => 'file-input',
                    'accept' => 'image/png,image/jpeg'
                ],
                'constraints' => [
                    new File([
                        'maxSize' => '10M',
                        'extensions' => ['jpg', 'png'],
                        'maxSizeMessage' => 'La taille de ce fichier est trop volumineuse!',
                        'extensionsMessage' => 'Le format de ce fichier n\'est pas supporté!'
                    ])
                ],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Modifier le profil',
                'attr' => [
                    'class' => 'button is-primary is-fullwidth'
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
