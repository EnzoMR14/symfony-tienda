<?php

namespace App\Controller;

use App\Service\CartService;
use App\Service\ProductService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\CartRepository;


#[Route(path: '/cart')]
class CartController extends AbstractController
{
    private ProductService $productsService;
    private CartService $cart;
    private CartRepository $repository;

    // Symfony inyecta ProductService y CartService como dependencias
    public function __construct(ProductService $productsService, CartService $cart,CartRepository $repository)
    {
        $this->productsService = $productsService;
        $this->cart = $cart;
        $this->repository = $repository;
    }

    #[Route('/', name: 'app_cart')]
public function index(): Response
{
 $products = $this->repository->getFromCart($this->cart);
 //hay que añadir la cantidad de cada producto
 $items = [];
 $totalCart = 0;
 foreach($products as $product){
     $item = [
         "id"=> $product->getId(),
         "name" => $product->getName(),
         "price" => $product->getPrice(),
         "photo" => $product->getPhoto(),
         "quantity" => $this->cart->getCart()[$product->getId()]
     ];
     // Actualizar el total
     $totalCart += $item["quantity"] * $item["price"];
     //Añadir 
     $items[] = $item;
 }

 return $this->render('cart/index.html.twig', ['items' => $items, 'totalCart' => $totalCart]);
}


    #[Route('/{id}', name: 'cart_get', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function cart_get(Request $request, int $id): JsonResponse
    {
        $product = $this->productsService->getProduct($id);

        if (!$product) {
            return new JsonResponse([], JsonResponse::HTTP_NOT_FOUND);
        }

        $data = $this->productsService->toCartItem($product);
        $data['totalItems'] = $this->cart->totalItems();

        return new JsonResponse($data, JsonResponse::HTTP_OK);
    }

    #[Route('/add/{id}', name: 'cart_add', methods: ['GET', 'POST'], requirements: ['id' => '\d+'], defaults: ['id' => null])]
    public function cart_add(Request $request, ?int $id = null): JsonResponse
    {
        // Cogemos el id de la URL o del cuerpo de la petición
        $id = $id ?? $request->request->getInt('id', -1);
        $product = $this->productsService->getProduct($id);

        if (!$product) {
            return new JsonResponse([], JsonResponse::HTTP_NOT_FOUND);
        }

        $this->cart->add($id, 1);
        // Convertimos a JSON
        $data = $this->productsService->toCartItem($product);
        $data['totalItems'] = $this->cart->totalItems();

        return $this->json($data, JsonResponse::HTTP_CREATED, [
            'Location' => $this->generateUrl('cart_get', ['id' => $id]),
        ]);
    }
    #[Route('/products/update', name: 'cart_update', methods: ['PATCH'])]
public function cart_update(Request $request): JsonResponse{
    //recibimos los datos por put
    $payload = $request->getpayload();
    $id = $payload->getInt('id');
    $quantity = $payload->getInt('quantity');
    if ($id < 1 || $cantidad < 1){
        return $this->json(['error' => 'ID o cantidad inválida'], JsonResponse::HTTP_BAD_REQUEST);
    }
    $product = $this->productsService->getProduct($id);
    if (!$product) {
        return $this->json(['error' => 'Producto no encontrado'], JsonResponse::HTTP_NOT_FOUND);
    }
    if (!$this -> cart->update($id,$quantity)){
        return $this->json(['error'=> 'No se pudo actualizar'], JsonResponse::HTTP_BAD_REQUEST);
    }

    
    //convertimos a json
    $data = $this->productsService->toCartItem($product);
    $data['totalItems'] = $this->cart->totalItems();
    return $this->json($data);
}

}
