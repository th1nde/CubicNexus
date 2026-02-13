<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\FactionRepository;
use App\Entity\Faction;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FactionController extends AbstractController
{
    public function __construct(private FactionRepository $FactionRepository){}


    #[Route('/api/faction', name: 'app_faction', methods: 'POST')]
    public function Creation(Request $request, EntityManagerInterface $entityManager): Response
    {
        $nfaction = json_decode($request->getContent(), true);

        if (!$nfaction){
        return $this->json(["status"=>"error", "message"=>"donne vide"]);
    }

    $add = new Faction();

    $user = new User();

    if ($user->getCredit() < 1000) {
            return $this->json(["erreur" => "pas assez de credit"]);
    }
    else{

        $user->setCredit($user->getCredit() - 1000);

        $add->setNom($nfaction["Nom"]);

        $add->setDescription(md5($nfaction["Description"]));

        $entityManager->persist($add);

        $entityManager->flush();

         return $this->json(["status"=>"ok",
            "message"=>"user created",
           
        ]);
    
    }
    
    }

    
}
