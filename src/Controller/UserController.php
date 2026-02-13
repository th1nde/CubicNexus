<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\UserRepository;
use App\Entity\User;
use Doctrine\DBAL\Schema\DefaultExpression\CurrentDate;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    public function __construct(private UserRepository $UserRepository){}


    #[Route('/api/register', name: 'app_register', methods: 'POST')]
    public function Inscription(Request $request, EntityManagerInterface $entityManager): Response
    {
        $nuser = json_decode($request->getContent(), true);

        if (!$nuser){
        return $this->json(["status"=>"error", "message"=>"donne vide"]);
    }

    $add = new User();

    $add->setEmail($nuser["Email"]);

    $add->setPassword(md5($nuser["Password"]));

    $add->setPseudominecraft($nuser['Pseudominecraft']);

    $token = md5(uniqid());
    $add->setToken($token);


    $Uuid = md5(uniqid());
    $add->setUuidminecraft($Uuid);

    $entityManager->persist($add);

    $entityManager->flush();

      return $this->json(["status"=>"ok",
            "message"=>"user created",
           
        ]);
    
    }

    #[Route('/api/login', name: 'app_login', methods: 'POST')]
    public function login(Request $request, EntityManagerInterface $entityManager): Response
    {
        $data = json_decode($request->getContent(), true);


        if (!$data){
            return $this->json(["status"=>"error", "message"=>"donne vide"]);
        }

        $user = $this->UserRepository->findOneBy(["email"=>$data["Email"]]);
        if(!$user){
            return $this->json(["status"=>"error", "message"=>"user not found"]);
        }

        

        if(md5($data['Password']) == $user->getPassword()){

            return $this->json(["status"=>"ok", "message"=>"login ok", "result"=>[
                "token"=>$user->getToken()
            ]]);


        } 
        else {

            return $this->json(["status"=>"error", "message"=>"login failed, wrong password"]);

        }

    }

    #[Route('/api/me', name: 'app_auth_token', methods: 'GET')]
    public function token(Request $request, EntityManagerInterface $entityManager): Response
    {
 
        $tokenuser = $request->headers->get('Authorization');
        /* Authorization: Bearer <token>  */
        /*echo $token = Bearer <token> */

        if(!$tokenuser){
            return $this->json(["status"=>"error", "message"=>"token not found"]);
        }

        $token = substr($tokenuser, 7);

        $user = $this->UserRepository->findOneBy(["Token"=>$token]);

        if(!$user){
            return $this->json(["status"=>"error", "message"=>"user not found"]);
        }

        return $this->json(["status"=>"ok", "message"=>"connected", "result"=>
            ["id"=>$user->getId(),
                "Email"=>$user->getEmail(),
                "Password"=>$user->getPassword(),
                "Uuidminecraft"=>$user->getUuidminecraft(),
                "Roles"=>$user->getRoles(),
            ]]);

    }

    #[Route('/api/me/{id}', name: 'app_employee_update', methods: 'PUT')]
        public function updateUser(int $id, Request $request, EntityManagerInterface $entityManager): Response
        {
            $user = $this->UserRepository->find($id);

        if (!$user){
            return $this->json(["status"=>"error", "message"=>"product not found"]);
        }

        $data = json_decode($request->getContent(), true);
        if (!$data){
            return $this->json(["status"=>"error", "message"=>"donne vide"]);
        }   

        $user->setPseudominecraft($data["Pseudominecraft"]);

        $entityManager->persist($user);

        $entityManager->flush();

        return $this->json([
            "status"=>"ok",
            "message" => "employee updated",
            "result" => $user
        ]);

    }






}
