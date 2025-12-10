<?php
// src/Controller/SecurityController.php
namespace App\Controller;

use App\Repository\TuteurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'login')]
    public function login(Request $request, TuteurRepository $repo, SessionInterface $session): Response
    {
        $error = null;

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password'); // simplifié

            $tuteur = $repo->findOneBy(['email' => $email]);
            if ($tuteur) {
                $session->set('tuteur_id', $tuteur->getId());
                return $this->redirectToRoute('dashboard');
            } else {
                $error = "Tuteur introuvable";
            }
        }

        return $this->render('security/login.html.twig', [
            'error' => $error
        ]);
    }

    #[Route('/logout', name: 'logout')]
    public function logout(SessionInterface $session): Response
    {
        $session->remove('tuteur_id');
        $this->addFlash('success', 'Déconnecté avec succès');
        return $this->redirectToRoute('login');
    }
}
