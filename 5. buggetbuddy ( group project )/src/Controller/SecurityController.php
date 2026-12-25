<?php

namespace App\Controller;

use App\Entity\Person;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

/**
 * Login, registration and logout.
 *
 * How logging in works in Symfony: this controller only SHOWS the login form.
 * Checking the email + password is done by Symfony's built-in "form_login"
 * authenticator, configured in config/packages/security.yaml. When the login form
 * is POSTed to /login, that authenticator catches the request before it reaches
 * this controller, looks the user up by email, compares the password with the
 * stored hash, and on success stores the user in the session.
 */
final class SecurityController extends AbstractController
{
    /**
     * Shows the login page.
     * If the previous login attempt failed, Symfony remembers the error and the
     * email address that was typed; AuthenticationUtils gives them back so the page
     * can show the error message and fill in the email field again.
     */
    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Someone who is already logged in has no reason to see the login page.
        if ($this->getUser()) {
            return $this->redirectToRoute('home');
        }

        return $this->render('security/login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $authenticationUtils->getLastAuthenticationError(),
        ]);
    }

    /**
     * Shows the registration form and creates a new account when it is submitted.
     *
     * Steps on a valid submit:
     *  1. the form has already put name + email into the new Person object;
     *  2. the plain password is hashed (turned into an unreadable code) and only
     *     that hash is stored, so the real password is never saved in the database;
     *  3. the Person is saved;
     *  4. the user is logged in straight away, so they don't have to log in again.
     */
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager,
        Security $security,
    ): Response {
        if ($this->getUser()) {
            return $this->redirectToRoute('home');
        }

        $person = new Person();
        $form = $this->createForm(RegistrationFormType::class, $person);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // 'plainPassword' is not a property of Person ('mapped' => false in the
            // form), so we read it from the form directly and store only the hash.
            $plainPassword = $form->get('plainPassword')->getData();
            $person->setPassword($passwordHasher->hashPassword($person, $plainPassword));

            $entityManager->persist($person);
            $entityManager->flush();

            $this->addFlash('success', 'Welkom bij Budget Buddy, ' . $person->getName() . '!');

            // Log the new user in straight away. login() returns a redirect to the page
            // the user originally wanted (e.g. /budget/create), or null; in that case
            // we send them to the home page (their dashboard).
            return $security->login($person, 'form_login', 'main') ?? $this->redirectToRoute('home');
        }

        return $this->render('security/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }

    /**
     * Logout URL. The method body never runs: the "logout" setting in security.yaml
     * makes Symfony catch requests to /logout, clear the session (log the user out)
     * and redirect to the home page. The route only has to exist so /logout is a valid URL.
     */
    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method is intercepted by the logout key on the firewall.');
    }
}
