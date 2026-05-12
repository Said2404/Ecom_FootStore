<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\User;

class DebugController extends AbstractController
{
    #[Route('/debug/user', name: 'app_debug_user')]
    public function userInfo(): Response
    {
        $user = $this->getUser();
        
        if (!$user) {
            return new Response('NOT LOGGED IN', 200);
        }
        
        if ($user instanceof User) {
            return new Response(
                'User ID: ' . $user->getId() . 
                ' | Email: ' . $user->getEmail() . 
                ' | Name: ' . $user->getFirstName() . ' ' . $user->getLastName() .
                ' | Roles: ' . json_encode($user->getRoles())
            );
        }
        
        return new Response('Unknown user type');
    }
}
