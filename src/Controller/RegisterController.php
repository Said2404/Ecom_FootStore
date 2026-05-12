<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class RegisterController extends AbstractController
{
    #[Route('/inscription', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        UserRepository $userRepository,
        ValidatorInterface $validator
    ): Response {
        // Si l'utilisateur est déjà connecté, le rediriger
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        $error = null;

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');
            $passwordConfirm = $request->request->get('password_confirm');
            $firstName = $request->request->get('firstName');
            $lastName = $request->request->get('lastName');

            // Vérifier si l'utilisateur existe déjà
            if ($userRepository->findOneBy(['email' => $email])) {
                $error = 'Un utilisateur avec cet email existe déjà !';
            }
            // Vérifier que les mots de passe correspondent
            elseif ($password !== $passwordConfirm) {
                $error = 'Les mots de passe ne correspondent pas !';
            }
            // Vérifier que le mot de passe n'est pas vide
            elseif (empty($password) || strlen($password) < 6) {
                $error = 'Le mot de passe doit contenir au moins 6 caractères !';
            }
            // Vérifier que l'email n'est pas vide
            elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Veuillez entrer une adresse email valide !';
            }
            // Tout est bon, créer l'utilisateur
            else {
                $user = new User();
                $user->setEmail($email);
                $user->setFirstName($firstName ?: 'Client');
                $user->setLastName($lastName ?: 'FOOT STORE');
                $user->setRoles(['ROLE_USER']); // Role utilisateur par défaut
                
                // Hasher le mot de passe
                $hashedPassword = $passwordHasher->hashPassword($user, $password);
                $user->setPassword($hashedPassword);

                // Valider l'entité
                $errors = $validator->validate($user);
                
                if (count($errors) === 0) {
                    // Sauvegarder l'utilisateur
                    $userRepository->save($user, flush: true);

                    $this->addFlash('success', 'message.registration_success');
                    return $this->redirectToRoute('app_login');
                } else {
                    $error = 'Erreur de validation : ' . (string) $errors[0]->getMessage();
                }
            }
        }

        return $this->render('security/register.html.twig', [
            'error' => $error,
        ]);
    }
}
