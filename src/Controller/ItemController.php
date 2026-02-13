<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ItemRepository;
use App\Entity\Item;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ItemController extends AbstractController
{
    public function __construct(private ItemRepository $ItemRepository){}


    #[Route('/api/show', name: 'app_show', methods:'GET')]
        public function returnPost(Request $request, EntityManagerInterface $entityManager): Response
    {   
        $item = $this->ItemRepository->findAll();

        return $this->json([
            "status"=>"ok",
            "data"=> $item
        ]);
    }

    #[Route('/api/shop/buy/{id}', name: 'buy_item', methods: 'POST')]
        public function buy(int $id, EntityManagerInterface $entityManager, ItemRepository $itemRepository): Response {
    
        $user = new User();

        if (!$user) {
            return $this->json(["erreur" => "aucun utilisateur"]);
    }

        $item = $itemRepository->find($id);

        if (!$item) {
            return $this->json(["erreur" => "Item inexistant"]);
    }

        if ($user->getCredit() < $item->getPrix()) {
            return $this->json(["erreur" => "pas assez de credit"]);
    }


        $user->setCredit($user->getCredit() - $item->getPrix());


        /*$user->setInventory($item);*/
        

        $entityManager->flush();

        return $this->json([
            "message" => "item acheté",
            "credit" => $user->getCredit()
        ]);
    }

    #[Route('/api/inventory', name: 'inventory', methods: 'GET')]
    public function inventory():Response
    {
        $user = new User();

        if (!$user) {
            return $this->json(['error' => 'Unauthorized']);
    }

        return $this->json([

            "inventaire" => $user->getInventory()

        ]);
    }



}
