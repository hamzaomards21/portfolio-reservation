<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Security\LoginFormAuthenticator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\UserAuthenticatorInterface;
use Doctrine\DBAL\Exception\ConnectionException;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $userPasswordHasher,
        UserAuthenticatorInterface $userAuthenticator,
        LoginFormAuthenticator $authenticator,
        EntityManagerInterface $entityManager
    ): Response {
        $dbError = null;

        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);

        try {
            $form->handleRequest($request);
        } catch (\Throwable $e) {
            // Si erreur de connexion à la BDD, ajoutez une erreur lisible au formulaire
            $dbError = 'Impossible de se connecter à la base de données. Vérifiez la configuration.';
            $form->addError(new \Symfony\Component\Form\FormError($dbError));

            return $this->render('registration/register.html.twig', [
                'registrationForm' => $form->createView(),
                'db_error' => $dbError,
            ]);
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword(
                $userPasswordHasher->hashPassword(
                    $user,
                    (string) $form->get('plainPassword')->getData()
                )
            );

            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Your account has been created!');

            return $userAuthenticator->authenticateUser($user, $authenticator, $request);
        }

        // Rendues normales : toujours fournir db_error (peut être null)
        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
            'db_error' => $dbError,
        ]);
    }
}

