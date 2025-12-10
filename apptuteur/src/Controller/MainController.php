<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;


class MainController{


    #[Route('/', name: 'index')]

    public function index(): Response
    {
        return new Response (
            '<html><body>Votre première page </body></html>'
        );
    }

    
        #[Route('/bonjour/{nom}', name:'indexbis', defaults: ['nom' => 'Inconnu'], requirements: ['nom' => '[A-Za-z]+'],   methods: ['GET']
        )]
        public function indexbis(string $nom): Response 
        {
            
            return new Response('Bonjour'.$nom);
           

        }

       // #[Route('/calcul/{nombre}', name:'indexter')]
        public function indexter(int $nombre): Response 
        {
            if($nombre>100){
                return new Response('erreur'.$nombre);
                
            }
                return new Response('le nombre recu est '.$nombre);
            

        }

        }

?>
