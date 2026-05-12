<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/users', name: 'admin_user_')]
#[IsGranted('ROLE_ADMIN')]
class AdminUserController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(UserRepository $userRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $query = $userRepository->createQueryBuilder('u')
            ->getQuery();
        
        $users = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('admin/user/index.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(
        User $user,
        Request $request,
        UserRepository $userRepository
    ): Response {
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // S'assurer que ROLE_USER est toujours présent
            $roles = $form->get('roles')->getData();
            if (!in_array('ROLE_USER', $roles)) {
                $roles[] = 'ROLE_USER';
            }
            $user->setRoles($roles);
            
            $userRepository->save($user, flush: true);
            $this->addFlash('success', 'message.user_updated');
            
            // Si l'utilisateur connecté a modifié ses propres rôles, le rediriger pour se reconnecter
            $currentUser = $this->getUser();
            if ($currentUser instanceof User && $user->getId() === $currentUser->getId()) {
                // Message avant déconnexion
                $this->addFlash('info', 'message.roles_changed_reconnect');
                // Force la déconnexion en supprimant la session
                return $this->redirectToRoute('app_logout');
            }
            
            // Rester sur la même page pour continuer à éditer
            return $this->render('admin/user/edit.html.twig', [
                'form' => $form,
                'user' => $user,
            ]);
        }

        return $this->render('admin/user/edit.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(
        User $user,
        UserRepository $userRepository
    ): Response {
        // Empêcher la suppression de son propre compte
        $currentUser = $this->getUser();
        if ($currentUser instanceof User && $user->getId() === $currentUser->getId()) {
            $this->addFlash('error', 'message.cannot_delete_own_account');
            return $this->redirectToRoute('admin_user_index');
        }

        $userRepository->remove($user, flush: true);
        $this->addFlash('success', 'message.user_deleted');

        return $this->redirectToRoute('admin_user_index');
    }
}
