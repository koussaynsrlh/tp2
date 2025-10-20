<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EtudiantController extends AbstractController
{
    #[Route('/etudiant', name: 'etudiant')]
    public function index(): Response
    {
        return new Response("Bonjour mes étudiants !!!");
    }

    #[Route('/etudiant/{id}', name: 'affichage_etudiant',requirements: ['id' => '\d{2}'])]
    public function affichageEtudiant(int $id): Response
    {
        return new Response("Bonjour l’étudiant numéro " . $id);
    }

    #[Route('/etudiant/name/{name}', name: 'etudiant_name')]
    public function voirName(string $name): Response
    {
        return $this->render('etudiant/name.html.twig', [
            'name' => $name
        ]);
    }
    #[Route('/list', name: 'liste')]
    public function listEtudiant()
    {
        // Liste des étudiants
        $etudiants = array("Ali", "Med");

        // Liste des modules suivis par les étudiants
        $modules = array(
            array(
                "nom"         => "Symfony",
                "id"          => 1,
                "enseignant"  => "Ali",
                "nbrHeures"   => 42,
                "date"        => "12-12-2021"
            ),
            array(
                "nom"         => "JEE",
                "id"          => 2,
                "enseignant"  => "Med",
                "nbrHeures"   => 31,
                "date"        => "12-10-2021"
            ),
            array(
                "nom"         => "BD",
                "id"          => 3,
                "enseignant"  => "Islem",
                "nbrHeures"   => 21,
                "date"        => "12-09-2021"
            )
        );
        // Envoi des données vers la vue Twig
        return $this->render('etudiant/list.html.twig', array(
            'etudiants'    => $etudiants,
            'listeModules' => $modules
        ));
    }
    #[Route('/affectation', name: 'Affectation')]
public function affecter()
    {
        return $this->render('etudiant/affecter.html.twig');
    }
#[Route('/indexFils', name: 'index_fils')]
public function indexFils()
{
    return $this->render('etudiant/index.html.twig');
}
}