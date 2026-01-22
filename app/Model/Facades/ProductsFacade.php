<?php

namespace App\Model\Facades;

use App\Model\Entities\Product;
use App\Model\Repositories\ProductRepository;
use Nette\Http\FileUpload;
use Nette\Utils\Strings;

/**
 * Class ProductsFacade
 * @package App\Model\Facades
 */
class ProductsFacade{
  private ProductRepository $productRepository;

  /**
   * Metoda pro získání jednoho produktu
   * @param int $id
   * @return Product
   * @throws \Exception
   */
  public function getProduct(int $id):Product {
    return $this->productRepository->find($id);
  }

  /**
   * Metoda pro získání produktu podle URL
   * @param string $url
   * @return Product
   * @throws \Exception
   */
  public function getProductByUrl(string $url):Product {
    return $this->productRepository->findBy(['url'=>$url]);
  }

/**
   * Fallback metoda pro statický caoursel 
   * @param string $url
   * @return Product
   * @throws \Exception
   */

  public function findProductsForStaticCarousel(array $params=null,int $offset=null,int $limit=null):array {
    return $this->productRepository->findProductsForStaticCarousel($params,$offset,$limit);
  }

  /**
   * Metoda pro vyhledání produktů
   * @param array|null $params = null
   * @param int $offset = null
   * @param int $limit = null
   * @return Product[]
   */
  public function findProducts(array $params=null,int $offset=null,int $limit=null):array {
    return $this->productRepository->findAllBy($params,$offset,$limit);
  }
    public function findFilteredProducts(array $params = null, int $offset = null, int $limit = null): array
    {
        return $this->productRepository->findFilteredProducts($params, $offset, $limit);
    }

  /**
   * Metoda pro zjištění počtu produktů
   * @param array|null $params
   * @return int
   */
  public function findProductsCount(array $params=null):int {
    return $this->productRepository->findCountBy($params);
  }

  /**
   * Metoda pro zjištění počtu pri vyhledávání produktů podle názvu
   * @param string $query
   * @param int|null $categoryId
   * @return int
   */
  public function findByNameCount(string $query, ?int $categoryId = null):int {
    if (Strings::length(Strings::trim($query)) < 3){
      return 0;
    }else{
      return $this->productRepository->searchByNameCount($this->normalizeName($query), $query, $categoryId);
    }
  }
    



  /**
   * Metoda pro odstranění produktu
   * 
   */

  
  public function deleteProduct(int $id): void {
    // ověříme, že existuje (a případně sem můžeš dát další validace)
    $this->getProduct($id);
    $this->productRepository->delete($id);
  }



  /*
  Normalizační funkce pro vyhledávání 
  */
  private function normalizeName(string $name):string{
    
    $name = Strings::toAscii($name);
    $name = Strings::lower($name);
    $name = Strings::trim($name);
    return $name;
  }


  //funkce pro vyhledání 
  //využití funkce z ProductRepository 
  public function findByName(string $query, ?int $categoryId = null, int $limit = null, int $offset = null):array{
    $q = Strings::trim($query);
    if (Strings::length($q) < 3){
      return []; 
    }else{
    $normalized = $this->normalizeName($q);
    return $this->productRepository->searchByName($normalized, $q, $categoryId, $limit, $offset);
    }

  }


  //funkce pro zjištění 5 nejprodávanějších produktů
  public function getTopSellers(int $limit = 5):array{
    return $this->productRepository->findTopSellers($limit);

  }



  /**
   * Metoda pro uložení produktu
   * @param Product &$product
   */
  public function saveProduct(Product &$product):void {
    #region URL produktu
    if (empty($product->url)){
      //pokud je URL prázdná, vygenerujeme ji podle názvu produktu
      $baseUrl=Strings::webalize($product->title);
    }else{
      $baseUrl=$product->url;
    }

    #region vyhledání produktů se shodnou URL (v případě shody připojujeme na konec URL číslo)
    $urlNumber=1;
    $url=$baseUrl;
    $productId = isset($product->productId)?$product->productId:null;
    try{
      while ($existingProduct = $this->getProductByUrl($url)){
        if ($existingProduct->productId==$productId){
          //ID produktu se shoduje => je v pořádku, že je URL stejná
          $product->url=$url;
          break;
        }
        $urlNumber++;
        $url=$baseUrl.$urlNumber;
      }
    }catch (\Exception $e){
      //produkt nebyl nalezen => URL je použitelná
    }
    $product->url=$url;
    #endregion vyhledání produktů se shodnou URL (v případě shody připojujeme na konec URL číslo)
    #endregion URL produktu

    $product->nameSearch = $this->normalizeName($product->title);
    $this->productRepository->persist($product);
  }

  /**
   * Metoda pro uložení fotky produktu
   * @param FileUpload $fileUpload
   * @param Product $product
   * @throws \Exception
   */
  public function saveProductPhoto(FileUpload $fileUpload, Product &$product):void {
    if ($fileUpload->isOk() && $fileUpload->isImage()){
      $fileExtension=strtolower($fileUpload->getImageFileExtension());
      $fileUpload->move(__DIR__.'/../../../www/img/products/'.$product->productId.'.'.$fileExtension);
      $product->photoExtension=$fileExtension;
      $this->saveProduct($product);
    }
  }
    /**
     * Method to determine stock status
     * @param Product &$product
     */
    public function getStockUiInfo(Product $product): array
    {
        $stock = (int) ($product->stockQuantity ?? 0);
        if ($stock <= 0) {
            return [
                'label' => 'Není skladem',
                'class' => 'text-danger',
            ];
        }
        if ($stock <= 4) {
            return [
                'label' => "Skladem: {$stock} ks",
                'class' => 'text-warning',
            ];
        }
        return [
            'label' => 'Skladem 5+ ks',
            'class' => 'text-success',
        ];
    }
    public function findFilteredProductsCount(array $filters): int
    {
        return $this->productRepository->findFilteredProductsCount($filters);
    }



    public function __construct(ProductRepository $productRepository){
    $this->productRepository=$productRepository;
  }
}
