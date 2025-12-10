<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Twig\Environment;


class FormController extends AbstractController{


//#[Route("/hello/{prenom}", name: "hello")]
//public function hello( Environment $twig,$prenom="Bryan",){


    //$html=$twig->render('hello.html.twig',  ['prenom' => $prenom]  );

//return new Response ($html);
//}
//}
#[Route('/search_tuteur', name: 'search_tuteur_form', methods: ['GET'])]
public function showForm(Environment $twig)
{
    return new Response($twig->render('search_tuteur.html.twig'));
}


#[Route("/tuteurs", name: "tuteurs")]
    public function liste(Environment $twig): Response
    {
        $tuteurs = [
            ['nom' => 'Johnson', 'prenom' => 'Paul'],
            ['nom' => 'Walberg', 'prenom' => 'Mark']
        ];

        $html = $twig->render('tuteurs.html.twig', [
            'tuteurs' => $tuteurs
        ]);

        return new Response($html);
    }


    #[Route("/search_tuteur", name: "tuteurs", methods: ['POST'])]
    public function verify(Request $request, Environment $twig)
    {
        // Tableau contenant les tuteurs existants (simule une base de données)
        $tuteurs = [
            ['nom' => 'Johnson', 'prenom' => 'Paul'],
            ['nom' => 'Walberg', 'prenom' => 'Mark']
        ];
    
        // On récupère la valeur envoyée par le formulaire
        // "nom" correspond au <input name="nom"> dans le formulaire
        $nomRecherche = $request->get('nom');
    
        // Variable pour stocker un tuteur si on le trouve
        $tuteurTrouve = null;
    
        // On parcourt tous les tuteurs pour vérifier si un nom correspond
        foreach ($tuteurs as $tuteur) {
            // strtolower → permet d’ignorer les majuscules/minuscules
            if (strtolower($tuteur['nom']) === strtolower($nomRecherche)) {
                $tuteurTrouve = $tuteur;
                break; // On s’arrête quand on a trouvé
            }
        }
    
        // On renvoie une page Twig avec le résultat
        return new Response($twig->render('result.html.twig', [
            'tuteur' => $tuteurTrouve,
            'nomRecherche' => $nomRecherche
        ]));
    }


}
?>