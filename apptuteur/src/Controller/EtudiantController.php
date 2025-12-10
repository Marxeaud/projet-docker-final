<?php
// src/Controller/EtudiantController.php
namespace App\Controller;

use App\Entity\Etudiant;
use App\Form\EtudiantType;
use App\Repository\EtudiantRepository;
use App\Repository\TuteurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;

class EtudiantController extends AbstractController
{
    #[Route('/etudiants', name: 'etudiants_list')]
    public function list(SessionInterface $session, TuteurRepository $tuteurRepo): Response
    {
        $tuteurId = $session->get('tuteur_id');
        if (!$tuteurId) return $this->redirectToRoute('login');

        $tuteur = $tuteurRepo->find($tuteurId);
        $etudiants = $tuteur->getEtudiants();

        return $this->render('etudiant/list.html.twig', [
            'etudiants' => $etudiants
        ]);
    }
#[Route('/etudiants/new', name: 'etudiants_new')]
    public function new(Request $request, SessionInterface $session, TuteurRepository $tuteurRepo, \Doctrine\ORM\EntityManagerInterface $em): Response
    {
        $tuteurId = $session->get('tuteur_id');
        if (!$tuteurId) return $this->redirectToRoute('login');

        $tuteur = $tuteurRepo->find($tuteurId);
        if (!$tuteur) {
    $session->remove('tuteur_id');
    return $this->redirectToRoute('login');
}

        $etudiant = new Etudiant();
        $etudiant->setTuteur($tuteur);

        $form = $this->createForm(EtudiantType::class, $etudiant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($etudiant);
            $em->flush();
            $this->addFlash('success', 'Étudiant ajouté avec succès');
            return $this->redirectToRoute('etudiants_list');
        }

        return $this->render('etudiant/new.html.twig', [
            'form' => $form->createView()
        ]);
    }
    

    #[Route('/etudiants/{id}/edit', name: 'etudiants_edit')]
    public function edit(Etudiant $etudiant, Request $request, SessionInterface $session, EntityManagerInterface $em): Response
    {
        $tuteurId = $session->get('tuteur_id');
        if (!$tuteurId || $etudiant->getTuteur()->getId() !== $tuteurId) {
            $this->addFlash('danger', 'Accès refusé');
            return $this->redirectToRoute('etudiants_list');
        }

        $form = $this->createForm(EtudiantType::class, $etudiant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Étudiant modifié');
            return $this->redirectToRoute('etudiants_list');
        }

        return $this->render('etudiant/edit.html.twig', [
            'form' => $form->createView()
        ]);
    }

}