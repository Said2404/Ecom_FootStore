<?php

namespace App\Controller\Admin;

use App\Entity\Order;
use App\Enum\OrderStatus;
use App\Form\OrderType;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/orders', name: 'admin_order_')]
#[IsGranted('ROLE_ADMIN')]
class AdminOrderController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(OrderRepository $orderRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $query = $orderRepository->createQueryBuilder('o')
            ->leftJoin('o.user', 'u')
            ->addSelect('u')
            ->orderBy('o.createdAt', 'DESC')
            ->getQuery();
        
        $orders = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            15
        );

        return $this->render('admin/order/index.html.twig', [
            'orders' => $orders,
        ]);
    }

    #[Route('/{id}', name: 'show')]
    public function show(Order $order): Response
    {
        return $this->render('admin/order/show.html.twig', [
            'order' => $order,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(
        Order $order,
        Request $request,
        OrderRepository $orderRepository,
        EntityManagerInterface $em
    ): Response {
        $oldStatus = $order->getStatus();
        
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // ✅ SI ON CHANGE LE STATUT À CANCELLED, RESTAURER LE STOCK
            if ($oldStatus !== OrderStatus::CANCELLED && $order->getStatus() === OrderStatus::CANCELLED) {
                foreach ($order->getOrderItems() as $orderItem) {
                    $product = $orderItem->getProduct();
                    if ($product) {
                        // Restaurer le stock
                        $newStock = $product->getStock() + $orderItem->getQuantity();
                        $product->setStock($newStock);
                        $em->persist($product);
                    }
                }
            }
            
            $orderRepository->save($order, flush: true);
            $this->addFlash('success', 'message.order_updated');
            return $this->redirectToRoute('admin_order_index');
        }

        return $this->render('admin/order/edit.html.twig', [
            'form' => $form,
            'order' => $order,
        ]);
    }
}
